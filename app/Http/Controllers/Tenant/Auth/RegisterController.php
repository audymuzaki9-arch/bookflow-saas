<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\RegisterRequest;
use App\Services\Tenancy\TenantProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Public sign-up creating a tenant workspace and its owner account.
 */
class RegisterController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected TenantProvisioner $provisioner) {}

    /**
     * Show the workspace registration form.
     */
    public function create(): View
    {
        return view('tenant.auth.register');
    }

    /**
     * Provision the workspace and sign the owner in.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $tenant = $this->provisioner->provision(
            $validated['business_name'],
            $validated['name'],
            $validated['email'],
            $validated['password'],
        );

        Auth::loginUsingId($tenant->owner_id);

        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard')
            ->with('success', __('tenant.auth.registered'));
    }
}
