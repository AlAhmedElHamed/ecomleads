<?php

namespace App\Policies;

use App\Models\KnowledgeBase;
use App\Models\User;

class KnowledgeBasePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, KnowledgeBase $article): bool
    {
        return $user->belongsToTeam($article->team);
    }

    public function create(User $user): bool
    {
        return $user->hasTeamRole($user->currentTeam, 'admin') ||
               $user->hasTeamRole($user->currentTeam, 'support_staff');
    }

    public function update(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin') ||
               $user->hasTeamRole($article->team, 'support_staff');
    }

    public function delete(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin');
    }

    public function restore(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin');
    }

    public function forceDelete(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin');
    }

    public function publish(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin') ||
               $user->hasTeamRole($article->team, 'support_staff');
    }

    public function archive(User $user, KnowledgeBase $article): bool
    {
        if (!$user->belongsToTeam($article->team)) {
            return false;
        }

        return $user->hasTeamRole($article->team, 'admin') ||
               $user->hasTeamRole($article->team, 'support_staff');
    }
}
