<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Tenancy\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenancyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tenant-owned models are stamped with tenant_id on creation.
     */
    public function test_auto_fills_tenant_id_when_creating_a_model_inside_a_tenant_context(): void
    {
        $tenant = Tenant::create(['name' => 'Test Clinic', 'slug' => 'test-clinic']);

        $manager = app(TenantManager::class);
        $manager->start($tenant);

        $staff = User::create([
            'name' => 'Staff Test',
            'email' => 'staff@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
        ]);

        $this->assertSame($tenant->id, $staff->tenant_id);
        $this->assertTrue($staff->tenant->is($tenant));
    }

    /**
     * Queries on tenant-owned models are restricted to the bound tenant.
     */
    public function test_restricts_tenant_owned_queries_to_the_bound_tenant(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $tenant = Tenant::create(['name' => 'Test Salon', 'slug' => 'test-salon']);

        $manager = app(TenantManager::class);
        $manager->start($tenant);

        $staff = User::create([
            'name' => 'Tenant Staff',
            'email' => 'tenant-staff@test.local',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
        ]);

        // Bound tenant: only tenant-owned records are visible.
        $this->assertSame(1, User::count());
        $this->assertTrue(User::first()->is($staff));
        $this->assertSame(2, User::queryWithoutTenant()->count());
        $this->assertTrue($superAdmin->exists);
    }

    /**
     * The manager restores the previous tenant after an unscoped run.
     */
    public function test_restores_the_previous_tenant_after_run_without_tenant(): void
    {
        $tenant = Tenant::create(['name' => 'Test Spa', 'slug' => 'test-spa']);

        $manager = app(TenantManager::class);
        $manager->start($tenant);

        $unscopedCount = $manager->runWithoutTenant(fn (): int => User::count());

        $this->assertSame(0, $unscopedCount);
        $this->assertTrue($manager->tenant()->is($tenant));
    }
}
