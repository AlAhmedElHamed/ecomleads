<?php

declare(strict_types=1);

namespace App\Http\Requests\Brand;

class UpdateBrandAssetRequest extends StoreBrandAssetRequest
{
    public function authorize(): bool
    {
        $asset = $this->route('asset');
        return $this->user()->can('update', $asset);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        
        // Make file optional for updates
        $rules['file'] = array_merge(['nullable'], array_slice($rules['file'], 1));
        
        // Add version-specific rules
        $rules['version_notes'] = ['nullable', 'string', 'max:1000'];
        $rules['keep_previous_version'] = ['boolean'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'version_notes.max' => 'Version notes cannot exceed 1000 characters.'
        ]);
    }
}
