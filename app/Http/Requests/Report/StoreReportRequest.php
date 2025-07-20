<?php

declare(strict_types=1);

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', 'App\Models\Report');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'string', 'in:leads,campaigns,social_posts,email_templates,brand_assets'],
            'filters' => ['nullable', 'array'],
            'filters.*.field' => ['required', 'string'],
            'filters.*.operator' => ['required', 'string', 'in:=,!=,>,<,>=,<=,like,not_like,in,not_in,between,not_between'],
            'filters.*.value' => ['required'],
            'columns' => ['required', 'array', 'min:1'],
            'columns.*' => ['required', 'string'],
            'sort_by' => ['nullable', 'array'],
            'sort_by.*.field' => ['required', 'string'],
            'sort_by.*.direction' => ['required', 'in:asc,desc'],
            'group_by' => ['nullable', 'array'],
            'group_by.*' => ['string'],
            'template_id' => ['nullable', 'exists:report_templates,id'],
            'settings' => ['nullable', 'array'],
            'settings.export_format' => ['nullable', 'string', 'in:csv,xlsx,pdf,json'],
            'settings.include_headers' => ['nullable', 'boolean'],
            'settings.date_format' => ['nullable', 'string'],
            'settings.timezone' => ['nullable', 'string'],
            'settings.chunk_size' => ['nullable', 'integer', 'min:100', 'max:5000'],
            'settings.max_rows' => ['nullable', 'integer', 'min:1000', 'max:1000000'],
            'schedule' => ['nullable', 'array'],
            'schedule.frequency' => ['required_with:schedule', 'string', 'in:daily,weekly,monthly'],
            'schedule.interval' => ['required_with:schedule', 'integer', 'min:1', 'max:31'],
            'schedule.time' => ['required_with:schedule', 'date_format:H:i'],
            'schedule.day_of_week' => ['required_if:schedule.frequency,weekly', 'integer', 'min:0', 'max:6'],
            'schedule.day_of_month' => ['required_if:schedule.frequency,monthly', 'integer', 'min:1', 'max:31'],
            'schedule.timezone' => ['nullable', 'string'],
            'schedule.recipients' => ['nullable', 'array'],
            'schedule.recipients.*' => ['email'],
            'schedule.active' => ['nullable', 'boolean']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Report name is required.',
            'type.in' => 'Invalid report type specified.',
            'columns.required' => 'At least one column must be selected.',
            'filters.*.operator.in' => 'Invalid filter operator specified.',
            'sort_by.*.direction.in' => 'Sort direction must be either ascending or descending.',
            'settings.export_format.in' => 'Invalid export format specified.',
            'settings.chunk_size.min' => 'Chunk size must be at least 100.',
            'settings.chunk_size.max' => 'Chunk size cannot exceed 5000.',
            'settings.max_rows.min' => 'Maximum rows must be at least 1,000.',
            'settings.max_rows.max' => 'Maximum rows cannot exceed 1,000,000.',
            'schedule.frequency.in' => 'Invalid schedule frequency specified.',
            'schedule.interval.max' => 'Schedule interval cannot exceed 31.',
            'schedule.day_of_week.max' => 'Day of week must be between 0 (Sunday) and 6 (Saturday).',
            'schedule.day_of_month.max' => 'Day of month must be between 1 and 31.',
            'schedule.recipients.*.email' => 'Invalid email address in recipients list.'
        ];
    }
}
