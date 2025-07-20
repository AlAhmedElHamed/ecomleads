<?php

declare(strict_types=1);

namespace App\Http\Requests\Budget;

class UpdateBudgetRequest extends StoreBudgetRequest
{
    public function authorize(): bool
    {
        $budget = $this->route('budget');
        return $this->user()->can('update', $budget);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        
        // Make all fields optional for updates
        foreach ($rules as $field => $validations) {
            if (!str_contains($field, '.*')) {
                $rules[$field] = array_filter($validations, fn($rule) => $rule !== 'required');
            }
        }

        // Add update-specific rules
        $rules['preserve_allocations'] = ['boolean'];
        $rules['recalculate_remaining'] = ['boolean'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'preserve_allocations.boolean' => 'Preserve allocations flag must be a boolean value.',
            'recalculate_remaining.boolean' => 'Recalculate remaining flag must be a boolean value.'
        ]);
    }
}
