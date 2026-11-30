<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGatewaySettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Route is protected by the super_admin middleware.
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'stripe_enabled' => ['nullable', 'boolean'],
            'stripe_publishable_key' => ['nullable', 'string', 'max:255'],
            'stripe_secret_key' => ['nullable', 'string', 'max:255'],
            'paypal_enabled' => ['nullable', 'boolean'],
            'paypal_client_id' => ['nullable', 'string', 'max:255'],
            'paypal_secret' => ['nullable', 'string', 'max:255'],
            'manual_enabled' => ['nullable', 'boolean'],
            'manual_bank_name' => ['nullable', 'string', 'max:255'],
            'manual_account_number' => ['nullable', 'string', 'max:255'],
            'manual_account_name' => ['nullable', 'string', 'max:255'],
            'manual_instructions' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
