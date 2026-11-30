<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\Billing\PlanLimiter;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Shows the workspace owner their active plan, quota usage and the
 * upgrade path (manual subscription requests).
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
            'plans' => Plan::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'pendingSubscription' => $tenant->subscriptions()
                ->where('status', Subscription::STATUS_PENDING)
                ->latest()
                ->first(),
        ]);
    }

    /**
     * Request a manual subscription change, pending admin verification.
     */
    public function subscribe(): RedirectResponse
    {
        $tenant = $this->tenantManager->tenant();

        $validated = request()->validate([
            'plan_id' => [
                'required',
                Rule::exists('plans', 'id')->where('is_active', true),
            ],
        ]);

        $requestedPlan = Plan::query()->findOrFail($validated['plan_id']);

        if ($this->limiter->planFor($tenant)?->is($requestedPlan)) {
            return redirect()->route('tenant.plan.show')->with('error', __('tenant.billing.already_on_plan'));
        }

        $hasPending = $tenant->subscriptions()
            ->where('status', Subscription::STATUS_PENDING)
            ->exists();

        if ($hasPending) {
            return redirect()->route('tenant.plan.show')->with('error', __('tenant.billing.pending_exists'));
        }

        DB::transaction(function () use ($tenant, $requestedPlan): void {
            Subscription::create([
                'tenant_id' => $tenant->id,
                'plan_id' => $requestedPlan->id,
                'gateway' => 'manual',
                'status' => Subscription::STATUS_PENDING,
            ]);
        });

        return redirect()->route('tenant.plan.show')->with('success', __('tenant.billing.requested'));
    }
}
