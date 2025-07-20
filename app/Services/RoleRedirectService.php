<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class RoleRedirectService
{
    public function getRedirectRoute(): string
    {
        $user = Auth::user();

        if (!$user) {
            return route('login');
        }

        // Get all roles for the user
        $roles = $user->roles->pluck('name')->toArray();

        // Define role-based redirects
        if (in_array('super-admin', $roles) || in_array('admin', $roles)) {
            return route('admin.dashboard');
        }

        if (in_array('team-owner', $roles)) {
            return route('team.dashboard');
        }

        if (in_array('marketing-manager', $roles)) {
            return route('marketing.dashboard');
        }

        if (in_array('support', $roles)) {
            return route('support.dashboard');
        }

        // Default redirect
        return route('dashboard');
    }
}
