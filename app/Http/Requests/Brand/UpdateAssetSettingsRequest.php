<?php

declare(strict_types=1);

namespace App\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateTeamSettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'max_file_size' => ['required', 'integer', 'min:1048576', 'max:104857600'], // 1MB to 100MB
            'allowed_types' => ['required', 'array', 'min:1'],
            'allowed_types.*' => ['required', 'string', 'regex:/^[a-z]+\/[a-z0-9\-\+\.]+$/'],
            'storage_quota' => ['required', 'integer', 'min:104857600', 'max:10737418240'], // 100MB to 10GB
            'thumbnail_sizes' => ['required', 'array'],
            'thumbnail_sizes.*.width' => ['required', 'integer', 'min:50', 'max:1200'],
            'thumbnail_sizes.*.height' => ['required', 'integer', 'min:50', 'max:1200'],
            'version_retention' => ['required', 'integer', 'min:1', 'max:365'],
            'default_access_level' => ['required', 'string', 'in:public,team,private'],
            'auto_generate_thumbnails' => ['required', 'boolean'],
            'compress_images' => ['required', 'boolean'],
            'max_image_dimensions' => ['nullable', 'array'],
            'max_image_dimensions.width' => ['required_with:max_image_dimensions', 'integer', 'min:100', 'max:8192'],
            'max_image_dimensions.height' => ['required_with:max_image_dimensions', 'integer', 'min:100', 'max:8192'],
            'metadata_fields' => ['nullable', 'array'],
            'metadata_fields.*' => ['string', 'max:50'],
            'tag_categories' => ['nullable', 'array'],
            'tag_categories.*' => ['string', 'max:50']
        ];
    }

    public function messages(): array
    {
        return [
            'max_file_size.min' => 'Maximum file size must be at least 1MB.',
            'max_file_size.max' => 'Maximum file size cannot exceed 100MB.',
            'allowed_types.min' => 'At least one file type must be allowed.',
            'allowed_types.*.regex' => 'Invalid MIME type format.',
            'storage_quota.min' => 'Storage quota must be at least 100MB.',
            'storage_quota.max' => 'Storage quota cannot exceed 10GB.',
            'thumbnail_sizes.*.width.min' => 'Thumbnail width must be at least 50 pixels.',
            'thumbnail_sizes.*.width.max' => 'Thumbnail width cannot exceed 1200 pixels.',
            'thumbnail_sizes.*.height.min' => 'Thumbnail height must be at least 50 pixels.',
            'thumbnail_sizes.*.height.max' => 'Thumbnail height cannot exceed 1200 pixels.',
            'version_retention.min' => 'Version retention period must be at least 1 day.',
            'version_retention.max' => 'Version retention period cannot exceed 365 days.',
            'default_access_level.in' => 'Invalid default access level.',
            'max_image_dimensions.width.max' => 'Maximum image width cannot exceed 8192 pixels.',
            'max_image_dimensions.height.max' => 'Maximum image height cannot exceed 8192 pixels.',
            'metadata_fields.*.max' => 'Metadata field names cannot exceed 50 characters.',
            'tag_categories.*.max' => 'Tag category names cannot exceed 50 characters.'
        ];
    }

    protected function prepareForValidation(): void
    {
        // Convert file sizes from frontend format if needed
        if ($this->has('max_file_size') && is_string($this->input('max_file_size'))) {
            $this->merge([
                'max_file_size' => $this->convertToBytes($this->input('max_file_size'))
            ]);
        }

        if ($this->has('storage_quota') && is_string($this->input('storage_quota'))) {
            $this->merge([
                'storage_quota' => $this->convertToBytes($this->input('storage_quota'))
            ]);
        }
    }

    private function convertToBytes(string $value): int
    {
        $units = ['B' => 1, 'KB' => 1024, 'MB' => 1048576, 'GB' => 1073741824];
        preg_match('/^(\d+(?:\.\d+)?)\s*(B|KB|MB|GB)$/i', trim($value), $matches);

        if (count($matches) < 3) {
            return (int) $value;
        }

        return (int) ($matches[1] * $units[strtoupper($matches[2])]);
    }
}
