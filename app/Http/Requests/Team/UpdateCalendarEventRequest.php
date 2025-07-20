<?php

declare(strict_types=1);

namespace App\Http\Requests\Team;

class UpdateCalendarEventRequest extends StoreCalendarEventRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');
        return $this->user()->can('update', $event);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        
        // Make all fields optional for updates
        foreach ($rules as $field => $validations) {
            if (!str_contains($field, '.*')) {
                $rules[$field] = array_filter($validations, fn($rule) => $rule !== 'required');
            }
        }

        // Add update-specific rules
        $rules['notify_participants'] = ['boolean'];
        $rules['reschedule_recurring'] = ['boolean'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'notify_participants.boolean' => 'Notify participants flag must be a boolean value.',
            'reschedule_recurring.boolean' => 'Reschedule recurring flag must be a boolean value.'
        ]);
    }
}
