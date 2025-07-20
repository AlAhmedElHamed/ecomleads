<?php

declare(strict_types=1);

namespace App\Http\Requests\Billing;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', 'App\Models\Subscription');
    }

    public function rules(): array
    {
        return [
            'plan' => ['required', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'proration_behavior' => ['nullable', 'string', 'in:create_prorations,none,always_invoice'],
            'cancel_at_period_end' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', 'string'],
            'coupon' => ['nullable', 'string'],
            'trial_end' => ['nullable', 'date', 'after:now'],
            'metadata' => ['nullable', 'array'],
            'metadata.*' => ['string']
        ];
    }

    public function messages(): array
    {
        return [
            'plan.required' => 'Subscription plan is required.',
            'quantity.integer' => 'Quantity must be a whole number.',
            'quantity.min' => 'Quantity must be at least 1.',
            'proration_behavior.in' => 'Invalid proration behavior specified.',
            'cancel_at_period_end.boolean' => 'Cancel at period end must be a boolean value.',
            'trial_end.date' => 'Trial end must be a valid date.',
            'trial_end.after' => 'Trial end must be a future date.',
            'metadata.*.string' => 'Metadata values must be strings.'
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('trial_end') && is_numeric($this->trial_end)) {
            $this->merge([
                'trial_end' => date('Y-m-d H:i:s', (int) $this->trial_end)
            ]);
        }
    }
}
