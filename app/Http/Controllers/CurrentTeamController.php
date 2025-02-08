<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class CurrentTeamController extends Controller
{
    /**
     * Update the user's current team.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $team = Team::findOrFail($request->team_id);

        if (! $request->user()->belongsToTeam($team)) {
            abort(403);
        }

        // Switch to the given team...
        $request->user()->switchTeam($team);

        return redirect()->back();
    }
}
