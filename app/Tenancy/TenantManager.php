<?php

namespace App\Tenancy;

use App\Models\Tenant;

/**
 * Holds the tenant resolved for the current execution cycle (request or job)
 * so global scopes can filter tenant-owned models automatically.
 */
class TenantManager
{
    /**
     * The tenant currently bound to the execution cycle, if any.
     */
    protected ?Tenant $tenant = null;

    /**
     * Bind the given tenant as the current one.
     */
    public function start(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    /**
     * Unbind the current tenant, making tenant queries unscoped.
     */
    public function end(): void
    {
        $this->tenant = null;
    }

    /**
     * The currently bound tenant instance.
     */
    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    /**
     * The primary key of the currently bound tenant.
     */
    public function id(): ?int
    {
        return $this->tenant?->getKey();
    }

    /**
     * Run the given callback with the current tenant unbound
     * (queries become unscoped), then restore the previous state.
     */
    public function runWithoutTenant(callable $callback): mixed
    {
        $previous = $this->tenant;

        $this->end();

        try {
            return $callback();
        } finally {
            if ($previous !== null) {
                $this->start($previous);
            }
        }
    }
}
