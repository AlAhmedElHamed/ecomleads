<?php

namespace App\Livewire\Support;

use App\Models\SupportTicket;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function getTicketMetrics()
    {
        return [
            'total_tickets' => SupportTicket::count(),
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
            'urgent_tickets' => SupportTicket::where('priority', 'urgent')->where('status', 'open')->count(),
            'resolved_today' => SupportTicket::where('status', 'resolved')
                ->whereDate('updated_at', today())
                ->count(),
        ];
    }

    public function getRecentTickets()
    {
        return SupportTicket::with(['user', 'assignedTo'])
            ->where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    public function getTeamPerformance()
    {
        return DB::table('support_staff_performance')
            ->select('user_id', DB::raw('COUNT(*) as tickets_resolved'))
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->groupBy('user_id')
            ->orderByDesc('tickets_resolved')
            ->take(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.support.dashboard', [
            'metrics' => $this->getTicketMetrics(),
            'recentTickets' => $this->getRecentTickets(),
            'teamPerformance' => $this->getTeamPerformance(),
        ])->layout('layouts.app');
    }
}
