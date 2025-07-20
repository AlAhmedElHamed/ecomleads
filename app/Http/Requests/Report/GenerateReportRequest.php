<?php

declare(strict_types=1);

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class GenerateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');
        return $this->user()->can('generate', $report);
    }

    public function rules(): array
    {
        return [
            'date_range' => ['nullable', 'array'],
            'date_range.start' => ['required_with:date_range', 'date'],
            'date_range.end' => ['required_with:date_range', 'date', 'after_or_equal:date_range.start'],
            
            'custom_filters' => ['nullable', 'array'],
            'custom_filters.*.field' => ['required', 'string'],
            'custom_filters.*.operator' => ['required', 'string', 'in:=,!=,>,<,>=,<=,like,not_like,in,not_in,between,not_between'],
            'custom_filters.*.value' => ['required'],
            
            'export_format' => ['nullable', 'string', 'in:csv,xlsx,pdf,json'],
            'include_headers' => ['nullable', 'boolean'],
            'chunk_size' => ['nullable', 'integer', 'min:100', 'max:5000'],
            
            'recipients' => ['nullable', 'array'],
            'recipients.*' => ['email'],
            
            'notification_channel' => ['nullable', 'string', 'in:email,slack,teams'],
            'notification_settings' => ['nullable', 'array'],
            'notification_settings.subject' => ['required_with:notification_channel', 'string', 'max:255'],
            'notification_settings.message' => ['nullable', 'string', 'max:1000'],
            
            'priority' => ['nullable', 'string', 'in:low,normal,high'],
            'timeout' => ['nullable', 'integer', 'min:30', 'max:3600']
        ];
    }

    public function messages(): array
    {
        return [
            'date_range.start.date' => 'Invalid start date format.',
            'date_range.end.date' => 'Invalid end date format.',
            'date_range.end.after_or_equal' => 'End date must be after or equal to start date.',
            'custom_filters.*.operator.in' => 'Invalid filter operator specified.',
            'export_format.in' => 'Invalid export format specified.',
            'chunk_size.min' => 'Chunk size must be at least 100.',
            'chunk_size.max' => 'Chunk size cannot exceed 5000.',
            'recipients.*.email' => 'Invalid email address in recipients list.',
            'notification_channel.in' => 'Invalid notification channel specified.',
            'notification_settings.subject.required_with' => 'Notification subject is required when specifying a notification channel.',
            'priority.in' => 'Invalid priority level specified.',
            'timeout.min' => 'Timeout must be at least 30 seconds.',
            'timeout.max' => 'Timeout cannot exceed 3600 seconds (1 hour).'
        ];
    }
}
