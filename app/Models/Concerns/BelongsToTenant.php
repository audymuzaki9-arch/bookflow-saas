<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Isolates a tenant-owned model by its tenant_id column.
 *
 * Applies the TenantScope global scope, exposes the tenant() relation and
 * auto-fills tenant_id from the bound tenant on new records.
 */
#[ScopedBy(TenantScope::class)]
trait BelongsToTenant
{
    /**
     * The tenant the record belongs to.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Boot the trait: stamp tenant_id when creating inside a tenant context.
     */
    protected static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model): void {
            $tenantId = app(TenantManager::class)->id();

            if ($tenantId !== null && $model->tenant_id === null) {
                $model->tenant_id = $tenantId;
            }
        });
    }

    /**
     * Begin an unscoped query on this model, ignoring the tenant scope.
     */
    public static function queryWithoutTenant(): Builder
    {
        return (new static)->newQueryWithoutScope(new TenantScope);
    }
}
