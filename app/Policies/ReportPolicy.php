<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReportPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Report $report)
    {
        return $user->id === $report->user_id || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Report $report)
    {
        return $user->id === $report->user_id || $user->hasRole('admin');
    }

    public function delete(User $user, Report $report)
    {
        return $user->id === $report->user_id || $user->hasRole('admin');
    }
}
