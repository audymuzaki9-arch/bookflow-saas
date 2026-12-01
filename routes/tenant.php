<?php

use App\Http\Controllers\Tenant\AppointmentController;
use App\Http\Controllers\Tenant\Auth\LoginController as TenantLoginController;
use App\Http\Controllers\Tenant\Auth\NewPasswordController as TenantNewPasswordController;
use App\Http\Controllers\Tenant\Auth\PasswordResetLinkController as TenantPasswordResetLinkController;
use App\Http\Controllers\Tenant\Auth\RegisterController;
use App\Http\Controllers\Tenant\CalendarController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\HolidayController;
use App\Http\Controllers\Tenant\PlanController;
use App\Http\Controllers\Tenant\ServiceCategoryController;
use App\Http\Controllers\Tenant\ServiceController;
use App\Http\Controllers\Tenant\StaffController;
use App\Http\Controllers\Tenant\WorkingHourController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Workspace
|--------------------------------------------------------------------------
| Business workspace area: services, staff, schedules and holidays.
| Every query inside is isolated per tenant by the tenancy core.
*/

Route::middleware('web')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [TenantLoginController::class, 'create'])->name('tenant.login');
        Route::post('login', [TenantLoginController::class, 'store'])
            ->middleware('throttle:login')
            ->name('tenant.login.store');
        Route::get('register', [RegisterController::class, 'create'])->name('tenant.register');
        Route::post('register', [RegisterController::class, 'store'])
            ->middleware('throttle:login')
            ->name('tenant.register.store');
        Route::get('forgot-password', [TenantPasswordResetLinkController::class, 'create'])->name('tenant.password.request');
        Route::post('forgot-password', [TenantPasswordResetLinkController::class, 'store'])
            ->middleware('throttle:login')
            ->name('tenant.password.email');
        Route::get('reset-password/{token}', [TenantNewPasswordController::class, 'create'])->name('tenant.password.reset');
        Route::post('reset-password', [TenantNewPasswordController::class, 'update'])
            ->middleware('throttle:login')
            ->name('tenant.password.update');
    });

    Route::post('logout', [TenantLoginController::class, 'destroy'])->name('tenant.logout');

    Route::prefix('app')
        ->name('tenant.')
        ->middleware(['auth', 'tenant', 'role:tenant,staff'])
        ->group(function (): void {
            Route::get('/', DashboardController::class)->name('dashboard');
            Route::get('calendar', [CalendarController::class, 'index'])->name('calendar');
            Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

            // Management area: workspace owners only.
            Route::middleware('role:tenant')->group(function (): void {
                Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
                Route::post('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
                Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

                Route::resource('services', ServiceController::class);
                Route::resource('categories', ServiceCategoryController::class)
                    ->except(['show', 'create', 'edit']);
                Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
                Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
                Route::delete('staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
                Route::get('settings/working-hours', [WorkingHourController::class, 'edit'])->name('working-hours.edit');
                Route::put('settings/working-hours', [WorkingHourController::class, 'update'])->name('working-hours.update');
                Route::resource('holidays', HolidayController::class)->except(['show']);
                Route::get('plan', PlanController::class)->name('plan.show');
                Route::post('plan/subscribe', [PlanController::class, 'subscribe'])->name('plan.subscribe');
            });
        });
});
