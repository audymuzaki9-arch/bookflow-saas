<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures only platform super admins reach the admin panel.
 */
class EnsureUserIsSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isSuperAdmin()) {
            // Authenticated non-admins are sent to the public root; sending
            // them back to the sign-in form would loop with the guest guard.
            return $user === null
                ? redirect()->route('admin.login')
                : redirect('/');
        }

        return $next($request);
    }
}
