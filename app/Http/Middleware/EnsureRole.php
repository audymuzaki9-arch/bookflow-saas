<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restricts a route to the authenticated user's role(s).
 *
 * Role violators are sent back to the dashboard belonging to their
 * own area instead of receiving a bare error page.
 */
class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('tenant.login');
        }

        if (! in_array($user->role, $roles, true)) {
            return $user->isSuperAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('tenant.dashboard');
        }

        return $next($request);
    }
}
