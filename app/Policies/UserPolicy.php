<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can impersonate other users.
     */
    public function impersonate(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }

    /**
     * Determine if the user can stop impersonating.
     */
    public function stopImpersonating(User $user): bool
    {
        return $user->isBeingImpersonated();
    }
}
