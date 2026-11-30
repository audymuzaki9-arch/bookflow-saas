<?php

/*
|--------------------------------------------------------------------------
| BookFlow Platform Configuration
|--------------------------------------------------------------------------
| Platform-wide defaults that buyers can adapt per deployment.
*/

return [

    /*
     * The currency used for platform-side amounts (plans, revenue)
     * and as a fallback for businesses without a currency set.
     */
    'currency' => env('BOOKFLOW_CURRENCY', 'USD'),

    /*
     * Calendar colors per booking status (FullCalendar event styles).
     */
    'status_colors' => [
        'pending' => ['backgroundColor' => '#f59e0b', 'borderColor' => '#f59e0b'],
        'confirmed' => ['backgroundColor' => '#4f46e5', 'borderColor' => '#4f46e5'],
        'completed' => ['backgroundColor' => '#10b981', 'borderColor' => '#10b981'],
        'cancelled' => ['backgroundColor' => '#94a3b8', 'borderColor' => '#94a3b8'],
        'no_show' => ['backgroundColor' => '#ef4444', 'borderColor' => '#ef4444'],
    ],

];
