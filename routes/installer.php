<?php

use App\Http\Controllers\Installer\InstallerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Installer
|--------------------------------------------------------------------------
| Guided installation wizard for non-technical buyers. All routes except
| the final "complete" screen are blocked by the `installer.locked`
| middleware once the application has been installed.
*/

Route::middleware(['web', 'installer.locked'])
    ->prefix('install')
    ->name('installer.')
    ->group(function (): void {
        Route::get('/', [InstallerController::class, 'requirements'])->name('requirements');
        Route::get('/environment', [InstallerController::class, 'environment'])->name('environment');
        Route::post('/environment', [InstallerController::class, 'saveEnvironment'])->name('environment.save');
        Route::get('/account', [InstallerController::class, 'account'])->name('account');
        Route::post('/account', [InstallerController::class, 'saveAccount'])->name('account.save');
    });

Route::middleware('web')
    ->get('/install/complete', [InstallerController::class, 'complete'])
    ->name('installer.complete');
