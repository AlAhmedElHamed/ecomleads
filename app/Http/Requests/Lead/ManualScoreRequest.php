<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class ManualScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manualScore', $this->route('lead'));
    }

    public function rules(): array
    {
        return [
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000']
        ];
    }

    public function messages(): array
    {
        return [
            'score.min' => 'Score cannot be less than 0.',
            'score.max' => 'Score cannot be greater than 100.',
            'notes.max' => 'Notes cannot be longer than 1000 characters.'
        ];
    }
}
