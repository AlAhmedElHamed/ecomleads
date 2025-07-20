<?php

declare(strict_types=1);

namespace App\Http\Requests\Budget;

use Illuminate\Foundation\Http\FormRequest;

class StoreBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', 'App\Models\Budget');
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:budget_categories,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['nullable', 'string', 'in:active,paused,completed'],
            'settings' => ['nullable', 'array'],
            'settings.alerts' => ['nullable', 'array'],
            'settings.alerts.*.threshold' => ['required', 'numeric', 'between:1,100'],
            'settings.alerts.*.type' => ['required', 'string', 'in:percentage,amount'],
            'settings.alerts.*.notification_method' => ['required', 'string', 'in:email,slack,in_app'],
            'settings.auto_pause' => ['nullable', 'boolean'],
            'settings.auto_pause_threshold' => ['required_if:settings.auto_pause,true', 'numeric', 'between:1,100'],
            'metadata' => ['nullable', 'array'],
            'allocations' => ['nullable', 'array'],
            'allocations.*.category' => ['required', 'string'],
            'allocations.*.amount' => ['required', 'numeric', 'min:0'],
            'allocations.*.description' => ['nullable', 'string', 'max:500'],
            'allocations.*.metadata' => ['nullable', 'array']
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Budget category is required.',
            'category_id.exists' => 'Selected budget category does not exist.',
            'amount.required' => 'Budget amount is required.',
            'amount.numeric' => 'Budget amount must be a number.',
            'amount.min' => 'Budget amount must be greater than zero.',
            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date must be a valid date.',
            'end_date.required' => 'End date is required.',
            'end_date.date' => 'End date must be a valid date.',
            'end_date.after' => 'End date must be after start date.',
            'status.in' => 'Invalid budget status.',
            'settings.alerts.*.threshold.between' => 'Alert threshold must be between 1 and 100.',
            'settings.alerts.*.type.in' => 'Invalid alert type.',
            'settings.alerts.*.notification_method.in' => 'Invalid notification method.',
            'settings.auto_pause_threshold.required_if' => 'Auto-pause threshold is required when auto-pause is enabled.',
            'settings.auto_pause_threshold.between' => 'Auto-pause threshold must be between 1 and 100.',
            'allocations.*.category.required' => 'Allocation category is required.',
            'allocations.*.amount.required' => 'Allocation amount is required.',
            'allocations.*.amount.numeric' => 'Allocation amount must be a number.',
            'allocations.*.amount.min' => 'Allocation amount must be greater than zero.',
            'allocations.*.description.max' => 'Allocation description cannot exceed 500 characters.'
        ];
    }
}
