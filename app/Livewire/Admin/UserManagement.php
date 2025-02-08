<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Team;
use App\Models\Role;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRules;
use Illuminate\Support\Str;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $showFilters = false;
    public $selectedUsers = [];
    public $selectAll = false;
    public $perPage = 10;
    public $roleFilter = '';
    public $teamFilter = '';
    public $statusFilter = '';
    
    // Form fields
    public $userId;
    public $name;
    public $email;
    public $role;
    public $team;
    public $password;
    public $password_confirmation;
    public $isActive = true;
    
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
        'teamFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage' => ['except' => 10],
    ];

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'role' => 'required|exists:roles,id',
        'team' => 'required|exists:teams,id',
        'password' => 'required|confirmed|min:8',
        'isActive' => 'boolean',
    ];

    public function mount()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedUsers = $this->getUsersQuery()->pluck('id')->map(fn($id) => (string) $id);
        } else {
            $this->selectedUsers = [];
        }
    }

    public function createUser()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'is_active' => $this->isActive,
        ]);

        $user->teams()->attach($this->team);
        $user->roles()->attach($this->role);

        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role', 'team', 'isActive']);
        $this->showCreateModal = false;

        session()->flash('message', 'User created successfully.');
    }

    public function editUser($userId)
    {
        $user = User::findOrFail($userId);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()->id ?? null;
        $this->team = $user->teams->first()->id ?? null;
        $this->isActive = $user->is_active;

        $this->showEditModal = true;
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'role' => 'required|exists:roles,id',
            'team' => 'required|exists:teams,id',
            'password' => 'nullable|confirmed|min:8',
            'isActive' => 'boolean',
        ]);

        $user = User::findOrFail($this->userId);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->isActive,
        ]);

        if ($this->password) {
            $user->update(['password' => Hash::make($this->password)]);
        }

        $user->roles()->sync([$this->role]);
        $user->teams()->sync([$this->team]);

        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'role', 'team', 'isActive']);
        $this->showEditModal = false;

        session()->flash('message', 'User updated successfully.');
    }

    public function confirmUserDeletion($userId)
    {
        $this->userId = $userId;
        $this->showDeleteModal = true;
    }

    public function deleteUser()
    {
        $user = User::findOrFail($this->userId);
        $user->delete();

        $this->reset(['userId']);
        $this->showDeleteModal = false;
        $this->selectedUsers = array_diff($this->selectedUsers, [$this->userId]);

        session()->flash('message', 'User deleted successfully.');
    }

    public function bulkDelete()
    {
        User::whereIn('id', $this->selectedUsers)->delete();
        $this->selectedUsers = [];
        $this->selectAll = false;

        session()->flash('message', 'Selected users have been deleted.');
    }

    public function sendPasswordReset($userId)
    {
        $user = User::findOrFail($userId);
        Password::sendResetLink(['email' => $user->email]);

        session()->flash('message', 'Password reset link has been sent.');
    }

    public function toggleUserStatus($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['is_active' => !$user->is_active]);

        session()->flash('message', 'User status updated successfully.');
    }

    protected function getUsersQuery()
    {
        return User::query()
            ->with(['roles', 'teams'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('roles.id', $this->roleFilter);
                });
            })
            ->when($this->teamFilter, function ($query) {
                $query->whereHas('teams', function ($q) {
                    $q->where('teams.id', $this->teamFilter);
                });
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter === 'active');
            })
            ->orderBy($this->sortField, $this->sortDirection);
    }

    public function render()
    {
        return view('livewire.admin.user-management', [
            'users' => $this->getUsersQuery()->paginate($this->perPage),
            'roles' => Role::all(),
            'teams' => Team::all(),
        ]);
    }
}
