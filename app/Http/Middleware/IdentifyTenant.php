<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Binds the authenticated user's tenant to the current execution cycle
 * so the TenantScope isolates all tenant-owned model queries.
 */
class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->tenant_id !== null) {
            $tenant = Tenant::find($user->tenant_id);

            if ($tenant !== null) {
                app(TenantManager::class)->start($tenant);
            }
        }

        return $next($request);
    }
}
