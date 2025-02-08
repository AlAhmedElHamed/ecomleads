<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Lead;
use App\Models\Campaign;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class Overview extends Component
{
    public $selectedDateRange = '7days';
    public $showNotifications = false;

    protected $listeners = [
        'echo:leads,LeadCreated' => '$refresh',
        'echo:campaigns,CampaignUpdated' => '$refresh',
        'dateRangeSelected' => 'updateDateRange'
    ];

    public function updateDateRange($range)
    {
        $this->selectedDateRange = $range;
    }

    #[Computed]
    public function dateRange()
    {
        return match($this->selectedDateRange) {
            'today' => now()->startOfDay(),
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            default => now()->subDays(7)
        };
    }

    #[Computed]
    public function metrics()
    {
        return Cache::remember('dashboard_metrics_' . $this->selectedDateRange, 300, function () {
            $startDate = $this->dateRange;
            
            return [
                'total_leads' => [
                    'current' => Lead::where('created_at', '>=', $startDate)->count(),
                    'previous' => Lead::where('created_at', '>=', $startDate->copy()->subDays($startDate->diffInDays(now())))
                        ->where('created_at', '<', $startDate)
                        ->count(),
                    'icon' => 'users',
                    'label' => 'Total Leads'
                ],
                'active_campaigns' => [
                    'current' => Campaign::where('status', 'active')->count(),
                    'previous' => Campaign::where('status', 'completed')
                        ->where('updated_at', '>=', $startDate)
                        ->count(),
                    'icon' => 'megaphone',
                    'label' => 'Active Campaigns'
                ],
                'conversion_rate' => [
                    'current' => $this->calculateConversionRate($startDate),
                    'previous' => $this->calculateConversionRate($startDate->copy()->subDays($startDate->diffInDays(now()))),
                    'icon' => 'chart-bar',
                    'label' => 'Conversion Rate',
                    'format' => 'percentage'
                ],
                'team_performance' => [
                    'current' => $this->calculateTeamPerformance($startDate),
                    'previous' => $this->calculateTeamPerformance($startDate->copy()->subDays($startDate->diffInDays(now()))),
                    'icon' => 'user-group',
                    'label' => 'Team Performance',
                    'format' => 'percentage'
                ]
            ];
        });
    }

    #[Computed]
    public function recentActivity()
    {
        return Cache::remember('recent_activity', 60, function () {
            return \App\Models\Activity::with(['causer', 'subject'])
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($activity) {
                    return [
                        'id' => $activity->id,
                        'description' => $activity->description,
                        'causer' => $activity->causer?->name ?? 'System',
                        'subject_type' => class_basename($activity->subject_type),
                        'created_at' => $activity->created_at->diffForHumans(),
                        'icon' => $this->getActivityIcon($activity->description)
                    ];
                });
        });
    }

    #[Computed]
    public function notifications()
    {
        return Cache::remember('admin_notifications', 60, function () {
            return auth()->user()->unreadNotifications()
                ->take(5)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => class_basename($notification->type),
                        'message' => $notification->data['message'] ?? '',
                        'created_at' => $notification->created_at->diffForHumans(),
                        'read' => $notification->read_at !== null
                    ];
                });
        });
    }

    #[Computed]
    public function quickActions()
    {
        return [
            [
                'label' => 'Add Lead',
                'icon' => 'user-plus',
                'route' => 'admin.leads.create',
                'color' => 'blue'
            ],
            [
                'label' => 'New Campaign',
                'icon' => 'megaphone',
                'route' => 'admin.campaigns.create',
                'color' => 'green'
            ],
            [
                'label' => 'Generate Report',
                'icon' => 'document-report',
                'route' => 'admin.reports.create',
                'color' => 'purple'
            ],
            [
                'label' => 'Invite Team Member',
                'icon' => 'user-add',
                'route' => 'admin.team.invite',
                'color' => 'yellow'
            ]
        ];
    }

    private function calculateConversionRate($startDate)
    {
        $totalLeads = Lead::where('created_at', '>=', $startDate)->count();
        $convertedLeads = Lead::where('created_at', '>=', $startDate)
            ->where('status', 'converted')
            ->count();

        return $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 2) : 0;
    }

    private function calculateTeamPerformance($startDate)
    {
        $teams = Team::with(['leads' => function ($query) use ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }])->get();

        $totalPerformance = $teams->map(function ($team) {
            $totalLeads = $team->leads->count();
            $convertedLeads = $team->leads->where('status', 'converted')->count();
            return $totalLeads > 0 ? ($convertedLeads / $totalLeads) * 100 : 0;
        })->avg();

        return round($totalPerformance, 2);
    }

    private function getActivityIcon($description)
    {
        return match(true) {
            str_contains($description, 'lead') => 'user',
            str_contains($description, 'campaign') => 'megaphone',
            str_contains($description, 'report') => 'document',
            str_contains($description, 'team') => 'user-group',
            default => 'bell'
        };
    }

    public function markNotificationAsRead($notificationId)
    {
        auth()->user()->notifications()->find($notificationId)?->markAsRead();
        $this->dispatch('notification-read');
    }

    public function markAllNotificationsAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        $this->dispatch('all-notifications-read');
    }

    public function toggleNotifications()
    {
        $this->showNotifications = !$this->showNotifications;
    }

    public function render()
    {
        return view('livewire.admin.dashboard.overview');
    }
}
