<?php

declare(strict_types=1);

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('createCalendarEvent', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'string', 'in:meeting,deadline,reminder,event,task'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'participants' => ['nullable', 'array'],
            'participants.*' => ['exists:users,id'],
            'metadata' => ['nullable', 'array'],
            'metadata.conference_link' => ['nullable', 'url'],
            'metadata.conference_type' => ['nullable', 'string', 'in:zoom,meet,teams'],
            'metadata.conference_id' => ['nullable', 'string'],
            'metadata.conference_password' => ['nullable', 'string'],
            'metadata.color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'metadata.priority' => ['nullable', 'string', 'in:low,medium,high'],
            'metadata.reminders' => ['nullable', 'array'],
            'metadata.reminders.*' => ['integer', 'min:5'],
            'status' => ['nullable', 'string', 'in:scheduled,cancelled,completed']
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Event title is required.',
            'title.max' => 'Event title cannot exceed 255 characters.',
            'description.max' => 'Event description cannot exceed 1000 characters.',
            'type.required' => 'Event type is required.',
            'type.in' => 'Invalid event type specified.',
            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Invalid start date format.',
            'end_date.required' => 'End date is required.',
            'end_date.date' => 'Invalid end date format.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'location.max' => 'Location cannot exceed 255 characters.',
            'participants.*.exists' => 'One or more participants do not exist.',
            'metadata.conference_link.url' => 'Invalid conference link URL.',
            'metadata.conference_type.in' => 'Invalid conference type specified.',
            'metadata.color.regex' => 'Invalid color hex code.',
            'metadata.priority.in' => 'Invalid priority level specified.',
            'metadata.reminders.*.min' => 'Reminder must be at least 5 minutes before the event.',
            'status.in' => 'Invalid event status specified.'
        ];
    }
}
