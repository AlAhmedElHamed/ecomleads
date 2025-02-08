<?php

namespace App\Traits;

use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Log;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withPivot('team_id', 'custom_permissions')
            ->withTimestamps();
    }

    public function assignRole(string $roleName): void
    {
        $role = Role::where('name', $roleName)->first();
        if ($role) {
            Log::info('Assigning role:', [
                'user_id' => $this->id,
                'user_email' => $this->email,
                'role_name' => $roleName,
                'role_id' => $role->id,
                'team_id' => $this->currentTeam?->id,
            ]);
            
            $this->roles()->syncWithoutDetaching([
                $role->id => [
                    'team_id' => $this->currentTeam?->id,
                ]
            ]);
        } else {
            Log::error('Role not found:', [
                'role_name' => $roleName,
                'available_roles' => Role::pluck('name')->toArray()
            ]);
        }
    }

    public function hasRole(string $roleName): bool
    {
        Log::info('Checking role:', [
            'user_id' => $this->id,
            'user_email' => $this->email,
            'checking_role' => $roleName,
            'user_roles' => $this->roles()->pluck('name')->toArray(),
            'current_team_id' => $this->currentTeam?->id,
            'role_exists' => $this->roles()
                ->where('name', $roleName)
                ->when($this->currentTeam, function($query) {
                    return $query->where(function($q) {
                        $q->whereNull('team_id')
                          ->orWhere('team_id', $this->currentTeam->id);
                    });
                })
                ->exists(),
            'role_query' => $this->roles()
                ->where('name', $roleName)
                ->when($this->currentTeam, function($query) {
                    return $query->where(function($q) {
                        $q->whereNull('team_id')
                          ->orWhere('team_id', $this->currentTeam->id);
                    });
                })
                ->toSql(),
            'role_query_bindings' => $this->roles()
                ->where('name', $roleName)
                ->when($this->currentTeam, function($query) {
                    return $query->where(function($q) {
                        $q->whereNull('team_id')
                          ->orWhere('team_id', $this->currentTeam->id);
                    });
                })
                ->getBindings(),
        ]);

        return $this->roles()
            ->where('name', $roleName)
            ->when($this->currentTeam, function($query) {
                return $query->where(function($q) {
                    $q->whereNull('team_id')
                      ->orWhere('team_id', $this->currentTeam->id);
                });
            })
            ->exists();
    }

    public function removeRole(string $roleName): void
    {
        $role = Role::where('name', $roleName)->first();
        if ($role) {
            $this->roles()->detach($role->id);
        }
    }

    public function syncRoles(array $roleNames): void
    {
        $roles = Role::whereIn('name', $roleNames)->pluck('id');
        $this->roles()->sync($roles);
    }
}
