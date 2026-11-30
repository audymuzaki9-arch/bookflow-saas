<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The month calendar of the workspace: page, JSON feed and access
 * control.
 */
class CalendarTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Cal Spa', 'slug' => 'cal-spa']);

        $this->owner = User::create([
            'name' => 'Cal Owner',
            'email' => 'owner@cal.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $customer = Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Cal Client',
            'phone' => '+1555000555',
        ]);

        $this->appointment = Appointment::create([
            'tenant_id' => $this->tenant->id,
            'booking_code' => 'CALTEST1',
            'service_id' => $this->tenant->services()->create([
                'name' => 'Facial',
                'duration_mins' => 30,
                'price' => 10,
            ])->id,
            'staff_id' => $this->owner->id,
            'customer_id' => $customer->id,
            'start_at' => now()->addDays(2)->setTime(10, 0),
            'end_at' => now()->addDays(2)->setTime(10, 30),
            'status' => Appointment::STATUS_PENDING,
            'total_price' => 10,
            'payment_status' => Appointment::PAYMENT_UNPAID,
        ]);
    }

    public function test_owners_see_the_calendar_page(): void
    {
        $this->actingAs($this->owner)
            ->get(route('tenant.calendar'))
            ->assertOk()
            ->assertSee(__('tenant.calendar.title'));
    }

    public function test_the_feed_returns_bookings_with_status_colors(): void
    {
        $this->actingAs($this->owner)
            ->get(route('tenant.calendar.events', [
                'start' => now()->subDays(7)->toDateString(),
                'end' => now()->addDays(7)->toDateString(),
            ]))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.extendedProps.reference', 'CALTEST1')
            ->assertJsonPath('0.backgroundColor', '#f59e0b');
    }

    public function test_the_feed_only_covers_the_requested_range(): void
    {
        $this->actingAs($this->owner)
            ->get(route('tenant.calendar.events', [
                'start' => now()->subDays(7)->toDateString(),
                'end' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_staff_can_read_the_calendar_but_not_other_tenants(): void
    {
        $staff = User::create([
            'name' => 'Cal Staff',
            'email' => 'staff@cal.test',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $this->actingAs($staff)
            ->get(route('tenant.calendar.events'))
            ->assertOk()
            ->assertJsonCount(1);

        $rival = Tenant::create(['name' => 'Rival Spa', 'slug' => 'rival-spa']);

        $rivalOwner = User::create([
            'name' => 'Rival Owner',
            'email' => 'owner@rival.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $rival->id,
        ]);

        $this->actingAs($rivalOwner)
            ->get(route('tenant.calendar.events'))
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_guests_cannot_open_the_calendar(): void
    {
        $this->get(route('tenant.calendar'))
            ->assertRedirect(route('tenant.login'));
    }
}
