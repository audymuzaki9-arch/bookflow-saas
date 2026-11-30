<?php

use App\Http\Controllers\Booking\ConfirmationController;
use App\Http\Controllers\Booking\IcsController;
use App\Http\Controllers\Booking\PageController;
use App\Http\Controllers\Booking\SlotController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Booking Page
|--------------------------------------------------------------------------
| White-label page where customers book the services of a business.
| The tenant is resolved by slug and bound to the tenancy core inside
| the controllers before any scoped query runs.
*/

Route::prefix('book/{tenant}')
    ->name('booking.')
    ->middleware('web')
    ->group(function (): void {
        Route::get('/', [PageController::class, 'index'])->name('home');
        Route::get('book/{service}', [SlotController::class, 'show'])->name('slots');
        Route::post('book/{service}', [SlotController::class, 'store'])->name('slots.store');
        Route::get('confirmed/{code}', [ConfirmationController::class, 'show'])->name('confirmation');
        Route::get('confirmed/{code}/ics', [IcsController::class, 'show'])->name('ics');
    });
