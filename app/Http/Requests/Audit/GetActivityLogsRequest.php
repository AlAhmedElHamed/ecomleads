<?php

declare(strict_types=1);

namespace App\Http\Requests\Audit;

use Illuminate\Foundation\Http\FormRequest;

class GetActivityLogsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('viewAuditLogs', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'causer_id' => ['nullable', 'exists:users,id'],
            'subject_type' => ['nullable', 'string'],
            'event' => ['nullable', 'string'],
            'log_name' => ['nullable', 'string']
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'causer_id.exists' => 'Selected user does not exist.'
        ];
    }
}
