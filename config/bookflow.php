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

];
