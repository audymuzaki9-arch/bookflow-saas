<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlanRequest extends FormRequest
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
        return $this->planRules();
    }

    /**
     * Build the plan payload consumed by the model.
     *
     * @return array<string, mixed>
     */
    public function toPlanData(): array
    {
        $validated = $this->validated();

        return [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'price_monthly' => $validated['price_monthly'],
            'price_yearly' => $validated['price_yearly'],
            'max_staff' => (int) $validated['max_staff'],
            'max_services' => (int) $validated['max_services'],
            'max_bookings_month' => (int) $validated['max_bookings_month'],
            'features' => $this->featuresArray(),
            'is_active' => $this->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    /**
     * Parse the comma separated feature list into an array.
     *
     * @return list<string>
     */
    protected function featuresArray(): array
    {
        return collect(explode(',', (string) $this->input('features_list')))
            ->map(fn (string $feature): string => trim($feature))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Shared rules between store and update.
     *
     * @return array<string, list<string>>
     */
    protected function planRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('plans', 'slug')],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_monthly' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'price_yearly' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'max_staff' => ['required', 'integer', 'min:1', 'max:100000'],
            'max_services' => ['required', 'integer', 'min:1', 'max:100000'],
            'max_bookings_month' => ['required', 'integer', 'min:1', 'max:1000000'],
            'features_list' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ];
    }
}
