<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks the /install routes once the application has been installed
 * so the installer can never be re-run or abused by outsiders.
 */
class EnsureAppNotInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (is_file(storage_path('installed'))) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
