<?php

declare(strict_types=1);

namespace App\Http\Requests\Report;

class UpdateReportRequest extends StoreReportRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');
        return $this->user()->can('update', $report);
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

        // Add version-specific rules
        $rules['preserve_settings'] = ['boolean'];
        $rules['update_schedule'] = ['boolean'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'preserve_settings.boolean' => 'Preserve settings flag must be a boolean value.',
            'update_schedule.boolean' => 'Update schedule flag must be a boolean value.'
        ]);
    }
}
