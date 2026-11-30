<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Guests are redirected to the workspace sign-in page.
     */
    public function test_guests_cannot_reach_the_workspace(): void
    {
        $this->get('/app')->assertRedirect(route('tenant.login'));
        $this->get(route('tenant.services.index'))->assertRedirect(route('tenant.login'));
    }

    /**
     * Registering creates a tenant, its owner and a Free subscription.
     */
    public function test_a_business_can_register_and_gets_the_free_plan(): void
    {
        Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'max_staff' => 1,
            'max_services' => 3,
            'max_bookings_month' => 50,
        ]);

        $response = $this->post(route('tenant.register.store'), [
            'business_name' => 'Bliss Spa',
            'name' => 'Rina Owner',
            'email' => 'rina@bliss.test',
            'password' => 'Password!234',
            'password_confirmation' => 'Password!234',
        ]);

        $response->assertRedirect(route('tenant.dashboard'));
        $this->assertAuthenticated();

        $tenant = Tenant::query()->where('slug', 'bliss-spa')->first();

        $this->assertNotNull($tenant);
        $this->assertSame('Bliss Spa', $tenant->name);

        $owner = $tenant->owner;

        $this->assertNotNull($owner);
        $this->assertSame('rina@bliss.test', $owner->email);
        $this->assertTrue($owner->isWorkspaceOwner());

        $subscription = $tenant->activeSubscription;

        $this->assertNotNull($subscription);
        $this->assertSame('free', $subscription->plan->slug);
        $this->assertTrue($subscription->isActive());
    }

    /**
     * Platform super admins are kept out of tenant workspaces.
     */
    public function test_super_admins_cannot_enter_the_workspace(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@workspace.test',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin)
            ->get('/app')
            ->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Staff may see the dashboard but not the management area.
     */
    public function test_staff_cannot_open_the_management_area(): void
    {
        $tenant = Tenant::create(['name' => 'Busy Barber', 'slug' => 'busy-barber']);

        $staff = User::create([
            'name' => 'Staff Member',
            'email' => 'staff@busy.test',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
            'tenant_id' => $tenant->id,
        ]);

        $this->actingAs($staff)
            ->get(route('tenant.services.index'))
            ->assertRedirect(route('tenant.dashboard'));

        $this->actingAs($staff)
            ->get('/app')
            ->assertOk();
    }
}
