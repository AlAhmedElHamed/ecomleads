<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Creative;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:marketing_manager']);
    }

    public function index(Request $request)
    {
        $team = $request->user()->currentTeam;

        $metrics = [
            'active_campaigns' => $team->campaigns()->where('status', 'active')->count(),
            'total_creatives' => $team->creatives()->count(),
            'leads_today' => $team->leads()->whereDate('created_at', today())->count(),
            'conversion_rate' => $this->calculateConversionRate($team),
        ];

        $topCampaigns = $team->campaigns()
            ->withCount('leads')
            ->orderByDesc('leads_count')
            ->take(5)
            ->get();

        $recentCreatives = $team->creatives()
            ->with('campaign')
            ->latest()
            ->take(5)
            ->get();

        $leadsBySource = $team->leads()
            ->select('source', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        return view('marketing.dashboard', compact('metrics', 'topCampaigns', 'recentCreatives', 'leadsBySource'));
    }

    private function calculateConversionRate($team): float
    {
        $totalVisits = $team->campaigns()
            ->sum('total_visits');

        $totalLeads = $team->leads()
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        if ($totalVisits === 0) {
            return 0.0;
        }

        return round(($totalLeads / $totalVisits) * 100, 2);
    }
}
