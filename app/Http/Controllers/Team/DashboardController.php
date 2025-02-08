<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:team_owner']);
    }

    public function index(Request $request)
    {
        $team = $request->user()->currentTeam;

        $metrics = [
            'total_campaigns' => $team->campaigns()->count(),
            'active_campaigns' => $team->campaigns()->where('status', 'active')->count(),
            'total_members' => $team->allUsers()->count(),
            'total_leads' => $team->leads()->count(),
        ];

        $recentCampaigns = $team->campaigns()
            ->with('createdBy')
            ->latest()
            ->take(5)
            ->get();

        $recentMembers = $team->allUsers()
            ->with('roles')
            ->latest()
            ->take(5)
            ->get();

        $leadGrowth = $team->leads()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('team.dashboard', compact('metrics', 'recentCampaigns', 'recentMembers', 'leadGrowth'));
    }
}
