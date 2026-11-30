<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlanRequest;
use App\Http\Requests\Admin\UpdatePlanRequest;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CRUD for subscription plans with feature quotas.
 */
class PlanController extends Controller
{
    /**
     * List all subscription plans.
     */
    public function index(): View
    {
        return view('admin.plans.index', [
            'plans' => Plan::orderBy('sort_order')->orderBy('price_monthly')->paginate(20),
        ]);
    }

    /**
     * Show the plan creation form.
     */
    public function create(): View
    {
        return view('admin.plans.create');
    }

    /**
     * Store a newly created plan.
     */
    public function store(StorePlanRequest $request): RedirectResponse
    {
        Plan::create($request->toPlanData());

        return redirect()->route('admin.plans.index')
            ->with('success', __('admin.plans.created'));
    }

    /**
     * Show the plan editing form.
     */
    public function edit(Plan $plan): View
    {
        return view('admin.plans.edit', ['plan' => $plan]);
    }

    /**
     * Update the given plan.
     */
    public function update(UpdatePlanRequest $request, Plan $plan): RedirectResponse
    {
        $plan->update($request->toPlanData());

        return redirect()->route('admin.plans.index')
            ->with('success', __('admin.plans.updated'));
    }

    /**
     * Remove the given plan.
     */
    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', __('admin.plans.deleted'));
    }
}
