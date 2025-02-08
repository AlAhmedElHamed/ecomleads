<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::withCount('members')->with('owner')->get();
        return view('admin.teams.index', compact('teams'));
    }

    public function create(): View
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $team = Team::create($validated + [
            'owner_id' => auth()->id(),
            'user_id' => auth()->id(),
            'personal_team' => false,
            'status' => 'active',
        ]);

        return redirect()->route('admin.teams.show', $team)
            ->with('success', __('Team created successfully.'));
    }

    public function show(Team $team): View
    {
        return view('admin.teams.show', compact('team'));
    }

    public function edit(Team $team): View
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $team->update($validated);

        return redirect()->route('admin.teams.show', $team)
            ->with('success', __('Team updated successfully.'));
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()->route('admin.teams.index')
            ->with('success', __('Team deleted successfully.'));
    }
}
