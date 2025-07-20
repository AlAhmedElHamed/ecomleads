<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class LogActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('logActivity', $this->route('lead'));
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string'],
            'data' => ['required', 'array'],
            'data.url' => ['nullable', 'url'],
            'data.duration' => ['nullable', 'integer', 'min:0'],
            'data.metadata' => ['nullable', 'array'],
            'source' => ['required', 'string', 'in:web,email,api,system']
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Activity type is required.',
            'data.required' => 'Activity data is required.',
            'data.url.url' => 'Invalid URL format.',
            'data.duration.min' => 'Duration cannot be negative.',
            'source.in' => 'Invalid activity source specified.'
        ];
    }
}
