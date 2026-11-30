<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateGatewaySettingsRequest;
use App\Services\Settings\SettingsRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Configure the platform payment gateways used for subscription billing.
 */
class GatewaySettingController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected SettingsRepository $settings) {}

    /**
     * Show the gateway configuration form.
     */
    public function edit(): View
    {
        return view('admin.gateways.edit');
    }

    /**
     * Persist the gateway configuration.
     */
    public function update(UpdateGatewaySettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->settings->setMany([
            'stripe_enabled' => (string) ($validated['stripe_enabled'] ?? '0'),
            'stripe_publishable_key' => $validated['stripe_publishable_key'] ?? '',
            'stripe_secret_key' => $validated['stripe_secret_key'] ?? '',
            'paypal_enabled' => (string) ($validated['paypal_enabled'] ?? '0'),
            'paypal_client_id' => $validated['paypal_client_id'] ?? '',
            'paypal_secret' => $validated['paypal_secret'] ?? '',
            'manual_enabled' => (string) ($validated['manual_enabled'] ?? '0'),
            'manual_bank_name' => $validated['manual_bank_name'] ?? '',
            'manual_account_number' => $validated['manual_account_number'] ?? '',
            'manual_account_name' => $validated['manual_account_name'] ?? '',
            'manual_instructions' => $validated['manual_instructions'] ?? '',
        ]);

        return back()->with('success', __('admin.gateways.updated'));
    }
}
