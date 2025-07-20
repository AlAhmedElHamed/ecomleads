<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScoringRulesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateTeamSettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'basic_info' => ['required', 'array'],
            'basic_info.*' => ['required', 'integer', 'min:0', 'max:50'],
            
            'behavioral' => ['required', 'array'],
            'behavioral.visit_frequency' => ['required', 'array'],
            'behavioral.visit_frequency.*' => ['required', 'integer', 'min:0', 'max:30'],
            'behavioral.form_submissions' => ['required', 'array'],
            'behavioral.form_submissions.*' => ['required', 'integer', 'min:0', 'max:30'],
            'behavioral.email_engagement' => ['required', 'array'],
            'behavioral.email_engagement.*' => ['required', 'integer', 'min:0', 'max:30'],
            
            'demographic' => ['required', 'array'],
            'demographic.industry' => ['required', 'array'],
            'demographic.industry.*' => ['required', 'integer', 'min:0', 'max:30'],
            'demographic.company_size' => ['required', 'array'],
            'demographic.company_size.*' => ['required', 'integer', 'min:0', 'max:30'],
            
            'custom_fields' => ['required', 'array'],
            'custom_fields.*' => ['array'],
            'custom_fields.*.*' => ['integer', 'min:0', 'max:30']
        ];
    }

    public function messages(): array
    {
        return [
            'basic_info.*.min' => 'Basic info scores must be at least 0.',
            'basic_info.*.max' => 'Basic info scores cannot exceed 50.',
            'behavioral.*.*.min' => 'Behavioral scores must be at least 0.',
            'behavioral.*.*.max' => 'Behavioral scores cannot exceed 30.',
            'demographic.*.*.min' => 'Demographic scores must be at least 0.',
            'demographic.*.*.max' => 'Demographic scores cannot exceed 30.',
            'custom_fields.*.*.min' => 'Custom field scores must be at least 0.',
            'custom_fields.*.*.max' => 'Custom field scores cannot exceed 30.'
        ];
    }

    protected function prepareForValidation(): void
    {
        // Convert string keys to integers for arrays that use numeric thresholds
        if ($this->has('behavioral')) {
            $behavioral = $this->input('behavioral');
            
            foreach (['visit_frequency', 'form_submissions', 'email_engagement'] as $key) {
                if (isset($behavioral[$key])) {
                    $behavioral[$key] = collect($behavioral[$key])
                        ->mapWithKeys(function ($value, $key) {
                            return [(int) $key => $value];
                        })
                        ->toArray();
                }
            }
            
            $this->merge(['behavioral' => $behavioral]);
        }
    }
}
