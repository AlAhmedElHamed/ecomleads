<?php

declare(strict_types=1);

namespace App\Http\Requests\Integration;

class UpdateIntegrationRequest extends StoreIntegrationRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('integration'));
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
        $rules['validate_credentials'] = ['boolean'];
        $rules['refresh_token'] = ['boolean'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'validate_credentials.boolean' => 'Validate credentials flag must be a boolean value.',
            'refresh_token.boolean' => 'Refresh token flag must be a boolean value.'
        ]);
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('validate_credentials')) {
            $this->merge([
                'validate_credentials' => filter_var($this->validate_credentials, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        if ($this->has('refresh_token')) {
            $this->merge([
                'refresh_token' => filter_var($this->refresh_token, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
