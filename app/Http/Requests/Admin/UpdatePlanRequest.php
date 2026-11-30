<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdatePlanRequest extends StorePlanRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $rules = $this->planRules();
        $plan = $this->route('plan');

        $rules['slug'] = [
            'required',
            'string',
            'max:255',
            'alpha_dash',
            // Route model binding has not run yet during validation, the
            // parameter is the raw plan id here.
            Rule::unique('plans', 'slug')->ignore($this->route('plan')),
        ];

        return $rules;
    }
}
