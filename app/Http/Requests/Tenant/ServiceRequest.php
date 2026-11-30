<?php

namespace App\Http\Requests\Tenant;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation for creating and updating services.
 */
class ServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isWorkspaceOwner() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $tenantId = $this->user()->tenant_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                Rule::exists('service_categories', 'id')
                    ->where(fn ($query) => $query->where('tenant_id', $tenantId)),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration_mins' => ['required', 'integer', 'min:5', 'max:720'],
            'buffer_before_mins' => ['nullable', 'integer', 'min:0', 'max:240'],
            'buffer_after_mins' => ['nullable', 'integer', 'min:0', 'max:240'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'staff' => ['nullable', 'array'],
            'staff.*' => [
                Rule::exists('users', 'id')
                    ->where(fn ($query) => $query->where('tenant_id', $tenantId)),
            ],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Build the payload consumed by the model.
     *
     * @return array<string, mixed>
     */
    public function toServiceData(): array
    {
        $validated = $this->validated();

        return [
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'duration_mins' => (int) $validated['duration_mins'],
            'buffer_before_mins' => (int) ($validated['buffer_before_mins'] ?? 0),
            'buffer_after_mins' => (int) ($validated['buffer_after_mins'] ?? 0),
            'price' => $validated['price'],
            'deposit_amount' => $validated['deposit_amount'] ?? 0,
            'is_active' => $this->boolean('is_active'),
        ];
    }

    /**
     * The staff member ids allowed to deliver the service.
     *
     * @return list<int>
     */
    public function staffIds(): array
    {
        return array_map('intval', (array) ($this->validated()['staff'] ?? []));
    }
}
