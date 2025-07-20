<?php

declare(strict_types=1);

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkspaceSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateSettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'workspace' => ['nullable', 'array'],
            'workspace.timezone' => ['string', 'timezone'],
            'workspace.date_format' => ['string'],
            'workspace.time_format' => ['string'],
            'workspace.currency' => ['string', 'size:3'],
            'workspace.language' => ['string', 'size:2'],
            'workspace.first_day_of_week' => ['integer', 'between:0,6'],
            'workspace.working_hours' => ['array'],
            'workspace.working_hours.start' => ['string', 'date_format:H:i'],
            'workspace.working_hours.end' => ['string', 'date_format:H:i', 'after:workspace.working_hours.start'],
            'workspace.working_days' => ['array'],
            'workspace.working_days.*' => ['integer', 'between:0,6'],

            'notifications' => ['nullable', 'array'],
            'notifications.email' => ['array'],
            'notifications.email.*' => ['boolean'],
            'notifications.in_app' => ['array'],
            'notifications.in_app.*' => ['boolean'],
            'notifications.slack' => ['array'],
            'notifications.slack.enabled' => ['boolean'],
            'notifications.slack.channel' => ['nullable', 'string'],
            'notifications.slack.notifications' => ['array'],
            'notifications.slack.notifications.*' => ['string'],

            'permissions' => ['nullable', 'array'],
            'permissions.roles' => ['array'],
            'permissions.roles.*' => ['array'],
            'permissions.roles.*.name' => ['required', 'string'],
            'permissions.roles.*.permissions' => ['required', 'array'],
            'permissions.roles.*.permissions.*' => ['string'],
            'permissions.custom_roles' => ['array'],

            'integrations' => ['nullable', 'array'],
            'integrations.*.enabled' => ['boolean'],
            'integrations.*.webhook_url' => ['nullable', 'url'],
            'integrations.*.settings' => ['array'],

            'branding' => ['nullable', 'array'],
            'branding.logo' => ['nullable', 'string'],
            'branding.favicon' => ['nullable', 'string'],
            'branding.primary_color' => ['string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'branding.secondary_color' => ['string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'branding.accent_color' => ['string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'branding.company_name' => ['nullable', 'string', 'max:255'],
            'branding.email_signature' => ['nullable', 'string']
        ];
    }

    public function messages(): array
    {
        return [
            'workspace.timezone.timezone' => 'Invalid timezone specified.',
            'workspace.currency.size' => 'Currency code must be exactly 3 characters.',
            'workspace.language.size' => 'Language code must be exactly 2 characters.',
            'workspace.first_day_of_week.between' => 'First day of week must be between 0 (Sunday) and 6 (Saturday).',
            'workspace.working_hours.start.date_format' => 'Working hours start time must be in HH:mm format.',
            'workspace.working_hours.end.date_format' => 'Working hours end time must be in HH:mm format.',
            'workspace.working_hours.end.after' => 'Working hours end time must be after start time.',
            'workspace.working_days.*.between' => 'Working days must be between 0 (Sunday) and 6 (Saturday).',
            'notifications.slack.webhook_url.url' => 'Invalid Slack webhook URL.',
            'permissions.roles.*.name.required' => 'Role name is required.',
            'permissions.roles.*.permissions.required' => 'Role permissions are required.',
            'branding.primary_color.regex' => 'Invalid primary color hex code.',
            'branding.secondary_color.regex' => 'Invalid secondary color hex code.',
            'branding.accent_color.regex' => 'Invalid accent color hex code.',
            'branding.company_name.max' => 'Company name cannot exceed 255 characters.'
        ];
    }
}
