<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Services\Billing\PlanLimiter;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;

/**
 * Shows the workspace owner their active plan and quota usage.
 */
class PlanController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected PlanLimiter $limiter,
    ) {}

    /**
     * Render the plan and usage page.
     */
    public function __invoke(): View
    {
        $tenant = $this->tenantManager->tenant();

        return view('tenant.plan.show', [
            'plan' => $this->limiter->planFor($tenant),
            'usage' => $this->limiter->usageSummary($tenant),
        ]);
    }
}
