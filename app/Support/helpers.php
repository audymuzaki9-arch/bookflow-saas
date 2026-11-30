<?php

use App\Tenancy\TenantManager;
use Illuminate\Support\Number;

if (! function_exists('money')) {
    /**
     * Format a monetary amount. When a tenant is bound to the current
     * execution cycle, its own currency is used; otherwise the platform
     * currency applies.
     */
    function money(float|int|string $amount, ?string $currency = null): string
    {
        $currency ??= app(TenantManager::class)->tenant()?->currency
            ?? config('bookflow.currency', 'USD');

        return Number::currency((float) $amount, $currency, app()->getLocale());
    }
}
