<?php

namespace App\Policies;

use App\Models\User;

class UserProfilePolicy
{
    /**
     * Determine if the user can view any profiles.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }

    /**
     * Determine if the user can view the profile.
     */
    public function view(User $user, User $target): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']) || $user->id === $target->id;
    }

    /**
     * Determine if the user can update the profile.
     */
    public function update(User $user, User $target): bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        if ($user->hasRole('admin')) {
            return !$target->hasAnyRole(['super-admin', 'admin']) || $user->id === $target->id;
        }

        return $user->id === $target->id;
    }

    /**
     * Determine if the user can delete the profile.
     */
    public function delete(User $user, User $target): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->id !== $target->id;
        }

        if ($user->hasRole('admin')) {
            return !$target->hasAnyRole(['super-admin', 'admin']);
        }

        return false;
    }

    /**
     * Determine if the user can ban other users.
     */
    public function ban(User $user, User $target): bool
    {
        if ($user->hasRole('super-admin')) {
            return !$target->hasRole('super-admin');
        }

        if ($user->hasRole('admin')) {
            return !$target->hasAnyRole(['super-admin', 'admin']);
        }

        return false;
    }
}
