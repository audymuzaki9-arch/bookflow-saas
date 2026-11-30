<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The status transitions a workspace applies to bookings.
 */
class AppointmentStatusTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Status Spa', 'slug' => 'status-spa']);

        $this->owner = User::create([
            'name' => 'Status Owner',
            'email' => 'owner@status.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $customer = Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Status Client',
            'phone' => '+1555000111',
        ]);

        $this->appointment = Appointment::create([
            'tenant_id' => $this->tenant->id,
            'booking_code' => 'STATION1',
            'service_id' => $this->tenant->services()->create([
                'name' => 'Checkup',
                'duration_mins' => 30,
                'price' => 10,
            ])->id,
            'staff_id' => $this->owner->id,
            'customer_id' => $customer->id,
            'start_at' => now()->addDay(),
            'end_at' => now()->addDay()->addMinutes(30),
            'status' => Appointment::STATUS_PENDING,
            'total_price' => 10,
            'payment_status' => Appointment::PAYMENT_UNPAID,
        ]);
    }

    public function test_a_pending_booking_can_be_confirmed(): void
    {
        $this->actingAs($this->owner)
            ->post(route('tenant.appointments.confirm', $this->appointment))
            ->assertRedirect(route('tenant.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(Appointment::STATUS_CONFIRMED, $this->appointment->fresh()->status);
    }

    public function test_a_confirmed_booking_can_be_completed(): void
    {
        $this->appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        $this->actingAs($this->owner)
            ->post(route('tenant.appointments.complete', $this->appointment))
            ->assertSessionHas('success');

        $this->assertSame(Appointment::STATUS_COMPLETED, $this->appointment->fresh()->status);
    }

    public function test_a_pending_booking_can_be_cancelled(): void
    {
        $this->actingAs($this->owner)
            ->post(route('tenant.appointments.cancel', $this->appointment))
            ->assertSessionHas('success');

        $this->assertSame(Appointment::STATUS_CANCELLED, $this->appointment->fresh()->status);
    }

    public function test_invalid_transitions_are_rejected(): void
    {
        $this->appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        $this->actingAs($this->owner)
            ->post(route('tenant.appointments.confirm', $this->appointment))
            ->assertSessionHas('error');

        $this->assertSame(Appointment::STATUS_CANCELLED, $this->appointment->fresh()->status);

        $this->actingAs($this->owner)
            ->post(route('tenant.appointments.complete', $this->appointment))
            ->assertSessionHas('error');

        $this->assertSame(Appointment::STATUS_CANCELLED, $this->appointment->fresh()->status);
    }

    public function test_staff_cannot_change_booking_statuses(): void
    {
        $staff = User::create([
            'name' => 'Status Staff',
            'email' => 'staff@status.test',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->actingAs($staff)
            ->post(route('tenant.appointments.confirm', $this->appointment))
            ->assertRedirect(route('tenant.dashboard'));

        $this->assertSame(Appointment::STATUS_PENDING, $this->appointment->fresh()->status);
    }
}
