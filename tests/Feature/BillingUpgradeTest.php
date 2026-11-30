<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The workspace upgrade flow: owners request a plan, the platform
 * verifies it.
 */
class BillingUpgradeTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected User $superAdmin;

    protected Plan $starter;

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

        $this->starter = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_monthly' => 19,
            'price_yearly' => 190,
            'max_staff' => 5,
            'max_services' => 20,
            'max_bookings_month' => 500,
            'sort_order' => 2,
        ]);

        $this->tenant = Tenant::create(['name' => 'Upgrade Spa', 'slug' => 'upgrade-spa']);

        $this->owner = User::create([
            'name' => 'Upgrade Owner',
            'email' => 'owner@upgrade.test',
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

        $this->superAdmin = User::create([
            'name' => 'Platform Admin',
            'email' => 'platform@bookflow.test',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);
    }

    public function test_the_owner_can_request_a_plan_upgrade(): void
    {
        $this->actingAs($this->owner)
            ->post(route('tenant.plan.subscribe'), ['plan_id' => $this->starter->id])
            ->assertRedirect(route('tenant.plan.show'))
            ->assertSessionHas('success');

        $pending = $this->tenant->subscriptions()->where('status', Subscription::STATUS_PENDING)->firstOrFail();

        $this->assertSame($this->starter->id, $pending->plan_id);
        $this->assertSame('manual', $pending->gateway);

        // The active plan is untouched until the platform verifies.
        $this->assertSame('free', $this->tenant->activeSubscription->plan->slug);
    }

    public function test_a_second_pending_request_is_blocked(): void
    {
        $this->actingAs($this->owner)->post(route('tenant.plan.subscribe'), ['plan_id' => $this->starter->id]);

        $this->actingAs($this->owner)
            ->post(route('tenant.plan.subscribe'), ['plan_id' => $this->starter->id])
            ->assertSessionHas('error');

        $this->assertSame(1, $this->tenant->subscriptions()->where('status', Subscription::STATUS_PENDING)->count());
    }

    public function test_requesting_the_current_plan_is_blocked(): void
    {
        $free = Plan::query()->where('slug', 'free')->firstOrFail();

        $this->actingAs($this->owner)
            ->post(route('tenant.plan.subscribe'), ['plan_id' => $free->id])
            ->assertSessionHas('error');

        $this->assertSame(0, $this->tenant->subscriptions()->where('status', Subscription::STATUS_PENDING)->count());
    }

    public function test_verification_activates_the_new_plan_and_expires_the_old_one(): void
    {
        $this->actingAs($this->owner)->post(route('tenant.plan.subscribe'), ['plan_id' => $this->starter->id]);

        $pending = $this->tenant->subscriptions()->where('status', Subscription::STATUS_PENDING)->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.subscriptions.verify', $pending))
            ->assertRedirect();

        $this->assertSame(1, $this->tenant->subscriptions()->where('status', Subscription::STATUS_ACTIVE)->count());
        $this->assertSame('starter', $this->tenant->activeSubscription->plan->slug);
        $this->assertSame(
            1,
            $this->tenant->subscriptions()->where('status', Subscription::STATUS_EXPIRED)->count(),
        );
    }
}
