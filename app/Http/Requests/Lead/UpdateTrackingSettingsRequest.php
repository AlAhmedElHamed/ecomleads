<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrackingSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateTeamSettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'tracked_activities' => ['required', 'array', 'min:1'],
            'tracked_activities.*' => ['required', 'string', 'distinct'],
            
            'allowed_statuses' => ['required', 'array', 'min:1'],
            'allowed_statuses.*' => ['required', 'string', 'distinct'],
            
            'activity_triggers' => ['required', 'array'],
            'activity_triggers.*.activity_type' => ['required', 'string'],
            'activity_triggers.*.action' => ['required', 'string', 'in:update_status,notify_team,assign_score'],
            'activity_triggers.*.conditions' => ['nullable', 'array'],
            'activity_triggers.*.status' => ['required_if:activity_triggers.*.action,update_status', 'string'],
            'activity_triggers.*.score' => ['required_if:activity_triggers.*.action,assign_score', 'integer', 'min:0', 'max:100'],
            
            'retention_period' => ['required', 'integer', 'min:1', 'max:3650']
        ];
    }

    public function messages(): array
    {
        return [
            'tracked_activities.min' => 'At least one activity type must be tracked.',
            'tracked_activities.*.distinct' => 'Each activity type must be unique.',
            'allowed_statuses.min' => 'At least one status must be allowed.',
            'allowed_statuses.*.distinct' => 'Each status must be unique.',
            'activity_triggers.*.action.in' => 'Invalid trigger action specified.',
            'activity_triggers.*.status.required_if' => 'Status is required for status update triggers.',
            'activity_triggers.*.score.required_if' => 'Score is required for score assignment triggers.',
            'retention_period.max' => 'Retention period cannot exceed 10 years (3650 days).'
        ];
    }
}
