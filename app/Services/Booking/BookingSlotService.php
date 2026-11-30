<?php

namespace App\Services\Booking;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Holiday;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use App\Tenancy\TenantManager;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Slot engine: computes the bookable times of a service from the weekly
 * working hours, breaks, holidays and existing bookings, and reserves
 * slots safely under concurrency.
 *
 * Time conventions:
 * - Everything is stored in UTC; local windows are derived from the
 *   tenant timezone.
 * - A booking blocks [start - buffer_before, start + duration + buffer_after];
 *   the persisted end_at is the end of that block.
 * - Two intervals conflict when ($aStart < $bEnd) && ($aEnd > $bStart).
 */
class BookingSlotService
{
    /**
     * How many days ahead the public booking page offers slots.
     */
    public const HORIZON_DAYS = 14;

    /**
     * Create the service with its collaborators.
     */
    public function __construct(protected TenantManager $tenantManager) {}

    /**
     * Staff members who can deliver the service: the assigned staff or,
     * when none is assigned, every account of the workspace.
     *
     * @return Collection<int, User>
     */
    public function eligibleStaff(Service $service): Collection
    {
        $assigned = $service->staff()->orderBy('name')->get();

        return $assigned->isNotEmpty()
            ? $assigned
            : User::query()->orderBy('name')->get();
    }

    /**
     * The upcoming days offered on the public booking page, oldest first.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function horizon(string $timezone): Collection
    {
        $today = CarbonImmutable::today($timezone);

        return collect(range(0, self::HORIZON_DAYS - 1))
            ->map(fn (int $offset): CarbonImmutable => $today->addDays($offset));
    }

    /**
     * Available starting times for the service on a date, keyed by UTC
     * datetime, each carrying the staff ids free at that time.
     *
     * @return Collection<string, array{start_at: CarbonImmutable, end_at: CarbonImmutable, staff_ids: list<int>}>
     */
    public function availableSlots(Service $service, CarbonImmutable $date, ?User $staff = null): Collection
    {
        $timezone = $this->timezone($service);
        $staffMembers = $staff !== null
            ? collect([$staff])
            : $this->eligibleStaff($service);

        $slots = collect();

        foreach ($staffMembers as $member) {
            if ($this->isOnHoliday($date, $member)) {
                continue;
            }

            $window = $this->workingWindow($date, $member, $timezone);

            if ($window === null) {
                continue;
            }

            $busy = $this->bookedBlocks($member, $window['day_start'], $window['day_end']);

            $slots = $this->mergeSlots($slots, $this->openSlots($service, $window, $busy, $member));
        }

        return $slots->sortKeys();
    }

    /**
     * Whether the given staff member is still free for the exact start.
     */
    public function isSlotAvailable(Service $service, User $staff, CarbonImmutable $start): bool
    {
        $timezone = $this->timezone($service);
        $date = $start->setTimezone($timezone)->startOfDay();

        if ($this->isOnHoliday($date, $staff)) {
            return false;
        }

        $window = $this->workingWindow($date, $staff, $timezone);

        if ($window === null) {
            return false;
        }

        $block = $this->blockOf($service, $start);

        if ($start->lessThan($window['start']) || $block['end']->isAfter($window['end'])) {
            return false;
        }

        if ($this->overlapsDeliveryBreak($service, $start, $window)) {
            return false;
        }

        $busy = $this->bookedBlocks($staff, $window['day_start'], $window['day_end']);

        return $busy->every(
            fn (array $booked): bool => ! $this->overlaps($block['start'], $block['end'], $booked['start'], $booked['end']),
        );
    }

