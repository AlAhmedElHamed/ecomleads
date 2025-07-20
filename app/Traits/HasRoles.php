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
        ]);

        // First check for global roles (not team-specific)
        $hasGlobalRole = $this->roles()
            ->where('name', $roleName)
            ->whereNull('team_id')
            ->exists();

        if ($hasGlobalRole) {
            return true;
        }

        // Then check for team-specific roles if there's a current team
        if ($this->currentTeam) {
            return $this->roles()
                ->where('name', $roleName)
                ->where('team_id', $this->currentTeam->id)
                ->exists();
        }

        return false;
    }

    public function hasPermission(string $permission): bool
    {
        // Super admin has all permissions
        if ($this->hasRole('super-admin')) {
            return true;
        }

        // Check if any of the user's roles have this permission
        foreach ($this->roles as $role) {
            if (in_array($permission, $role->permissions ?? [])) {
                return true;
            }
        }

        return false;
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
