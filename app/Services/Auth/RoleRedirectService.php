<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RoleRedirectService
{
    /**
     * Get the post login redirect path based on user's role.
     */
    public function getRedirectPath(): string
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return route('admin.dashboard');
        }

        if ($user->hasRole('team_owner')) {
            return route('team.dashboard');
        }

        if ($user->hasRole('marketing_manager')) {
            return route('marketing.dashboard');
        }

        if ($user->hasRole('support')) {
            return route('support.dashboard');
        }

        // Default fallback
        return route('dashboard');
    }
}
