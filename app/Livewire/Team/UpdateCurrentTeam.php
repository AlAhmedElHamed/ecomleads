<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class UpdateCurrentTeam extends Component
{
    public $teamId;

    public function mount()
    {
        $this->teamId = Auth::user()->current_team_id;
    }

    public function updateTeam()
    {
        $user = Auth::user();
        $team = Team::findOrFail($this->teamId);

        if ($user->belongsToTeam($team)) {
            $user->switchTeam($team);
            return redirect()->route('team.dashboard');
        }

        return redirect()->back()->with('error', 'You do not have access to this team.');
    }

    public function render()
    {
        return view('livewire.team.update-current-team', [
            'teams' => Auth::user()->allTeams(),
        ]);
    }
}
