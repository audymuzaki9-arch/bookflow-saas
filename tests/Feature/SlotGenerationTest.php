<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkingHour;
use App\Services\Booking\BookingSlotService;
use App\Services\Booking\SlotUnavailableException;
use App\Tenancy\TenantManager;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The slot engine: working hours, breaks, holidays, buffers and
 * existing bookings shape the offered times.
 */
class SlotGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected Service $service;

    protected BookingSlotService $engine;

    protected string $date = '2030-01-07'; // a Monday

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Slot Spa', 'slug' => 'slot-spa']);
        $this->owner = User::create([
            'name' => 'Spa Owner',
            'email' => 'owner@slot.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        app(TenantManager::class)->start($this->tenant);

        $this->service = Service::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Massage',
            'duration_mins' => 30,
            'price' => 20,
        ]);

        $this->engine = app(BookingSlotService::class);
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    /**
     * Open all seven days without a break.
     */
    protected function openDays(array $overrides = []): void
    {
        foreach (range(0, 6) as $day) {
            WorkingHour::create(array_merge([
                'tenant_id' => $this->tenant->id,
                'day_of_week' => $day,
                'start_time' => '09:00',
                'end_time' => '17:00',
                'is_closed' => false,
            ], $overrides[$day] ?? []));
        }
    }

    /**
     * An appointment holding a staff slot.
     */
    protected function book(User $staff, string $start, int $durationMins = 30, int $bufferAfter = 0): Appointment
    {
        $customer = Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Booked Client',
            'phone' => '+10000000',
        ]);

        return Appointment::create([
            'tenant_id' => $this->tenant->id,
            'booking_code' => strtoupper(str_replace(':', '', $start).str_replace('-', '', $this->date)),
            'service_id' => $this->service->id,
            'staff_id' => $staff->id,
            'customer_id' => $customer->id,
            'start_at' => $start,
            'end_at' => CarbonImmutable::parse($start)->addMinutes($durationMins + $bufferAfter),
            'status' => Appointment::STATUS_PENDING,
            'total_price' => 20,
            'payment_status' => Appointment::PAYMENT_UNPAID,
        ]);
    }

    public function test_slots_fill_the_working_window_at_the_block_step(): void
    {
        $this->openDays();

        $slots = $this->engine->availableSlots($this->service, CarbonImmutable::parse($this->date));

        // 30-minute service, no buffers: 09:00 through 16:30 every 30 minutes.
        $this->assertSame(16, $slots->count());
        $this->assertSame('09:00', $slots->first()['start_at']->format('H:i'));
        $this->assertSame('16:30', $slots->last()['start_at']->format('H:i'));
        $this->assertContains('2030-01-07 12:30:00', $slots->keys()->all());
    }

    public function test_the_break_is_not_bookable(): void
    {
        $this->openDays([1 => ['break_start' => '12:00', 'break_end' => '13:00']]);

        $keys = $this->engine
            ->availableSlots($this->service, CarbonImmutable::parse($this->date))
            ->keys();

        $this->assertNotContains('2030-01-07 12:00:00', $keys);
        $this->assertNotContains('2030-01-07 12:30:00', $keys);

        // A delivery ending exactly at the break, and one starting at its
        // end, are both fine.
        $this->assertContains('2030-01-07 11:30:00', $keys);
        $this->assertContains('2030-01-07 13:00:00', $keys);
    }

    public function test_buffers_shape_the_step_and_the_block(): void
    {
        $this->openDays();

        $this->service->update([
            'buffer_before_mins' => 10,
            'buffer_after_mins' => 10,
        ]);

        $slots = $this->engine->availableSlots($this->service, CarbonImmutable::parse($this->date));

        // Step = 10 + 30 + 10 = 50 minutes; the persisted end_at includes
        // the after-buffer. Candidates run on the 50-minute grid until the
        // block (start + 30 + 10) fits before closing: 09:00 through 15:40.
        $this->assertSame(9, $slots->count());
        $this->assertSame('09:00', $slots->first()['start_at']->format('H:i'));
        $this->assertSame('09:50', $slots->values()[1]['start_at']->format('H:i'));
        $this->assertSame('15:40', $slots->last()['start_at']->format('H:i'));
        $this->assertSame('09:40', $slots->first()['end_at']->format('H:i'));
    }

    public function test_a_closed_day_has_no_slots(): void
    {
        $this->openDays([1 => ['is_closed' => true]]);

        $slots = $this->engine->availableSlots($this->service, CarbonImmutable::parse($this->date));

        $this->assertTrue($slots->isEmpty());
    }

    public function test_booked_times_are_removed_from_the_day(): void
    {
        $this->openDays();
        $this->book($this->owner, '2030-01-07 10:00:00');

        $keys = $this->engine
            ->availableSlots($this->service, CarbonImmutable::parse($this->date))
            ->keys();

        $this->assertNotContains('2030-01-07 10:00:00', $keys);
        $this->assertContains('2030-01-07 09:30:00', $keys);
        $this->assertContains('2030-01-07 10:30:00', $keys);
    }

    public function test_a_holiday_blocks_the_whole_day(): void
    {
        $this->openDays();

        $this->tenant->holidays()->create([
            'title' => 'Closure',
            'start_date' => $this->date,
            'end_date' => $this->date,
        ]);

        $slots = $this->engine->availableSlots($this->service, CarbonImmutable::parse($this->date));

        $this->assertTrue($slots->isEmpty());
    }

    public function test_past_slots_are_not_offered(): void
    {
        CarbonImmutable::setTestNow('2030-01-07 10:15:00');
        $this->openDays();

        $keys = $this->engine
            ->availableSlots($this->service, CarbonImmutable::parse($this->date))
            ->keys();

        $this->assertNotContains('2030-01-07 10:00:00', $keys);
        $this->assertContains('2030-01-07 10:30:00', $keys);
    }

    public function test_multiple_staff_members_are_merged_into_the_same_slot(): void
    {
        $this->openDays();

        $colleague = User::create([
            'name' => 'Colleague',
            'email' => 'colleague@slot.test',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->service->staff()->sync([$this->owner->id, $colleague->id]);

        $slots = $this->engine->availableSlots($this->service, CarbonImmutable::parse($this->date));

        $this->assertSame(16, $slots->count());
        $this->assertEqualsCanonicalizing(
            [$this->owner->id, $colleague->id],
            $slots->first()['staff_ids'],
        );
    }

    public function test_a_taken_slot_cannot_be_reserved_twice(): void
    {
        $this->openDays();

        $start = CarbonImmutable::parse('2030-01-07 10:00:00');

        $this->engine->reserve($this->service, $this->owner, $start, [
            'name' => 'First Client',
            'email' => 'first@client.test',
            'phone' => '+11111111',
        ]);

        $this->expectException(SlotUnavailableException::class);

        $this->engine->reserve($this->service, $this->owner, $start, [
            'name' => 'Second Client',
            'email' => 'second@client.test',
            'phone' => '+12222222',
        ]);
    }

    public function test_a_cancelled_booking_frees_its_slot(): void
    {
        $this->openDays();

        $appointment = $this->book($this->owner, '2030-01-07 10:00:00');
        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        $keys = $this->engine
            ->availableSlots($this->service, CarbonImmutable::parse($this->date))
            ->keys();

        $this->assertContains('2030-01-07 10:00:00', $keys);
    }

    public function test_is_slot_available_validates_the_full_block(): void
    {
        $this->openDays();
        $this->service->update(['buffer_before_mins' => 15]);

        $date = CarbonImmutable::parse($this->date);

        // Before opening is never offered.
        $this->assertFalse($this->engine->isSlotAvailable($this->service, $this->owner, $date->setTime(8, 45)));

        // The opening slot is: its preparation may start before opening.
        $this->assertTrue($this->engine->isSlotAvailable($this->service, $this->owner, $date->setTime(9, 0)));

        // The 09:00 booking blocks 08:45–09:30 (15 min preparation, 30 min
        // delivery): 09:30 would prepare during the delivery, 09:45 is
        // free again.
        $this->engine->reserve($this->service, $this->owner, $date->setTime(9, 0), [
            'name' => 'Block Client',
            'email' => 'block@client.test',
            'phone' => '+13333333',
        ]);

        $this->assertFalse($this->engine->isSlotAvailable($this->service, $this->owner, $date->setTime(9, 30)));
        $this->assertTrue($this->engine->isSlotAvailable($this->service, $this->owner, $date->setTime(9, 45)));
        $this->assertTrue($this->engine->isSlotAvailable($this->service, $this->owner, $date->setTime(10, 0)));
    }
}
