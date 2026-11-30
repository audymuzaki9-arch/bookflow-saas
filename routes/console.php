<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
| Tasks the platform scheduler runs. Buyers should point their cron at
| `php artisan schedule:run` once per minute.
*/

Schedule::command('bookflow:send-reminders')
    ->hourly()
    ->withoutOverlapping();
