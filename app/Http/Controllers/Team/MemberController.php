<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return view('team.members.index');
    }

    public function show(User $user)
    {
        $this->authorize('view', [$user, auth()->user()->currentTeam]);
        
        return view('team.members.show', [
            'member' => $user,
            'campaigns' => $user->ownedCampaigns()
                ->where('team_id', auth()->user()->currentTeam->id)
                ->latest()
                ->paginate(10),
            'leads' => $user->ownedLeads()
                ->whereHas('campaign', function($query) {
                    $query->where('team_id', auth()->user()->currentTeam->id);
                })
                ->latest()
                ->paginate(10)
        ]);
    }
}
