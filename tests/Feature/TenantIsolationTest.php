<?php

namespace Tests\Feature;

use App\Models\Holiday;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cross-tenant access must always fail, even with guessed ids (IDOR).
 */
class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenantA;

    protected Tenant $tenantB;

    protected User $ownerB;

    protected Service $serviceA;

    protected ServiceCategory $categoryA;

    protected Holiday $holidayA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenantA = Tenant::create(['name' => 'Alpha Salon', 'slug' => 'alpha-salon']);
        $this->tenantB = Tenant::create(['name' => 'Beta Spa', 'slug' => 'beta-spa']);

        $this->ownerB = User::create([
            'name' => 'Beta Owner',
            'email' => 'owner@beta.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenantB->id,
        ]);

        $this->categoryA = ServiceCategory::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'Alpha Category',
        ]);

        $this->serviceA = Service::create([
            'tenant_id' => $this->tenantA->id,
            'category_id' => $this->categoryA->id,
            'name' => 'Alpha Haircut',
            'duration_mins' => 30,
            'price' => 20,
        ]);

        $this->holidayA = Holiday::create([
            'tenant_id' => $this->tenantA->id,
            'title' => 'Alpha Closure',
            'start_date' => '2030-12-24',
            'end_date' => '2030-12-26',
        ]);
    }

    /**
     * Records of other tenants cannot be viewed.
     */
    public function test_tenant_b_cannot_view_tenant_a_records(): void
    {
        $this->actingAs($this->ownerB)
            ->get(route('tenant.services.edit', $this->serviceA))
            ->assertNotFound();

        $this->actingAs($this->ownerB)
            ->get(route('tenant.holidays.edit', $this->holidayA))
            ->assertNotFound();
    }

    /**
     * Records of other tenants cannot be updated.
     */
    public function test_tenant_b_cannot_update_tenant_a_records(): void
    {
        $this->actingAs($this->ownerB)
            ->put(route('tenant.services.update', $this->serviceA), [
                'name' => 'Hijacked Service',
                'duration_mins' => '30',
                'price' => '99',
            ])
            ->assertNotFound();

        $this->assertSame('Alpha Haircut', $this->serviceA->fresh()->name);

        $this->actingAs($this->ownerB)
            ->put(route('tenant.holidays.update', $this->holidayA), [
                'title' => 'Hijacked Holiday',
                'start_date' => '2030-12-24',
                'end_date' => '2030-12-26',
            ])
            ->assertNotFound();

        $this->assertSame('Alpha Closure', $this->holidayA->fresh()->title);
    }

    /**
     * Records of other tenants cannot be deleted.
     */
    public function test_tenant_b_cannot_delete_tenant_a_records(): void
    {
        $this->actingAs($this->ownerB)
            ->delete(route('tenant.services.destroy', $this->serviceA))
            ->assertNotFound();

        $this->actingAs($this->ownerB)
            ->delete(route('tenant.categories.destroy', $this->categoryA))
            ->assertNotFound();

        $this->actingAs($this->ownerB)
            ->delete(route('tenant.holidays.destroy', $this->holidayA))
            ->assertNotFound();

        $this->assertDatabaseHas('services', ['id' => $this->serviceA->id]);
        $this->assertDatabaseHas('service_categories', ['id' => $this->categoryA->id]);
        $this->assertDatabaseHas('holidays', ['id' => $this->holidayA->id]);
    }

    /**
     * Records of other tenants cannot be attached via form fields.
     */
    public function test_tenant_b_cannot_reference_tenant_a_categories(): void
    {
        $this->actingAs($this->ownerB)
            ->post(route('tenant.services.store'), [
                'name' => 'Beta Massage',
                'category_id' => (string) $this->categoryA->id,
                'duration_mins' => '45',
                'price' => '40',
            ])
            ->assertSessionHasErrors('category_id');

        $service = Service::query()->where('name', 'Beta Massage')->first();

        $this->assertNull($service, 'The service must not be created with a foreign category.');
    }
}
