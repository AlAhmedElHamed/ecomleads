<?php

namespace App\Livewire\Admin;

use App\Models\Team;
use App\Models\User;
use App\Models\Activity;
use App\Models\SystemMetric;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Dashboard extends Component
{
    use WithPagination;

    public $showCustomizeModal = false;
    public $dateRange = '30days';
    public $refreshInterval = 300;
    public $layout = [
        'top' => ['metrics'],
        'middle' => ['quick_actions', 'activity_timeline'],
        'right' => ['notification_center']
    ];

    protected $availableWidgets = [
        'metrics' => [
            'name' => 'Key Metrics',
            'description' => 'Overview of important system metrics',
            'width' => 'full'
        ],
        'quick_actions' => [
            'name' => 'Quick Actions',
            'description' => 'Frequently used actions and shortcuts',
            'width' => 'half'
        ],
        'activity_timeline' => [
            'name' => 'Activity Timeline',
            'description' => 'Recent system activities and events',
            'width' => 'half'
        ],
        'notification_center' => [
            'name' => 'Notifications',
            'description' => 'System and user notifications',
            'width' => 'half'
        ],
        'system_health' => [
            'name' => 'System Health',
            'description' => 'Monitor system performance and health',
            'width' => 'half'
        ],
        'recent_teams' => [
            'name' => 'Recent Teams',
            'description' => 'Latest team activities and creations',
            'width' => 'half'
        ],
        'recent_users' => [
            'name' => 'Recent Users',
            'description' => 'Latest user registrations and activities',
            'width' => 'half'
        ]
    ];

    protected $listeners = [
        'echo:admin.dashboard,MetricsUpdated' => 'refreshMetrics',
        'echo:admin.dashboard,SystemHealthUpdated' => 'refreshSystemHealth',
        'echo:notifications,NotificationReceived' => '$refresh',
        'widgetMoved' => 'handleWidgetMove',
        'refreshDashboard' => '$refresh'
    ];

    public function mount()
    {
        $this->loadUserPreferences();
    }

    public function loadUserPreferences()
    {
        $preferences = auth()->user()->dashboard_preferences;
        if ($preferences) {
            $this->dateRange = $preferences['dateRange'] ?? $this->dateRange;
            $this->refreshInterval = $preferences['refreshInterval'] ?? $this->refreshInterval;
            $this->layout = $preferences['layout'] ?? $this->layout;
        }
    }

    public function handleWidgetMove(string $widget, string $section, int $newIndex): void
{
    if (!isset($this->layout[$section]) || !isset($this->availableWidgets[$widget])) {
        return;
    }

    // Remove widget from all sections
    foreach ($this->layout as $key => $widgets) {
        $this->layout[$key] = array_values(array_diff($widgets, [$widget]));
    }

    // Insert widget at the new position
    array_splice($this->layout[$section], $newIndex, 0, [$widget]);
}

    public function saveLayout()
    {
        // Save to user preferences
        $user = auth()->user();
        $preferences = $user->dashboard_preferences ?? [];
        $preferences['layout'] = $this->layout;
        $user->dashboard_preferences = $preferences;
        $user->save();

        $this->showCustomizeModal = false;
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Dashboard layout updated successfully'
        ]);
    }

    public function toggleCustomizeModal()
    {
        $this->showCustomizeModal = !$this->showCustomizeModal;
    }

    public function getDateRange()
    {
        return match($this->dateRange) {
            'today' => [now()->startOfDay(), now()],
            '7days' => [now()->subDays(7), now()],
            '30days' => [now()->subDays(30), now()],
            '90days' => [now()->subDays(90), now()],
            'thisMonth' => [now()->startOfMonth(), now()],
            'lastMonth' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            default => [now()->subDays(30), now()]
        };
    }

    public function getDateRangeFilter()
    {
        return match($this->dateRange) {
            'today' => now()->startOfDay(),
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            'thisMonth' => now()->startOfMonth(),
            'lastMonth' => now()->subMonth()->startOfMonth(),
            default => now()->subDays(30)
        };
    }

    #[Computed]
    public function getMetricsProperty()
    {
        return [
            'total_users' => User::count(),
            'total_teams' => Team::count(),
            'total_activities' => DB::table('activity_log')->count(),
            'performance_score' => $this->getPerformanceScore(),
        ];
    }

    protected function getPerformanceScore()
    {
        // Calculate performance score based on various metrics
        // For now, return a static value
        return 95;
    }

    #[Computed]
    public function systemHealth()
    {
        return Cache::remember('admin.dashboard.system_health', 60, function () {
            return [
                'status' => $this->getSystemStatus(),
                'metrics' => (object)[
                    'cpu_usage' => $this->getCpuUsage(),
                    'memory_usage' => $this->getMemoryUsage(),
                    'storage_usage' => $this->getStorageUsage()
                ],
                'services' => $this->getServicesStatus(),
                'alerts' => $this->getSystemAlerts()
            ];
        });
    }

    #[Computed]
    public function recentTeams()
    {
        return Team::with('owner')
            ->withCount('users')
            ->latest()
            ->take(5)
            ->get();
    }

    #[Computed]
    public function recentUsers()
    {
        return User::with('currentTeam')
            ->latest()
            ->take(5)
            ->get();
    }

    protected function getSystemStatus()
    {
        $cpuUsage = $this->getCpuUsage();
        $memoryUsage = $this->getMemoryUsage();
        $storageUsage = $this->getStorageUsage();

        if ($cpuUsage >= 90 || $memoryUsage >= 90 || $storageUsage >= 90) {
            return 'critical';
        }

        if ($cpuUsage >= 70 || $memoryUsage >= 70 || $storageUsage >= 70) {
            return 'warning';
        }

        return 'healthy';
    }

    protected function getCpuUsage()
    {
        // Implement actual CPU usage monitoring
        return rand(20, 80); // Placeholder implementation
    }

    protected function getMemoryUsage()
    {
        // Implement actual memory usage monitoring
        return rand(30, 85); // Placeholder implementation
    }

    protected function getStorageUsage()
    {
        // Implement actual storage usage monitoring
        return rand(25, 75); // Placeholder implementation
    }

    protected function getServicesStatus()
    {
        return [
            'Database' => $this->checkDatabaseStatus(),
            'Cache' => $this->checkCacheStatus(),
            'Queue' => $this->checkQueueStatus(),
            'Storage' => $this->checkStorageStatus(),
        ];
    }

    protected function checkDatabaseStatus()
    {
        try {
            DB::connection()->getPdo();
            return 'operational';
        } catch (\Exception $e) {
            return 'down';
        }
    }

    protected function checkCacheStatus()
    {
        try {
            Cache::store()->get('health_check');
            return 'operational';
        } catch (\Exception $e) {
            return 'down';
        }
    }

    protected function checkQueueStatus()
    {
        // Implement queue health check
        return 'operational'; // Placeholder implementation
    }

    protected function checkStorageStatus()
    {
        try {
            Storage::disk('local')->put('health_check.txt', 'ok');
            Storage::disk('local')->delete('health_check.txt');
            return 'operational';
        } catch (\Exception $e) {
            return 'down';
        }
    }

    protected function getSystemAlerts()
    {
        return DB::table('activity_log')
            ->where('log_name', 'system')
            ->where('description', 'like', 'alert%')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($alert) {
                $properties = json_decode($alert->properties, true);
                return [
                    'level' => $properties['level'] ?? 'warning',
                    'message' => $properties['message'] ?? $alert->description,
                    'timestamp' => Carbon::parse($alert->created_at)
                ];
            });
    }

    public function refreshMetrics()
    {
        Cache::forget('admin.dashboard.metrics.' . $this->dateRange);
    }

    public function refreshSystemHealth()
    {
        Cache::forget('admin.dashboard.system_health');
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'metrics' => $this->getMetricsProperty(),
            'systemHealth' => $this->systemHealth,
            'recentTeams' => $this->recentTeams,
            'recentUsers' => $this->recentUsers,
            'availableWidgets' => $this->availableWidgets
        ]);
    }
}
