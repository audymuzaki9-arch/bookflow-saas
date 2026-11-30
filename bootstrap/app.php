<?php

use App\Http\Middleware\EnsureAppNotInstalled;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Http\Middleware\IdentifyTenant;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            require __DIR__.'/../routes/installer.php';
            require __DIR__.'/../routes/admin.php';
            require __DIR__.'/../routes/tenant.php';
            require __DIR__.'/../routes/booking.php';
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'tenant' => IdentifyTenant::class,
            'installer.locked' => EnsureAppNotInstalled::class,
            'super_admin' => EnsureUserIsSuperAdmin::class,
            'role' => EnsureRole::class,
        ]);

        // Guard redirects: guests land on the sign-in form of their own area,
        // already authenticated users on the dashboard they may access.
        $middleware->redirectGuestsTo(
            fn (Request $request): string => $request->is('admin', 'admin/*')
                ? route('admin.login')
                : route('tenant.login'),
        );

        $middleware->redirectUsersTo(
            fn (Request $request): string => $request->user()?->isSuperAdmin()
                ? route('admin.dashboard')
                : route('tenant.dashboard'),
        );

        // Tenant binding must happen before route model bindings resolve so
        // scoped bindings 404 on cross-tenant ids instead of leaking data.
        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: IdentifyTenant::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