    /**
     * Reserve the slot for a customer inside a locked transaction.
     *
     * @param  array{name: string, email: string, phone: string, notes?: string|null}  $customerData
     *
     * @throws SlotUnavailableException
     */
    public function reserve(Service $service, User $staff, CarbonImmutable $start, array $customerData): Appointment
    {
        $block = $this->blockOf($service, $start);

        return DB::transaction(function () use ($service, $staff, $start, $block, $customerData): Appointment {
            // The overlap filter plus row lock makes concurrent checkouts
            // serialize: the second transaction re-reads committed bookings
            // and finds the slot taken.
            $conflict = Appointment::query()
                ->where('staff_id', $staff->id)
                ->whereIn('status', Appointment::slotHoldingStatuses())
                ->where('start_at', '<', $block['end'])
                ->where('end_at', '>', $block['start'])
                ->lockForUpdate()
                ->first();

            if ($conflict !== null) {
                throw new SlotUnavailableException;
            }

            $customer = Customer::query()->firstOrCreate(
                ['email' => $customerData['email']],
                ['name' => $customerData['name'], 'phone' => $customerData['phone']],
            );

            return Appointment::create([
                'booking_code' => $this->uniqueBookingCode(),
                'service_id' => $service->id,
                'staff_id' => $staff->id,
                'customer_id' => $customer->id,
                'start_at' => $start,
                'end_at' => $block['end'],
                'status' => Appointment::STATUS_PENDING,
                'total_price' => $service->price,
                'paid_amount' => 0,
                'payment_status' => Appointment::PAYMENT_UNPAID,
                'cancel_token' => Str::random(40),
                'notes' => $customerData['notes'] ?? null,
            ]);
        });
    }

    /**
     * The bookable candidate starts of one staff member inside a working
     * window: stepping by the full block so consecutive slots never overlap.
     *
     * @param  array{day_start: CarbonImmutable, day_end: CarbonImmutable, start: CarbonImmutable, end: CarbonImmutable, break_start: ?CarbonImmutable, break_end: ?CarbonImmutable}  $window
     * @param  Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>  $busy
     * @return Collection<string, array{start_at: CarbonImmutable, end_at: CarbonImmutable, staff_ids: list<int>}>
     */
    protected function openSlots(Service $service, array $window, Collection $busy, User $member): Collection
    {
        $step = $service->totalBlockMinutes();
        $slots = collect();
        $now = CarbonImmutable::now();

        for (
            $cursor = $window['start'];
            $this->blockOf($service, $cursor)['end']->lessThanOrEqualTo($window['end']);
            $cursor = $cursor->addMinutes($step)
        ) {
            $block = $this->blockOf($service, $cursor);

            // Skip times already in the past.
            if ($cursor->lessThanOrEqualTo($now)) {
                continue;
            }

            // The delivery itself must not span the break (preparation may).
            if ($this->overlapsDeliveryBreak($service, $cursor, $window)) {
                continue;
            }

            $isFree = $busy->every(
                fn (array $booked): bool => ! $this->overlaps($block['start'], $block['end'], $booked['start'], $booked['end']),
            );

            if ($isFree) {
                $slots[$cursor->format('Y-m-d H:i:s')] = [
                    'start_at' => $cursor,
                    'end_at' => $block['end'],
                    'staff_ids' => [$member->id],
                ];
            }
        }

        return $slots;
    }

    /**
     * Merge the slots of one staff member into the aggregated list.
     *
     * @param  Collection<string, array{start_at: CarbonImmutable, end_at: CarbonImmutable, staff_ids: list<int>}>  $slots
     * @param  Collection<string, array{start_at: CarbonImmutable, end_at: CarbonImmutable, staff_ids: list<int>}>  $memberSlots
     */
    protected function mergeSlots(Collection $slots, Collection $memberSlots): Collection
    {
        foreach ($memberSlots as $key => $slot) {
            if (isset($slots[$key])) {
                $merged = $slots[$key];
                $merged['staff_ids'][] = $slot['staff_ids'][0];
                $slots[$key] = $merged;

                continue;
            }

            $slots[$key] = $slot;
        }

        return $slots;
    }

    /**
     * The working window of the date for the staff member, falling back to
     * the business-wide schedule; null when the day is closed.
     *
     * @return array{day_start: CarbonImmutable, day_end: CarbonImmutable, start: CarbonImmutable, end: CarbonImmutable, break_start: ?CarbonImmutable, break_end: ?CarbonImmutable}|null
     */
    protected function workingWindow(CarbonImmutable $date, ?User $staff, string $timezone): ?array
    {
        $row = WorkingHour::query()
            ->where('day_of_week', $date->dayOfWeek)
            ->when(
                $staff !== null,
                fn ($query) => $query->where(fn ($inner) => $inner
                    ->whereNull('user_id')
                    ->orWhere('user_id', $staff->id)),
                fn ($query) => $query->whereNull('user_id'),
            )
            ->orderByDesc('user_id') // prefer the staff-specific row
            ->first();

        if ($row === null || $row->is_closed) {
            return null;
        }

        $localDay = $date->setTimezone($timezone);

        return [
            'day_start' => $localDay->startOfDay()->utc(),
            'day_end' => $localDay->endOfDay()->utc(),
            'start' => $this->timeOn($localDay, $row->getRawOriginal('start_time')),
            'end' => $this->timeOn($localDay, $row->getRawOriginal('end_time')),
            'break_start' => $row->getRawOriginal('break_start') === null ? null : $this->timeOn($localDay, $row->getRawOriginal('break_start')),
            'break_end' => $row->getRawOriginal('break_end') === null ? null : $this->timeOn($localDay, $row->getRawOriginal('break_end')),
        ];
    }

