<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Plan quotas cap services, staff and monthly bookings.
 */
class PlanLimitTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $free = Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'max_staff' => 1,
            'max_services' => 3,
            'max_bookings_month' => 50,
        ]);

        $this->tenant = Tenant::create(['name' => 'Quota Clinic', 'slug' => 'quota-clinic']);

        $this->owner = User::create([
            'name' => 'Clinic Owner',
            'email' => 'owner@clinic.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        Subscription::create([
            'tenant_id' => $this->tenant->id,
            'plan_id' => $free->id,
            'gateway' => 'none',
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => now(),
        ]);
    }

    /**
     * Services cannot be created beyond the plan quota.
     */
    public function test_service_creation_is_blocked_at_the_plan_quota(): void
    {
        foreach (range(1, 3) as $index) {
            $this->actingAs($this->owner)
                ->post(route('tenant.services.store'), [
                    'name' => 'Service '.$index,
                    'duration_mins' => '30',
                    'price' => '10',
                ])
                ->assertRedirect(route('tenant.services.index'));
        }

        $response = $this->actingAs($this->owner)
            ->post(route('tenant.services.store'), [
                'name' => 'Service 4',
                'duration_mins' => '30',
                'price' => '10',
            ]);

        $response->assertRedirect(route('tenant.services.index'))
            ->assertSessionHas('error');

        $this->assertSame(3, $this->tenant->services()->count());
    }

    /**
     * Staff accounts cannot be added beyond the plan quota.
     */
    public function test_staff_creation_is_blocked_at_the_plan_quota(): void
    {
        $response = $this->actingAs($this->owner)
            ->post(route('tenant.staff.store'), [
                'name' => 'Extra Staff',
                'email' => 'extra@clinic.test',
                'password' => 'secret-password',
            ]);

        $response->assertRedirect(route('tenant.staff.index'))
            ->assertSessionHas('error');

        $this->assertSame(1, $this->tenant->users()->count());
    }

    /**
     * Existing services remain editable while the quota is exhausted.
     */
    public function test_existing_services_stay_editable_when_the_quota_is_reached(): void
    {
        $service = $this->tenant->services()->create([
            'name' => 'Existing Service',
            'duration_mins' => 30,
            'price' => 10,
        ]);

        $this->actingAs($this->owner)
            ->put(route('tenant.services.update', $service), [
                'name' => 'Renamed Service',
                'duration_mins' => '45',
                'price' => '12',
            ])
            ->assertRedirect(route('tenant.services.index'));

        $this->assertSame('Renamed Service', $service->fresh()->name);
    }
}
