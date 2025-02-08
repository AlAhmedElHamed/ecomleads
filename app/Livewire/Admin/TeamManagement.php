<?php

namespace App\Livewire\Admin;

use App\Models\Team;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class TeamManagement extends Component
{
    use WithPagination;

    public ?Team $editingTeam = null;
    public ?User $editingUser = null;
    public array $state = [];
    public string $search = '';
    public string $sortField = 'name';
    public string $sortDirection = 'asc';
    public array $selectedTeams = [];
    public array $selectedRoles = [];
    public array $teamRoles = [];
    public array $teamPermissions = [];
    public bool $showDeleteModal = false;
    public bool $showRoleModal = false;
    public bool $confirmingTeamDeletion = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    protected $listeners = [
        'refreshTeams' => '$refresh',
        'roleAssigned' => '$refresh',
        'permissionUpdated' => '$refresh',
    ];

    public function rules()
    {
        return [
            'state.name' => ['required', 'string', 'max:255'],
            'state.email' => ['required', 'email', 'unique:teams,email,' . ($this->editingTeam?->id ?? '')],
            'state.owner_id' => ['required', 'exists:users,id'],
            'state.settings' => ['sometimes', 'array'],
            'state.status' => ['required', 'string', 'in:active,inactive,suspended'],
        ];
    }

    public function mount()
    {
        $this->authorize('manage-teams');
        $this->loadRoles();
        $this->loadPermissions();
    }

    public function loadRoles()
    {
        $this->teamRoles = Role::where('guard_name', 'team')
            ->orderBy('name')
            ->get()
            ->map(function ($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'permissions' => $role->permissions->pluck('id')->toArray(),
                ];
            })
            ->toArray();
    }

    public function loadPermissions()
    {
        $this->teamPermissions = Permission::where('guard_name', 'team')
            ->orderBy('name')
            ->get()
            ->map(function ($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'description' => $permission->description,
                ];
            })
            ->toArray();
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

    public function editTeam(Team $team)
    {
        $this->editingTeam = $team;
        $this->state = $team->withoutRelations()->toArray();
        $this->selectedRoles = $team->roles->pluck('id')->toArray();
    }

    public function createTeam()
    {
        $this->resetErrorBag();
        $this->editingTeam = null;
        $this->state = [
            'status' => 'active',
            'settings' => [],
        ];
        $this->selectedRoles = [];
    }

    public function saveTeam()
    {
        $this->resetErrorBag();
        $validated = $this->validate();

        DB::beginTransaction();
        try {
            if (!$this->editingTeam) {
                $this->editingTeam = Team::create($validated['state']);
            } else {
                $this->editingTeam->update($validated['state']);
            }

            // Sync roles
            $this->editingTeam->roles()->sync($this->selectedRoles);

            // Update team settings
            if (isset($validated['state']['settings'])) {
                $this->editingTeam->settings = array_merge(
                    $this->editingTeam->settings ?? [],
                    $validated['state']['settings']
                );
                $this->editingTeam->save();
            }

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Team saved successfully.'),
            ]);

            $this->editingTeam = null;
            $this->state = [];
            $this->selectedRoles = [];

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving team: ') . $e->getMessage(),
            ]);
        }
    }

    public function confirmTeamDeletion($teamId)
    {
        $this->confirmingTeamDeletion = true;
        $this->editingTeam = Team::findOrFail($teamId);
    }

    public function deleteTeam()
    {
        $this->authorize('delete', $this->editingTeam);

        DB::beginTransaction();
        try {
            // Archive team data
            $this->archiveTeamData($this->editingTeam);

            // Delete team
            $this->editingTeam->delete();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Team deleted successfully.'),
            ]);

            $this->confirmingTeamDeletion = false;
            $this->editingTeam = null;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error deleting team: ') . $e->getMessage(),
            ]);
        }
    }

    protected function archiveTeamData(Team $team)
    {
        // Archive team data for compliance
        $archiveData = [
            'team_id' => $team->id,
            'name' => $team->name,
            'email' => $team->email,
            'owner_id' => $team->owner_id,
            'settings' => $team->settings,
            'users' => $team->users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->roles->pluck('name')->toArray(),
                ];
            })->toArray(),
            'archived_at' => now(),
        ];

        // Store archive data
        DB::table('team_archives')->insert($archiveData);
    }

    public function showRoleManager(Team $team)
    {
        $this->editingTeam = $team;
        $this->selectedRoles = $team->roles->pluck('id')->toArray();
        $this->showRoleModal = true;
    }

    public function updateTeamRoles()
    {
        $this->authorize('manage-team-roles', $this->editingTeam);

        DB::beginTransaction();
        try {
            $this->editingTeam->roles()->sync($this->selectedRoles);

            // Update role assignments for team members
            foreach ($this->editingTeam->users as $user) {
                $userRoles = $user->roles()->whereIn('id', $this->selectedRoles)->pluck('id')->toArray();
                $user->roles()->sync($userRoles);
            }

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Team roles updated successfully.'),
            ]);

            $this->showRoleModal = false;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error updating team roles: ') . $e->getMessage(),
            ]);
        }
    }

    public function toggleTeamStatus(Team $team)
    {
        $this->authorize('manage-team-status', $team);

        $newStatus = $team->status === 'active' ? 'inactive' : 'active';
        
        try {
            $team->update(['status' => $newStatus]);

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Team status updated successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error updating team status: ') . $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        $teams = Team::query()
            ->with(['owner', 'users', 'roles'])
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhereHas('owner', function ($query) {
                            $query->where('name', 'like', "%{$this->search}%")
                                ->orWhere('email', 'like', "%{$this->search}%");
                        });
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.team-management', [
            'teams' => $teams,
        ]);
    }
}
