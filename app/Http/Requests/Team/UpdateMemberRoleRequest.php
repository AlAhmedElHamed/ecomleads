<?php

declare(strict_types=1);

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateMemberRole', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        $team = $this->user()->currentTeam;
        $availableRoles = array_keys($team->settings['permissions']['roles']);

        return [
            'role' => ['required', 'string', 'in:' . implode(',', $availableRoles)]
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Role is required.',
            'role.in' => 'Invalid role specified.'
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'role' => strtolower($this->role)
        ]);
    }
}
