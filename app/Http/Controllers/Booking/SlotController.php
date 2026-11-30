<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Billing\PlanLimiter;
use App\Services\Booking\BookingSlotService;
use App\Services\Booking\SlotUnavailableException;
use App\Tenancy\TenantManager;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;

/**
 * Slot picker and reservation flow of the public booking page.
 */
class SlotController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected BookingSlotService $slots,
        protected PlanLimiter $limiter,
    ) {}

    /**
     * Show the date strip, staff picker and open slots of a service.
     */
    public function show(Tenant $tenant, int $service, ?string $date = null): View
    {
        $this->tenantManager->start($tenant);

        $service = Service::query()->where('is_active', true)->findOrFail($service);

        $timezone = $tenant->timezone ?? 'UTC';
        $selected = $this->selectedDate($date, $timezone);
        $staffMembers = $this->slots->eligibleStaff($service);
        $selectedStaff = $this->selectedStaff($staffMembers);

        return view('booking.slots', [
            'tenant' => $tenant,
            'service' => $service,
            'timezone' => $timezone,
            'days' => $this->slots->horizon($timezone),
            'selectedDate' => $selected,
            'staffMembers' => $staffMembers,
            'selectedStaff' => $selectedStaff,
            'slots' => $this->slots->availableSlots($service, $selected, $selectedStaff),
        ]);
    }

    /**
     * Reserve the chosen slot for the customer.
     */
    public function store(StoreBookingRequest $request, Tenant $tenant, int $service): RedirectResponse
    {
        $this->tenantManager->start($tenant);

        $service = Service::query()->where('is_active', true)->findOrFail($service);

        if ($this->limiter->isLimitReached($tenant, PlanLimiter::KEY_BOOKINGS)) {
            return redirect()
                ->route('booking.slots', [$tenant, $service])
                ->with('error', __('booking.errors.quota_reached'));
        }

        $timezone = $tenant->timezone ?? 'UTC';
        $start = $this->startAt($request->validated('date'), $request->validated('time'), $timezone);

        if ($start === null) {
            return $this->slotsTaken($tenant, $service);
        }

        $staffMember = $this->reservableStaff($service, $start, $request->validated('staff'));

        if ($staffMember === null) {
            return $this->slotsTaken($tenant, $service, $request->validated('date'), $request->validated('staff'));
        }

        try {
            $appointment = $this->slots->reserve($service, $staffMember, $start, $request->customerData());
        } catch (SlotUnavailableException) {
            return $this->slotsTaken($tenant, $service, $request->validated('date'), $request->validated('staff'));
        }

        return redirect()->route('booking.confirmation', [$tenant, $appointment->booking_code]);
    }

    /**
     * Redirect back to the slot page with a friendly notice.
     */
    protected function slotsTaken(Tenant $tenant, Service $service, ?string $date = null, ?int $staffId = null): RedirectResponse
    {
        return redirect()
            ->route('booking.slots', [
                $tenant,
                $service,
                'date' => $date,
                'staff' => $staffId,
            ])
            ->with('error', __('booking.errors.slot_taken'));
    }

    /**
     * The staff member to book: the chosen one if still free, otherwise
     * the first eligible staff member free at the start.
     */
    protected function reservableStaff(Service $service, CarbonImmutable $start, ?int $staffId): ?User
    {
        $candidates = $this->slots->eligibleStaff($service);

        if ($staffId !== null) {
            $chosen = $candidates->firstWhere('id', $staffId);

            if ($chosen === null || ! $this->slots->isSlotAvailable($service, $chosen, $start)) {
                return null;
            }

            return $chosen;
        }

        return $candidates->first(
            fn (User $candidate): bool => $this->slots->isSlotAvailable($service, $candidate, $start),
        );
    }

    /**
     * The UTC start composed from the submitted date and time in the
     * business timezone; null when malformed.
     */
    protected function startAt(string $date, string $time, string $timezone): ?CarbonImmutable
    {
        try {
            return CarbonImmutable::parse($date.' '.$time, $timezone)->utc();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * The requested booking date, defaulting to today in the timezone.
     */
    protected function selectedDate(?string $date, string $timezone): CarbonImmutable
    {
        if ($date !== null) {
            try {
                return CarbonImmutable::parse($date, $timezone);
            } catch (\Throwable) {
                // fall through to today
            }
        }

        return CarbonImmutable::today($timezone);
    }

    /**
     * The staff member picked from the eligible list, if any.
     *
     * @param  Collection<int, User>  $staffMembers
     */
    protected function selectedStaff(Collection $staffMembers): ?User
    {
        $staffId = request()->integer('staff');

        if ($staffId <= 0) {
            return null;
        }

        return $staffMembers->firstWhere('id', $staffId);
    }
}
