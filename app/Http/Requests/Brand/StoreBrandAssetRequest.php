<?php

declare(strict_types=1);

namespace App\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', 'App\Models\BrandAsset');
    }

    public function rules(): array
    {
        $maxSize = $this->user()->currentTeam->settings['brand_assets']['max_file_size'] ?? (10 * 1024 * 1024); // 10MB default
        $allowedTypes = $this->user()->currentTeam->settings['brand_assets']['allowed_types'] ?? [
            'image/jpeg',
            'image/png',
            'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        return [
            'file' => [
                'required',
                'file',
                'max:' . $maxSize,
                'mimes:' . $this->getMimeExtensions($allowedTypes)
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required', 'exists:tags,id'],
            'settings' => ['nullable', 'array'],
            'settings.access_level' => ['nullable', 'string', 'in:public,team,private'],
            'settings.expiry_date' => ['nullable', 'date', 'after:today'],
            'settings.usage_restrictions' => ['nullable', 'array'],
            'settings.usage_restrictions.*' => ['string']
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'The file size cannot exceed :max kilobytes.',
            'file.mimes' => 'The file must be one of the following types: :values.',
            'tags.*.exists' => 'One or more selected tags do not exist.',
            'settings.access_level.in' => 'Invalid access level specified.',
            'settings.expiry_date.after' => 'The expiry date must be a future date.'
        ];
    }

    private function getMimeExtensions(array $mimeTypes): string
    {
        $extensions = [];
        $mimeMap = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif'],
            'application/pdf' => ['pdf'],
            'application/msword' => ['doc'],
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx']
        ];

        foreach ($mimeTypes as $mimeType) {
            if (isset($mimeMap[$mimeType])) {
                $extensions = array_merge($extensions, $mimeMap[$mimeType]);
            }
        }

        return implode(',', array_unique($extensions));
    }
}
