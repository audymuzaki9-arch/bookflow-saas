<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Guests are redirected to the login page.
     */
    public function test_guests_cannot_reach_the_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get(route('admin.plans.index'))->assertRedirect(route('admin.login'));
    }

    /**
     * A super admin can sign in through the login form.
     */
    public function test_super_admin_can_sign_in(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@test.local',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($superAdmin);

        $this->actingAs($superAdmin)
            ->withoutVite()
            ->get('/admin')
            ->assertOk()
            ->assertSee(__('admin.dashboard.title'));
    }

    /**
     * Non super admin accounts are rejected at the panel.
     */
    public function test_non_admin_accounts_cannot_access_the_panel(): void
    {
        $tenant = Tenant::create(['name' => 'Test Business', 'slug' => 'test-business']);

        $tenantUser = User::create([
            'name' => 'Business Owner',
            'email' => 'owner@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $tenant->id,
        ]);

        // Signing in through the admin form with non-admin credentials is
        // rejected and the user stays a guest.
        $this->post(route('admin.login.store'), [
            'email' => 'owner@test.local',
            'password' => 'secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        // Even when authenticated, non-admins are kept out of the panel.
        $this->actingAs($tenantUser)
            ->get('/admin')
            ->assertRedirect('/');
    }

    /**
     * Plans are only manageable by super admins.
     */
    public function test_plan_management_requires_super_admin(): void
    {
        $tenantUser = User::create([
            'name' => 'Business Owner',
            'email' => 'owner2@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
        ]);

        $this->actingAs($tenantUser)
            ->get(route('admin.plans.index'))
            ->assertRedirect('/');

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin2@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.plans.index'))
            ->assertOk();
    }

    /**
     * Plans can be created, updated and removed by the super admin.
     */
    public function test_super_admin_can_manage_plans(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin3@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superAdmin)->post(route('admin.plans.store'), [
            'name' => 'Growth',
            'slug' => 'growth',
            'price_monthly' => '29.90',
            'price_yearly' => '299.00',
            'max_staff' => '10',
            'max_services' => '50',
            'max_bookings_month' => '2000',
            'features_list' => 'booking_page, online_payments, custom_branding',
            'is_active' => '1',
            'sort_order' => '2',
        ]);

        $response->assertRedirect(route('admin.plans.index'));

        $plan = Plan::where('slug', 'growth')->first();

        $this->assertNotNull($plan);
        $this->assertSame('29.90', $plan->price_monthly);
        $this->assertSame(['booking_page', 'online_payments', 'custom_branding'], $plan->features);

        $this->actingAs($superAdmin)
            ->put(route('admin.plans.update', $plan), [
                'name' => 'Growth Plus',
                'slug' => 'growth-plus',
                'price_monthly' => '39.90',
                'price_yearly' => '399.00',
                'max_staff' => '15',
                'max_services' => '60',
                'max_bookings_month' => '3000',
                'features_list' => 'booking_page, online_payments',
                'is_active' => '1',
                'sort_order' => '2',
            ])
            ->assertRedirect(route('admin.plans.index'));

        $this->assertSame('Growth Plus', $plan->fresh()->name);

        $this->actingAs($superAdmin)
            ->delete(route('admin.plans.destroy', $plan))
            ->assertRedirect(route('admin.plans.index'));

        $this->assertNull($plan->fresh());
    }

    /**
     * Plan slugs stay unique across plans.
     */
    public function test_plan_slug_must_be_unique(): void
    {
        Plan::create([
            'name' => 'Existing',
            'slug' => 'existing',
            'max_staff' => 1,
            'max_services' => 1,
            'max_bookings_month' => 10,
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin4@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin)
            ->post(route('admin.plans.store'), [
                'name' => 'Duplicate',
                'slug' => 'existing',
                'price_monthly' => '10.00',
                'price_yearly' => '100.00',
                'max_staff' => '1',
                'max_services' => '1',
                'max_bookings_month' => '10',
            ])
            ->assertSessionHasErrors('slug');
    }
}
