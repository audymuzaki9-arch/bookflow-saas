<?php

namespace App\Services\Tenancy;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates a tenant workspace with its owner account and starting
 * subscription in a single transaction.
 */
class TenantProvisioner
{
    /**
     * Provision a new tenant, owner account and a Free plan subscription.
     */
    public function provision(string $businessName, string $ownerName, string $email, string $password): Tenant
    {
        return DB::transaction(function () use ($businessName, $ownerName, $email, $password): Tenant {
            $tenant = Tenant::create([
                'name' => $businessName,
                'slug' => $this->uniqueSlug($businessName),
            ]);

            $owner = User::create([
                'name' => $ownerName,
                'email' => $email,
                'password' => Hash::make($password),
                'tenant_id' => $tenant->id,
                'role' => User::ROLE_TENANT,
                'status' => 'active',
            ]);

            $tenant->update(['owner_id' => $owner->id]);

            $freePlan = Plan::query()->where('slug', 'free')->first();

            if ($freePlan !== null) {
                Subscription::create([
                    'tenant_id' => $tenant->id,
                    'plan_id' => $freePlan->id,
                    'gateway' => 'none',
                    'status' => Subscription::STATUS_ACTIVE,
                    'starts_at' => now(),
                ]);
            }

            return $tenant->refresh();
        });
    }

    /**
     * Derive a unique URL slug for the business name.
     */
    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) !== '' ? Str::slug($name) : 'business';
        $slug = $base;
        $suffix = 2;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
