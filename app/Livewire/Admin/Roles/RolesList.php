<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Role;

class RolesList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'name';
    public $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function deleteRole($roleId)
    {
        $role = Role::find($roleId);
        
        if (!$role || in_array($role->name, ['admin', 'team_owner'])) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Cannot delete system roles'
            ]);
            return;
        }

        $role->delete();
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Role deleted successfully'
        ]);
    }

    public function render()
    {
        $roles = Role::where('name', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.roles.roles-list', [
            'roles' => $roles
        ]);
    }
}
