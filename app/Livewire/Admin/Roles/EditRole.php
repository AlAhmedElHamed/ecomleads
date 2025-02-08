<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Role;

class EditRole extends Component
{
    public Role $role;
    public $name;
    public $description;
    public $level;
    public $selectedPermissions = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,'.$this->role->id,
            'description' => 'nullable|string|max:255',
            'level' => 'required|integer|min:0|max:100',
            'selectedPermissions' => 'required|array|min:1',
        ];
    }

    protected $messages = [
        'selectedPermissions.required' => 'Please select at least one permission.',
        'selectedPermissions.min' => 'Please select at least one permission.',
    ];

    public function mount(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->description = $role->description;
        $this->level = $role->level;
        $this->selectedPermissions = $role->permissions();
    }

    public function save()
    {
        if (in_array($this->role->name, ['admin', 'team_owner'])) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Cannot modify system roles'
            ]);
            return;
        }

        $this->validate();

        $this->role->update([
            'name' => $this->name,
            'slug' => str($this->name)->slug(),
            'description' => $this->description,
            'level' => $this->level,
            'permissions' => $this->selectedPermissions,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Role updated successfully'
        ]);

        return redirect()->route('admin.roles.show', $this->role);
    }

    public function render()
    {
        return view('livewire.admin.roles.edit-role');
    }
}
