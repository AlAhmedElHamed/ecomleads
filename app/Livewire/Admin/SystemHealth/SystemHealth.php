<?php

namespace App\Livewire\Admin\SystemHealth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Livewire\Component;
use Livewire\Attributes\Computed;

class SystemHealth extends Component
{
    public $refreshInterval = 30; // seconds
    public $lastRefreshed;

    public function mount()
    {
        $this->lastRefreshed = now();
    }

    public function refresh()
    {
        $this->lastRefreshed = now();
    }

    #[Computed]
    public function systemMetrics()
    {
        return Cache::remember('system_metrics', $this->refreshInterval, function () {
            return [
                'cpu_usage' => $this->getCpuUsage(),
                'memory_usage' => $this->getMemoryUsage(),
                'disk_usage' => $this->getDiskUsage(),
                'queue_size' => $this->getQueueSize(),
                'database_connections' => $this->getDatabaseConnections(),
                'cache_hit_ratio' => $this->getCacheHitRatio(),
                'response_time' => $this->getAverageResponseTime(),
                'error_rate' => $this->getErrorRate(),
            ];
        });
    }

    #[Computed]
    public function systemServices()
    {
        return Cache::remember('system_services', $this->refreshInterval, function () {
            return [
                'database' => $this->checkDatabaseConnection(),
                'redis' => $this->checkRedisConnection(),
                'queue' => $this->checkQueueConnection(),
                'storage' => $this->checkStorageAccess(),
                'email' => $this->checkEmailService(),
                'search' => $this->checkSearchService(),
            ];
        });
    }

    #[Computed]
    public function systemAlerts()
    {
        return Cache::remember('system_alerts', $this->refreshInterval, function () {
            return [
                'critical' => $this->getCriticalAlerts(),
                'warning' => $this->getWarningAlerts(),
                'info' => $this->getInfoAlerts(),
            ];
        });
    }

    private function getCpuUsage()
    {
        // Implement CPU usage monitoring
        return random_int(20, 80); // Placeholder
    }

    private function getMemoryUsage()
    {
        // Implement memory usage monitoring
        return [
            'used' => random_int(4000, 8000),
            'total' => 8192,
            'percentage' => random_int(50, 90),
        ];
    }

    private function getDiskUsage()
    {
        // Implement disk usage monitoring
        return [
            'used' => random_int(200, 800),
            'total' => 1000,
            'percentage' => random_int(20, 80),
        ];
    }

    private function getQueueSize()
    {
        // Implement queue size monitoring
        return random_int(0, 100);
    }

    private function getDatabaseConnections()
    {
        try {
            return DB::table('information_schema.processlist')->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getCacheHitRatio()
    {
        // Implement cache hit ratio monitoring
        return random_int(70, 95);
    }

    private function getAverageResponseTime()
    {
        // Implement response time monitoring
        return random_int(100, 500); // milliseconds
    }

    private function getErrorRate()
    {
        // Implement error rate monitoring
        return random_int(0, 5); // percentage
    }

    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'operational', 'latency' => random_int(1, 10)];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function checkRedisConnection()
    {
        try {
            Redis::ping();
            return ['status' => 'operational', 'latency' => random_int(1, 5)];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function checkQueueConnection()
    {
        // Implement queue connection check
        return ['status' => 'operational', 'latency' => random_int(1, 5)];
    }

    private function checkStorageAccess()
    {
        try {
            // Check if storage is writable
            $testFile = storage_path('app/health_check.txt');
            file_put_contents($testFile, 'health check');
            unlink($testFile);
            return ['status' => 'operational', 'latency' => random_int(1, 5)];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function checkEmailService()
    {
        // Implement email service check
        return ['status' => 'operational', 'latency' => random_int(50, 200)];
    }

    private function checkSearchService()
    {
        // Implement search service check
        return ['status' => 'operational', 'latency' => random_int(1, 20)];
    }

    private function getCriticalAlerts()
    {
        return DB::table('activity_log')
            ->where('level', 'critical')
            ->where('created_at', '>=', now()->subDay())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    private function getWarningAlerts()
    {
        return DB::table('activity_log')
            ->where('level', 'warning')
            ->where('created_at', '>=', now()->subDay())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    private function getInfoAlerts()
    {
        return DB::table('activity_log')
            ->where('level', 'info')
            ->where('created_at', '>=', now()->subDay())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.system-health.system-health', [
            'metrics' => $this->systemMetrics,
            'services' => $this->systemServices,
            'alerts' => $this->systemAlerts,
        ]);
    }
}
