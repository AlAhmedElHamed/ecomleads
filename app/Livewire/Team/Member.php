<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class Member extends Component
{
    public $team;
    public $member;
    public $activities;

    public function mount(Team $team, User $user)
    {
        if (!Auth::user()->can('viewTeamMember', [$team, $user])) {
            abort(403);
        }

        $this->team = $team;
        $this->member = $user;
        $this->loadActivities();
    }

    public function loadActivities()
    {
        $this->activities = $this->member->activities()
            ->where('team_id', $this->team->id)
            ->latest()
            ->take(10)
            ->get();
    }

    public function updateRole($role)
    {
        if (!Auth::user()->can('updateTeamMember', [$this->team, $this->member])) {
            abort(403);
        }

        $this->validate([
            'role' => ['required', 'string', 'in:admin,member'],
        ]);

        $this->team->users()->updateExistingPivot($this->member->id, ['role' => $role]);
        $this->dispatch('role-updated');
    }

    public function render()
    {
        return view('livewire.team.member', [
            'member' => $this->member,
            'team' => $this->team,
            'activities' => $this->activities,
            'roles' => [
                'admin' => 'Administrator',
                'member' => 'Team Member',
            ],
        ]);
    }
}
