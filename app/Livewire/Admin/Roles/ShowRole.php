<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Role;

class ShowRole extends Component
{
    public Role $role;

    public function mount(Role $role)
    {
        $this->role = $role;
    }

    public function render()
    {
        return view('livewire.admin.roles.show-role', [
            'role' => $this->role->load('users'),
        ]);
    }
}
