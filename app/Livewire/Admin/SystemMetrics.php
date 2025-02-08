<?php

namespace App\Livewire\Admin;

use App\Models\Team;
use App\Models\User;
use App\Models\Activity;
use App\Models\Campaign;
use App\Models\AdAccount;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class SystemMetrics extends Component
{
    public string $timeframe = 'today';
    public array $metrics = [];
    public array $trends = [];
    public array $resourceUsage = [];
    public array $errorRates = [];
    public array $performanceMetrics = [];

    protected $queryString = [
        'timeframe' => ['except' => 'today'],
    ];

    public function mount()
    {
        $this->loadMetrics();
        $this->monitorResourceUsage();
    }

    public function loadMetrics()
    {
        $cacheKey = "system_metrics:{$this->timeframe}";
        
        $this->metrics = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return $this->calculateMetrics();
        });

        $this->trends = $this->calculateTrends();
        $this->errorRates = $this->calculateErrorRates();
        $this->performanceMetrics = $this->calculatePerformanceMetrics();
    }

    protected function calculateMetrics(): array
    {
        $dateRange = $this->getDateRange();

        return [
            'teams' => [
                'total' => Team::count(),
                'active' => Team::whereHas('users', function ($query) use ($dateRange) {
                    $query->whereBetween('last_login_at', $dateRange);
                })->count(),
                'new' => Team::whereBetween('created_at', $dateRange)->count(),
            ],
            'users' => [
                'total' => User::count(),
                'active' => User::whereBetween('last_login_at', $dateRange)->count(),
                'new' => User::whereBetween('created_at', $dateRange)->count(),
            ],
            'campaigns' => [
                'total' => Campaign::count(),
                'active' => Campaign::where('status', 'active')->count(),
                'new' => Campaign::whereBetween('created_at', $dateRange)->count(),
            ],
            'ad_accounts' => [
                'total' => AdAccount::count(),
                'active' => AdAccount::where('status', 'active')->count(),
                'new' => AdAccount::whereBetween('created_at', $dateRange)->count(),
            ],
            'activities' => [
                'total' => Activity::whereBetween('created_at', $dateRange)->count(),
                'by_type' => Activity::whereBetween('created_at', $dateRange)
                    ->select('type', DB::raw('count(*) as count'))
                    ->groupBy('type')
                    ->pluck('count', 'type')
                    ->toArray(),
            ],
        ];
    }

    protected function calculateTrends(): array
    {
        $dateRange = $this->getDateRange();

        return [
            'user_growth' => $this->calculateGrowthTrend(User::class, $dateRange),
            'team_growth' => $this->calculateGrowthTrend(Team::class, $dateRange),
            'campaign_growth' => $this->calculateGrowthTrend(Campaign::class, $dateRange),
            'activity_trend' => $this->calculateActivityTrend($dateRange),
        ];
    }

    protected function calculateGrowthTrend(string $model, array $dateRange): array
    {
        return $model::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', $dateRange)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    protected function calculateActivityTrend(array $dateRange): array
    {
        return Activity::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', $dateRange)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    protected function calculateErrorRates(): array
    {
        $dateRange = $this->getDateRange();

        return [
            'api_errors' => Activity::whereBetween('created_at', $dateRange)
                ->where('type', 'error')
                ->where('description', 'like', '%api%')
                ->count(),
            'system_errors' => Activity::whereBetween('created_at', $dateRange)
                ->where('type', 'error')
                ->where('description', 'not like', '%api%')
                ->count(),
            'by_type' => Activity::whereBetween('created_at', $dateRange)
                ->where('type', 'error')
                ->select('description', DB::raw('count(*) as count'))
                ->groupBy('description')
                ->orderByDesc('count')
                ->limit(10)
                ->pluck('count', 'description')
                ->toArray(),
        ];
    }

    protected function calculatePerformanceMetrics(): array
    {
        return [
            'average_response_time' => Cache::get('avg_response_time', 0),
            'database_queries' => Cache::get('db_query_count', 0),
            'cache_hits' => Cache::get('cache_hit_rate', 0),
            'job_queue_length' => Cache::get('job_queue_length', 0),
        ];
    }

    protected function monitorResourceUsage()
    {
        $this->resourceUsage = [
            'memory' => $this->getMemoryUsage(),
            'cpu' => $this->getCpuUsage(),
            'disk' => $this->getDiskUsage(),
            'redis' => $this->getRedisInfo(),
        ];
    }

    protected function getMemoryUsage(): array
    {
        $memInfo = @file_get_contents('/proc/meminfo');
        if ($memInfo === false) {
            return [
                'total' => 0,
                'used' => 0,
                'free' => 0,
                'usage_percentage' => 0,
            ];
        }

        $memValues = [];
        foreach (explode("\n", $memInfo) as $line) {
            if (preg_match('/^(\w+):\s+(\d+)\s+kB$/', $line, $matches)) {
                $memValues[$matches[1]] = $matches[2] * 1024; // Convert to bytes
            }
        }

        $total = $memValues['MemTotal'] ?? 0;
        $free = $memValues['MemFree'] ?? 0;
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'usage_percentage' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    protected function getCpuUsage(): array
    {
        // Get CPU usage using sys_getloadavg()
        $load = sys_getloadavg();

        return [
            'load_1min' => $load[0] ?? 0,
            'load_5min' => $load[1] ?? 0,
            'load_15min' => $load[2] ?? 0,
        ];
    }

    protected function getDiskUsage(): array
    {
        $path = storage_path();
        $total = disk_total_space($path);
        $free = disk_free_space($path);
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'usage_percentage' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    protected function getRedisInfo(): array
    {
        try {
            $redis = Redis::connection()->client();
            $info = $redis->info();

            return [
                'connected_clients' => $info['connected_clients'] ?? 0,
                'used_memory' => $this->formatBytes($info['used_memory'] ?? 0),
                'total_connections_received' => $info['total_connections_received'] ?? 0,
                'total_commands_processed' => $info['total_commands_processed'] ?? 0,
            ];
        } catch (\Exception $e) {
            return [
                'connected_clients' => 0,
                'used_memory' => '0 B',
                'total_connections_received' => 0,
                'total_commands_processed' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    protected function getDateRange(): array
    {
        return match($this->timeframe) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'this_week' => [now()->startOfWeek(), now()->endOfWeek()],
            'last_week' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
            'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'this_year' => [now()->startOfYear(), now()->endOfYear()],
            'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            default => [now()->subDays(30), now()],
        };
    }

    public function render()
    {
        return view('livewire.admin.system-metrics');
    }
}
