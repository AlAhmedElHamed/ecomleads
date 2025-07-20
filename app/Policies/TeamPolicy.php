<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $team->hasMember($user);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $team->canManageMembers($user);
    }

    public function delete(User $user, Team $team): bool
    {
        return $team->isOwner($user);
    }

    public function addMember(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $team->canManageMembers($user);
    }

    public function removeMember(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $team->canManageMembers($user);
    }

    public function manageCampaigns(User $user, Team $team): bool
    {
        if ($team->isOwner($user)) return true;
        
        $permissions = $team->getMemberPermissions($user);
        return in_array('manage_campaigns', $permissions);
    }

    public function createCampaign(User $user, Team $team): bool
    {
        return $this->manageCampaigns($user, $team);
    }

    public function updateCampaign(User $user, Team $team): bool
    {
        return $this->manageCampaigns($user, $team);
    }

    public function deleteCampaign(User $user, Team $team): bool
    {
        return $this->manageCampaigns($user, $team);
    }

    public function manageBudgets(User $user, Team $team): bool
    {
        return $team->canManageBudgets($user);
    }

    public function manageBilling(User $user, Team $team): bool
    {
        return $team->isOwner($user);
    }

    public function viewBilling(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $team->canManageMembers($user);
    }
}
