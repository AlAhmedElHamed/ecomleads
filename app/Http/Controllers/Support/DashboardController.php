<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:support']);
    }

    public function index()
    {
        $metrics = [
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
            'tickets_today' => SupportTicket::whereDate('created_at', today())->count(),
            'avg_response_time' => $this->calculateAverageResponseTime(),
            'satisfaction_rate' => $this->calculateSatisfactionRate(),
        ];

        $recentTickets = SupportTicket::with(['user', 'team'])
            ->latest()
            ->take(5)
            ->get();

        $ticketsByType = SupportTicket::select('type', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('type')
            ->orderByDesc('count')
            ->get();

        $ticketTrend = SupportTicket::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('support.dashboard', compact('metrics', 'recentTickets', 'ticketsByType', 'ticketTrend'));
    }

    private function calculateAverageResponseTime(): int
    {
        return (int) SupportTicket::whereNotNull('first_response_at')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, first_response_at)) as avg_time')
            ->value('avg_time') ?? 0;
    }

    private function calculateSatisfactionRate(): float
    {
        $totalRated = SupportTicket::whereNotNull('satisfaction_rating')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        if ($totalRated === 0) {
            return 0.0;
        }

        $satisfied = SupportTicket::where('satisfaction_rating', '>=', 4)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        return round(($satisfied / $totalRated) * 100, 2);
    }
}
