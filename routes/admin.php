<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GatewaySettingController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\TenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Super Admin Panel
|--------------------------------------------------------------------------
| Platform management for the SaaS owner: analytics, subscription plans,
| tenant overview and payment gateway configuration.
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('web')
    ->group(function (): void {
        Route::middleware('guest')->group(function (): void {
            Route::get('login', [LoginController::class, 'create'])->name('login');
            Route::post('login', [LoginController::class, 'store'])
                ->middleware('throttle:admin-login')
                ->name('login.store');
            Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
            Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->middleware('throttle:admin-login')
                ->name('password.email');
            Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
            Route::post('reset-password', [NewPasswordController::class, 'update'])
                ->middleware('throttle:admin-login')
                ->name('password.update');
        });

        Route::middleware(['auth', 'super_admin'])->group(function (): void {
            Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

            Route::get('/', DashboardController::class)->name('dashboard');

            Route::resource('plans', PlanController::class);
            Route::get('subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
            Route::post('subscriptions/{subscription}/verify', [SubscriptionController::class, 'verify'])->name('subscriptions.verify');
            Route::post('subscriptions/{subscription}/reject', [SubscriptionController::class, 'reject'])->name('subscriptions.reject');

            Route::get('gateways', [GatewaySettingController::class, 'edit'])->name('gateways.edit');
            Route::put('gateways', [GatewaySettingController::class, 'update'])->name('gateways.update');

            Route::get('tenants', [TenantController::class, 'index'])->name('tenants.index');
        });
    });
