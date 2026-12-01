<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

/**
 * Password reset request screen for workspace accounts.
 */
class PasswordResetLinkController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function create(): View
    {
        return view('tenant.auth.forgot-password');
    }

    /**
     * Send a reset link addressed to the workspace panel.
     */
    public function store(Request $request): RedirectResponse
    {
        ResetPasswordNotification::createUrlUsing(
            fn ($notifiable, string $token): string => url('/reset-password/'.$token.'?email='.urlencode((string) $notifiable->getEmailForPasswordReset())),
        );

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
