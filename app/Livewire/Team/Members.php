<?php

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Team;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class Members extends Component
{
    use WithPagination;

    public $team;
    public $search = '';
    public $role = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $perPage = 10;

    // New member form
    public $newMember = [
        'name' => '',
        'email' => '',
        'role' => '',
        'password' => '',
    ];
    public $showAddMemberForm = false;

    // Edit member form
    public $editingMember = null;
    public $showEditMemberForm = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'role' => ['except' => ''],
        'sortField' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
        'perPage' => ['except' => 10],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        
        if (!Auth::user()->can('viewTeam', $team)) {
            abort(403);
        }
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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getMembers()
    {
        return $this->team->users()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->role, function ($query) {
                $query->where('team_user.role', $this->role);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function addMember()
    {
        if (!Auth::user()->can('addTeamMember', $this->team)) {
            abort(403);
        }

        $this->validate([
            'newMember.name' => ['required', 'string', 'max:255'],
            'newMember.email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'newMember.role' => ['required', 'string', 'in:admin,member'],
            'newMember.password' => ['required', 'string', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $this->newMember['name'],
            'email' => $this->newMember['email'],
            'password' => Hash::make($this->newMember['password']),
        ]);

        $this->team->users()->attach($user, ['role' => $this->newMember['role']]);

        $this->reset('newMember', 'showAddMemberForm');
        $this->dispatch('member-added');
    }

    public function startEditingMember(User $member)
    {
        if (!Auth::user()->can('updateTeamMember', [$this->team, $member])) {
            abort(403);
        }

        $this->editingMember = $member;
        $this->showEditMemberForm = true;
    }

    public function updateMember()
    {
        if (!Auth::user()->can('updateTeamMember', [$this->team, $this->editingMember])) {
            abort(403);
        }

        $this->validate([
            'editingMember.name' => ['required', 'string', 'max:255'],
            'editingMember.email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->editingMember->id],
            'editingMember.role' => ['required', 'string', 'in:admin,member'],
        ]);

        $this->editingMember->save();
        $this->team->users()->updateExistingPivot($this->editingMember->id, ['role' => $this->editingMember->role]);

        $this->reset('editingMember', 'showEditMemberForm');
        $this->dispatch('member-updated');
    }

    public function removeMember(User $member)
    {
        if (!Auth::user()->can('removeTeamMember', [$this->team, $member])) {
            abort(403);
        }

        $this->team->users()->detach($member);
        $this->dispatch('member-removed');
    }

    public function render()
    {
        $members = $this->team->users()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->when($this->role, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('name', $this->role);
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.team.members', [
            'members' => $members,
            'roles' => Role::all(),
        ])->layout(\App\View\Components\AppLayout::class);
    }
}
