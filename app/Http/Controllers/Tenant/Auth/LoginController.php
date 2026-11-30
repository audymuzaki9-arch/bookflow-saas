<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles authentication for the tenant workspace (owners and staff).
 */
class LoginController extends Controller
{
    /**
     * Show the workspace sign-in form.
     */
    public function create(): View
    {
        return view('tenant.auth.login');
    }

    /**
     * Attempt to sign the business user in.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        // Platform super admins authenticate through the admin panel.
        if ($user === null || $user->isSuperAdmin()) {
            auth()->logout();

            return back()->withErrors([
                'email' => __('tenant.auth.is_super_admin'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tenant.dashboard'));
    }

    /**
     * Sign the user out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        auth()->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login');
    }
}
