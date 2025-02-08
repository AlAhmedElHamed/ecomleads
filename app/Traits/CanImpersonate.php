<?php

namespace App\Traits;

use App\Models\User;

trait CanImpersonate
{
    /**
     * Determine if the user can impersonate another user.
     */
    public function canImpersonate(?User $user = null): bool
    {
        // Super admins can impersonate anyone except other super admins
        if ($this->hasRole('super-admin')) {
            return !$user?->hasRole('super-admin') || $user->id === $this->id;
        }

        // Regular admins can impersonate regular users only
        if ($this->hasRole('admin')) {
            return $user && !$user->hasAnyRole(['admin', 'super-admin']);
        }

        return false;
    }

    /**
     * Check if the user is being impersonated.
     */
    public function isBeingImpersonated(): bool
    {
        return session()->has('impersonator_id');
    }

    /**
     * Get the user who is doing the impersonation.
     */
    public function impersonator(): ?User
    {
        return session()->has('impersonator_id')
            ? User::find(session('impersonator_id'))
            : null;
    }

    /**
     * Check if the user is impersonating another user.
     */
    public function isImpersonating(): bool
    {
        return session()->has('impersonator_id') && 
               session('impersonator_id') === $this->id;
    }
}
