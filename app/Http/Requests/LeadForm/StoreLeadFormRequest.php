<?php

declare(strict_types=1);

namespace App\Http\Requests\LeadForm;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', 'App\Models\LeadForm');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'fields' => ['required', 'array', 'min:1'],
            'fields.*.type' => ['required', 'string'],
            'fields.*.name' => ['required', 'string', 'max:255'],
            'fields.*.label' => ['nullable', 'string', 'max:255'],
            'settings' => ['nullable', 'array'],
            'settings.redirect_url' => ['nullable', 'url', 'max:255'],
            'settings.success_message' => ['nullable', 'string', 'max:1000'],
            'settings.email_notification' => ['boolean'],
            'settings.auto_responder' => ['boolean'],
            'settings.captcha_enabled' => ['boolean'],
            'settings.submit_button_text' => ['nullable', 'string', 'max:50'],
            'settings.form_class' => ['nullable', 'string', 'max:255'],
            'settings.layout' => ['nullable', 'string', 'in:vertical,horizontal'],
        ];
    }

    public function messages(): array
    {
        return [
            'fields.required' => 'At least one form field is required.',
            'fields.*.type.required' => 'Field type is required for all fields.',
            'fields.*.name.required' => 'Field name is required for all fields.',
            'settings.redirect_url.url' => 'The redirect URL must be a valid URL.',
        ];
    }
}
