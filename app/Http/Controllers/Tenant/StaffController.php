<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\StoreStaffRequest;
use App\Models\User;
use App\Services\Billing\PlanLimiter;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

/**
 * Management of staff accounts attached to the workspace.
 */
class StaffController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected PlanLimiter $limiter,
    ) {}

    /**
     * List the workspace accounts (owner and staff).
     */
    public function index(): View
    {
        return view('tenant.staff.index', [
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Add a staff account, enforcing the plan quota.
     */
    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $tenant = $this->tenantManager->tenant();

        if ($tenant !== null && $this->limiter->isLimitReached($tenant, PlanLimiter::KEY_STAFF)) {
            return redirect()->route('tenant.staff.index')
                ->with('error', __('tenant.limits.staff_reached'));
        }

        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_STAFF,
            'status' => 'active',
        ]);

        return redirect()->route('tenant.staff.index')
            ->with('success', __('tenant.staff.created'));
    }

    /**
     * Remove a staff account.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->appointments()->exists()) {
            return back()->with('error', __('tenant.staff.has_bookings'));
        }

        $user->delete();

        return redirect()->route('tenant.staff.index')
            ->with('success', __('tenant.staff.deleted'));
    }
}
