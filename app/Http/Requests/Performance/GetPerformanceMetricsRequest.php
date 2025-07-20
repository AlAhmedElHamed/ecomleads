<?php

declare(strict_types=1);

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class GetPerformanceMetricsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('viewPerformanceMetrics', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'string', 'in:active,paused,completed,archived'],
            'channel' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'role' => ['nullable', 'string'],
            'member_id' => ['nullable', 'exists:users,id'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'group_by' => ['nullable', 'string', 'in:day,week,month'],
            'metrics' => ['nullable', 'array'],
            'metrics.*' => ['string', 'in:roi,leads,conversions,response_time,activity']
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'status.in' => 'Invalid status specified.',
            'member_id.exists' => 'Selected team member does not exist.',
            'campaign_id.exists' => 'Selected campaign does not exist.',
            'group_by.in' => 'Invalid grouping period specified.',
            'metrics.*.in' => 'Invalid metric type specified.'
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('metrics') && is_string($this->metrics)) {
            $this->merge([
                'metrics' => explode(',', $this->metrics)
            ]);
        }
    }
}
