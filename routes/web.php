<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'installed' => file_exists(storage_path('installed')),
    ]);
})->name('home');
