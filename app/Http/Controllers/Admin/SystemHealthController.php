<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class SystemHealthController extends Controller
{
    /**
     * Display the system health dashboard.
     */
    public function index()
    {
        return view('admin.system-health.index');
    }

    /**
     * Get system metrics.
     */
    public function metrics()
    {
        $metrics = [
            'cpu_usage' => $this->getCpuUsage(),
            'memory_usage' => $this->getMemoryUsage(),
            'disk_usage' => $this->getDiskUsage(),
            'queue_size' => $this->getQueueSize(),
            'cache_hit_ratio' => $this->getCacheHitRatio(),
            'database_connections' => $this->getDatabaseConnections(),
        ];

        return response()->json($metrics);
    }

    /**
     * Get system status.
     */
    public function status()
    {
        $services = [
            'database' => $this->checkDatabaseConnection(),
            'redis' => $this->checkRedisConnection(),
            'queue' => $this->checkQueueConnection(),
            'storage' => $this->checkStorageAccess(),
        ];

        return response()->json([
            'status' => !in_array(false, $services) ? 'healthy' : 'unhealthy',
            'services' => $services,
            'last_checked' => now(),
        ]);
    }

    /**
     * Get system alerts.
     */
    public function alerts()
    {
        $alerts = Cache::remember('system_health_alerts', 60, function () {
            return DB::table('activity_log')
                ->where('log_name', 'system')
                ->where('description', 'like', 'alert%')
                ->latest()
                ->take(10)
                ->get();
        });

        return response()->json($alerts);
    }

    /**
     * Clear system cache.
     */
    public function clearCache()
    {
        Cache::flush();
        
        return back()->with('success', 'System cache cleared successfully.');
    }

    /**
     * Get CPU usage.
     */
    protected function getCpuUsage()
    {
        // Implementation depends on the server environment
        return sys_getloadavg()[0];
    }

    /**
     * Get memory usage.
     */
    protected function getMemoryUsage()
    {
        $memInfo = @file_get_contents('/proc/meminfo');
        if ($memInfo === false) {
            return 0;
        }

        preg_match('/MemTotal:\s*(\d+)/', $memInfo, $matches);
        $total = isset($matches[1]) ? $matches[1] : 0;

        preg_match('/MemAvailable:\s*(\d+)/', $memInfo, $matches);
        $available = isset($matches[1]) ? $matches[1] : 0;

        return $total > 0 ? round(($total - $available) / $total * 100, 2) : 0;
    }

    /**
     * Get disk usage.
     */
    protected function getDiskUsage()
    {
        $path = storage_path();
        return round((disk_total_space($path) - disk_free_space($path)) / disk_total_space($path) * 100, 2);
    }

    /**
     * Get queue size.
     */
    protected function getQueueSize()
    {
        return Redis::connection()->llen('queues:default');
    }

    /**
     * Get cache hit ratio.
     */
    protected function getCacheHitRatio()
    {
        $hits = Cache::get('cache_hits', 0);
        $misses = Cache::get('cache_misses', 0);
        $total = $hits + $misses;

        return $total > 0 ? round($hits / $total * 100, 2) : 0;
    }

    /**
     * Get database connections.
     */
    protected function getDatabaseConnections()
    {
        return DB::select("SHOW STATUS WHERE Variable_name = 'Threads_connected'")[0]->Value;
    }

    /**
     * Check database connection.
     */
    protected function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check Redis connection.
     */
    protected function checkRedisConnection()
    {
        try {
            Redis::connection()->ping();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check queue connection.
     */
    protected function checkQueueConnection()
    {
        try {
            Redis::connection()->ping();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check storage access.
     */
    protected function checkStorageAccess()
    {
        return is_writable(storage_path());
    }
}
