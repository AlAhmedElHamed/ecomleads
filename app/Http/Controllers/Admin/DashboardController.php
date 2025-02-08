<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $metrics = [
            'total_users' => User::count(),
            'total_teams' => Team::count(),
            'active_teams' => Team::where('status', 'active')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
        ];

        $recentTeams = Team::with('owner')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();

        $teamGrowth = Team::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('metrics', 'recentTeams', 'recentUsers', 'teamGrowth'));
    }
}
