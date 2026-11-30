<?php

namespace App\Services\Billing;

use App\Models\Plan;
use App\Models\Tenant;

/**
 * Computes plan quotas and usage for a tenant, powering the
 * plan-limit enforcement across the workspace.
 */
class PlanLimiter
{
    /**
     * Quota key for additional staff accounts.
     */
    public const KEY_STAFF = 'max_staff';

    /**
     * Quota key for bookable services.
     */
    public const KEY_SERVICES = 'max_services';

    /**
     * Quota key for bookings created per month.
     */
    public const KEY_BOOKINGS = 'max_bookings_month';

    /**
     * The effective plan for the tenant: the active subscription's plan
     * or the Free plan as a fallback.
     */
    public function planFor(Tenant $tenant): ?Plan
    {
        return $tenant->activeSubscription?->plan
            ?? Plan::query()->where('slug', 'free')->first();
    }

    /**
     * How many items of the given quota key are already in use.
     */
    public function used(Tenant $tenant, string $key): int
    {
        return match ($key) {
            self::KEY_STAFF => $tenant->users()->count(),
            self::KEY_SERVICES => $tenant->services()->count(),
            self::KEY_BOOKINGS => $tenant->appointments()
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            default => 0,
        };
    }

    /**
     * Whether the tenant already consumed the given quota.
     */
    public function isLimitReached(Tenant $tenant, string $key): bool
    {
        $plan = $this->planFor($tenant);

        if ($plan === null) {
            // No plans are configured on the platform; never lock workspaces.
            return false;
        }

        return $this->used($tenant, $key) >= (int) $plan->{$key};
    }

    /**
     * Quota summary for the workspace UI.
     *
     * @return array<string, array{used: int, limit: int}>
     */
    public function usageSummary(Tenant $tenant): array
    {
        $plan = $this->planFor($tenant);

        return collect([self::KEY_STAFF, self::KEY_SERVICES, self::KEY_BOOKINGS])
            ->mapWithKeys(fn (string $key): array => [
                $key => [
                    'used' => $this->used($tenant, $key),
                    'limit' => (int) ($plan?->{$key} ?? 0),
                ],
            ])
            ->all();
    }
}
