<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Models\Permission;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class RolePermissions extends Component
{
    use WithPagination;

    public ?Role $editingRole = null;
    public ?Permission $editingPermission = null;
    public array $state = [];
    public array $selectedPermissions = [];
    public string $permissionGuard = 'web';
    public string $search = '';
    public string $filter = '';
    public bool $showDeleteModal = false;
    public bool $showPermissionModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'filter' => ['except' => ''],
        'permissionGuard' => ['except' => 'web'],
    ];

    protected $listeners = [
        'refreshRoles' => '$refresh',
        'permissionAssigned' => '$refresh',
    ];

    public function rules()
    {
        return [
            'state.name' => ['required', 'string', 'max:255'],
            'state.guard_name' => ['required', 'string'],
            'state.description' => ['nullable', 'string', 'max:1000'],
            'state.level' => ['required', 'integer', 'min:0'],
        ];
    }

    public function mount()
    {
        $this->authorize('manage-roles');
    }

    public function createRole()
    {
        $this->resetErrorBag();
        $this->editingRole = null;
        $this->state = [
            'guard_name' => 'web',
            'level' => 0,
        ];
        $this->selectedPermissions = [];
    }

    public function editRole(Role $role)
    {
        $this->editingRole = $role;
        $this->state = $role->withoutRelations()->toArray();
        $this->selectedPermissions = $role->permissions->pluck('id')->toArray();
    }

    public function saveRole()
    {
        $this->resetErrorBag();
        $validated = $this->validate();

        DB::beginTransaction();
        try {
            if (!$this->editingRole) {
                $this->editingRole = Role::create($validated['state']);
            } else {
                $this->editingRole->update($validated['state']);
            }

            // Sync permissions
            $this->editingRole->permissions()->sync($this->selectedPermissions);

            // Clear permissions cache
            $this->clearPermissionsCache();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Role saved successfully.'),
            ]);

            $this->editingRole = null;
            $this->state = [];
            $this->selectedPermissions = [];

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving role: ') . $e->getMessage(),
            ]);
        }
    }

    public function deleteRole(Role $role)
    {
        $this->authorize('delete-role', $role);

        if ($role->users()->exists()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Cannot delete role with assigned users.'),
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            // Remove role permissions
            $role->permissions()->detach();

            // Delete role
            $role->delete();

            // Clear permissions cache
            $this->clearPermissionsCache();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Role deleted successfully.'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error deleting role: ') . $e->getMessage(),
            ]);
        }
    }

    public function createPermission()
    {
        $this->resetErrorBag();
        $this->editingPermission = null;
        $this->state = [
            'guard_name' => $this->permissionGuard,
        ];
        $this->showPermissionModal = true;
    }

    public function editPermission(Permission $permission)
    {
        $this->editingPermission = $permission;
        $this->state = $permission->withoutRelations()->toArray();
        $this->showPermissionModal = true;
    }

    public function savePermission()
    {
        $this->resetErrorBag();
        
        $this->validate([
            'state.name' => ['required', 'string', 'max:255'],
            'state.guard_name' => ['required', 'string'],
            'state.description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::beginTransaction();
        try {
            if (!$this->editingPermission) {
                $this->editingPermission = Permission::create([
                    'name' => $this->state['name'],
                    'guard_name' => $this->state['guard_name'],
                    'description' => $this->state['description'] ?? null,
                ]);
            } else {
                $this->editingPermission->update([
                    'name' => $this->state['name'],
                    'guard_name' => $this->state['guard_name'],
                    'description' => $this->state['description'] ?? null,
                ]);
            }

            // Clear permissions cache
            $this->clearPermissionsCache();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Permission saved successfully.'),
            ]);

            $this->showPermissionModal = false;
            $this->editingPermission = null;
            $this->state = [];

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving permission: ') . $e->getMessage(),
            ]);
        }
    }

    public function deletePermission(Permission $permission)
    {
        $this->authorize('delete-permission', $permission);

        if ($permission->roles()->exists()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Cannot delete permission with assigned roles.'),
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            // Delete permission
            $permission->delete();

            // Clear permissions cache
            $this->clearPermissionsCache();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Permission deleted successfully.'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error deleting permission: ') . $e->getMessage(),
            ]);
        }
    }

    protected function clearPermissionsCache()
    {
        Cache::tags(['spatie.permission.cache'])->flush();
    }

    public function togglePermission($permissionId)
    {
        if (in_array($permissionId, $this->selectedPermissions)) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, [$permissionId]);
        } else {
            $this->selectedPermissions[] = $permissionId;
        }
    }

    public function render()
    {
        $roles = Role::query()
            ->with(['permissions'])
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filter, function ($query) {
                $query->where('guard_name', $this->filter);
            })
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(10);

        $permissions = Permission::query()
            ->when($this->permissionGuard, function ($query) {
                $query->where('guard_name', $this->permissionGuard);
            })
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                return Str::before($permission->name, '.');
            });

        return view('livewire.admin.role-permissions', [
            'roles' => $roles,
            'permissions' => $permissions,
            'guards' => Role::distinct()->pluck('guard_name'),
        ]);
    }
}