    /**
     * Whether the date falls into a business-wide or staff holiday.
     */
    protected function isOnHoliday(CarbonImmutable $date, User $staff): bool
    {
        return Holiday::query()
            ->where(fn ($query) => $query
                ->whereNull('user_id')
                ->orWhere('user_id', $staff->id))
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString())
            ->exists();
    }

    /**
     * Whether the delivery interval of a start overlaps the break of the
     * window (preparation during the break is allowed).
     *
     * @param  array{break_start: ?CarbonImmutable, break_end: ?CarbonImmutable}  $window
     */
    protected function overlapsDeliveryBreak(Service $service, CarbonImmutable $start, array $window): bool
    {
        if ($window['break_start'] === null || $window['break_end'] === null) {
            return false;
        }

        $deliveryEnd = $start->addMinutes((int) $service->duration_mins);

        return $this->overlaps($start, $deliveryEnd, $window['break_start'], $window['break_end']);
    }

    /**
     * The stored bookings of the staff member around the given day,
     * as busy intervals.
     *
     * @return Collection<int, array{start: CarbonImmutable, end: CarbonImmutable}>
     */
    protected function bookedBlocks(User $staff, CarbonImmutable $dayStart, CarbonImmutable $dayEnd): Collection
    {
        return Appointment::query()
            ->where('staff_id', $staff->id)
            ->whereIn('status', Appointment::slotHoldingStatuses())
            ->where('start_at', '>=', $dayStart->subDay())
            ->where('start_at', '<=', $dayEnd->addDay())
            ->get(['start_at', 'end_at'])
            ->map(fn (Appointment $appointment): array => [
                'start' => CarbonImmutable::instance($appointment->start_at)->utc(),
                'end' => CarbonImmutable::instance($appointment->end_at)->utc(),
            ]);
    }

    /**
     * The blocked interval of a booking starting at the given time.
     *
     * @return array{start: CarbonImmutable, end: CarbonImmutable}
     */
    protected function blockOf(Service $service, CarbonImmutable $start): array
    {
        $start = $start->utc();

        return [
            'start' => $start->subMinutes((int) $service->buffer_before_mins),
            'end' => $start->addMinutes((int) $service->duration_mins + (int) $service->buffer_after_mins),
        ];
    }

    /**
     * The PRD overlap test: two intervals conflict when each starts before
     * the other ends.
     */
    protected function overlaps(CarbonImmutable $aStart, CarbonImmutable $aEnd, CarbonImmutable $bStart, CarbonImmutable $bEnd): bool
    {
        return $aStart->lessThan($bEnd) && $aEnd->greaterThan($bStart);
    }

    /**
     * A wall-clock TIME value placed on the local booking day, in UTC.
     */
    protected function timeOn(CarbonImmutable $localDay, ?string $time): CarbonImmutable
    {
        [$hour, $minute] = array_pad(array_map('intval', explode(':', (string) $time)), 2, 0);

        return $localDay->setTime($hour, $minute)->utc();
    }

    /**
     * The timezone bookings are scheduled in.
     */
    protected function timezone(Service $service): string
    {
        return $service->tenant->timezone ?? 'UTC';
    }

    /**
     * A globally unique, human-friendly booking reference.
     */
    protected function uniqueBookingCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));

            // booking_code is unique across the whole platform, so the
            // check deliberately bypasses the tenant scope.
            $taken = DB::table('appointments')->where('booking_code', $code)->exists();
        } while ($taken);

        return $code;
    }
}
