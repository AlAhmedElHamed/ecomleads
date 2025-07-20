<?php

declare(strict_types=1);

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');
        return $this->user()->can('schedule', $report);
    }

    public function rules(): array
    {
        return [
            'frequency' => ['required', 'string', 'in:daily,weekly,monthly'],
            'interval' => ['required', 'integer', 'min:1', 'max:31'],
            'time' => ['required', 'date_format:H:i'],
            'day_of_week' => ['required_if:frequency,weekly', 'integer', 'min:0', 'max:6'],
            'day_of_month' => ['required_if:frequency,monthly', 'integer', 'min:1', 'max:31'],
            'timezone' => ['nullable', 'string'],
            
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*' => ['email'],
            
            'notification_settings' => ['nullable', 'array'],
            'notification_settings.subject_template' => ['nullable', 'string', 'max:255'],
            'notification_settings.message_template' => ['nullable', 'string', 'max:1000'],
            'notification_settings.include_summary' => ['nullable', 'boolean'],
            
            'export_settings' => ['nullable', 'array'],
            'export_settings.format' => ['nullable', 'string', 'in:csv,xlsx,pdf,json'],
            'export_settings.include_headers' => ['nullable', 'boolean'],
            'export_settings.chunk_size' => ['nullable', 'integer', 'min:100', 'max:5000'],
            
            'retry_settings' => ['nullable', 'array'],
            'retry_settings.attempts' => ['nullable', 'integer', 'min:1', 'max:5'],
            'retry_settings.delay' => ['nullable', 'integer', 'min:5', 'max:60'],
            
            'active' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:start_date']
        ];
    }

    public function messages(): array
    {
        return [
            'frequency.required' => 'Schedule frequency is required.',
            'frequency.in' => 'Invalid schedule frequency specified.',
            'interval.required' => 'Schedule interval is required.',
            'interval.max' => 'Schedule interval cannot exceed 31.',
            'time.required' => 'Schedule time is required.',
            'time.date_format' => 'Invalid time format. Use HH:mm format.',
            'day_of_week.required_if' => 'Day of week is required for weekly schedules.',
            'day_of_week.max' => 'Day of week must be between 0 (Sunday) and 6 (Saturday).',
            'day_of_month.required_if' => 'Day of month is required for monthly schedules.',
            'day_of_month.max' => 'Day of month must be between 1 and 31.',
            'recipients.required' => 'At least one recipient is required.',
            'recipients.*.email' => 'Invalid email address in recipients list.',
            'notification_settings.subject_template.max' => 'Subject template cannot exceed 255 characters.',
            'notification_settings.message_template.max' => 'Message template cannot exceed 1000 characters.',
            'export_settings.format.in' => 'Invalid export format specified.',
            'export_settings.chunk_size.min' => 'Chunk size must be at least 100.',
            'export_settings.chunk_size.max' => 'Chunk size cannot exceed 5000.',
            'retry_settings.attempts.max' => 'Maximum retry attempts cannot exceed 5.',
            'retry_settings.delay.min' => 'Retry delay must be at least 5 minutes.',
            'retry_settings.delay.max' => 'Retry delay cannot exceed 60 minutes.',
            'start_date.after_or_equal' => 'Start date must be today or a future date.',
            'end_date.after' => 'End date must be after the start date.'
        ];
    }
}
