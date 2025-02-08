<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Role;

class CreateRole extends Component
{
    public $name = '';
    public $description = '';
    public $level = 0;
    public $selectedPermissions = [];

    protected $rules = [
        'name' => 'required|string|max:255|unique:roles,name',
        'description' => 'nullable|string|max:255',
        'level' => 'required|integer|min:0|max:100',
        'selectedPermissions' => 'required|array|min:1',
    ];

    protected $messages = [
        'selectedPermissions.required' => 'Please select at least one permission.',
        'selectedPermissions.min' => 'Please select at least one permission.',
    ];

    public function save()
    {
        $this->validate();

        Role::create([
            'name' => $this->name,
            'slug' => str($this->name)->slug(),
            'description' => $this->description,
            'level' => $this->level,
            'permissions' => $this->selectedPermissions,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Role created successfully'
        ]);

        return redirect()->route('admin.roles.index');
    }

    public function render()
    {
        return view('livewire.admin.roles.create-role');
    }
}
