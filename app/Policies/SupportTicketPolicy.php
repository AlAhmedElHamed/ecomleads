<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->belongsToTeam($ticket->team);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->id === $ticket->user_id ||
               $user->id === $ticket->assigned_to ||
               $user->hasTeamRole($ticket->team, 'admin') ||
               $user->hasTeamRole($ticket->team, 'support_staff');
    }

    public function reply(User $user, SupportTicket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    public function assign(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->hasTeamRole($ticket->team, 'admin') ||
               $user->hasTeamRole($ticket->team, 'support_staff');
    }

    public function resolve(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->id === $ticket->assigned_to ||
               $user->hasTeamRole($ticket->team, 'admin') ||
               $user->hasTeamRole($ticket->team, 'support_staff');
    }

    public function close(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->id === $ticket->user_id ||
               $user->id === $ticket->assigned_to ||
               $user->hasTeamRole($ticket->team, 'admin') ||
               $user->hasTeamRole($ticket->team, 'support_staff');
    }

    public function reopen(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->id === $ticket->user_id ||
               $user->hasTeamRole($ticket->team, 'admin') ||
               $user->hasTeamRole($ticket->team, 'support_staff');
    }

    public function delete(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->hasTeamRole($ticket->team, 'admin');
    }

    public function restore(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->hasTeamRole($ticket->team, 'admin');
    }

    public function forceDelete(User $user, SupportTicket $ticket): bool
    {
        if (!$user->belongsToTeam($ticket->team)) {
            return false;
        }

        return $user->hasTeamRole($ticket->team, 'admin');
    }
}
