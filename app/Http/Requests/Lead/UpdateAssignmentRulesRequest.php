<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentRulesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateTeamSettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'distribution_method' => ['required', 'string', 'in:round-robin,load-balancing,manual'],
            'auto_assign' => ['required', 'boolean'],
            'working_hours' => ['required', 'array'],
            'working_hours.enabled' => ['required', 'boolean'],
            'working_hours.start' => ['required_if:working_hours.enabled,true', 'date_format:H:i'],
            'working_hours.end' => ['required_if:working_hours.enabled,true', 'date_format:H:i'],
            'working_hours.timezone' => ['required_if:working_hours.enabled,true', 'string', 'timezone'],
            'working_hours.workdays' => ['required_if:working_hours.enabled,true', 'array', 'min:1'],
            'working_hours.workdays.*' => ['required', 'string', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'max_leads_per_day' => ['required', 'integer', 'min:1', 'max:1000']
        ];
    }

    public function messages(): array
    {
        return [
            'distribution_method.in' => 'The distribution method must be one of: round-robin, load-balancing, or manual.',
            'working_hours.start.date_format' => 'The start time must be in 24-hour format (HH:mm).',
            'working_hours.end.date_format' => 'The end time must be in 24-hour format (HH:mm).',
            'working_hours.timezone.timezone' => 'Please provide a valid timezone.',
            'working_hours.workdays.min' => 'At least one working day must be selected.',
            'working_hours.workdays.*.in' => 'Invalid working day selected.',
            'max_leads_per_day.min' => 'Maximum leads per day must be at least 1.',
            'max_leads_per_day.max' => 'Maximum leads per day cannot exceed 1000.'
        ];
    }
}
