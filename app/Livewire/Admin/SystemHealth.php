<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;

class SystemHealth extends Component
{
    public $metrics = [];
    public $lastUpdated;
    public $refreshInterval = 30;
    public $systemAlerts = [];

    public function mount()
    {
        $this->updateMetrics();
        $this->getSystemAlerts();
    }

    public function updateMetrics()
    {
        $this->metrics = [
            'database' => [
                'status' => $this->checkDatabaseConnection()['status'],
                'message' => $this->checkDatabaseConnection()['message'],
                'icon' => 'database',
            ],
            'cache' => [
                'status' => $this->checkCacheConnection()['status'],
                'message' => $this->checkCacheConnection()['message'],
                'icon' => 'lightning-bolt',
            ],
            'redis' => [
                'status' => $this->checkRedisConnection()['status'],
                'message' => $this->checkRedisConnection()['message'],
                'icon' => 'cloud',
            ],
            'storage' => [
                'status' => $this->checkStorageHealth()['status'],
                'message' => $this->checkStorageHealth()['message'],
                'details' => $this->checkStorageHealth()['details'] ?? null,
                'icon' => 'folder',
            ],
            'queue' => [
                'status' => $this->checkQueueHealth()['status'],
                'message' => $this->checkQueueHealth()['message'],
                'failed_count' => $this->checkQueueHealth()['failed_count'] ?? 0,
                'icon' => 'queue-list',
            ],
            'memory' => [
                'status' => $this->checkMemoryUsage()['status'],
                'message' => $this->checkMemoryUsage()['message'],
                'details' => $this->checkMemoryUsage()['details'] ?? null,
                'icon' => 'cpu-chip',
            ],
        ];
        
        $this->lastUpdated = now()->format('Y-m-d H:i:s');
        $this->dispatch('metrics-updated');
    }

    private function checkMemoryUsage()
    {
        try {
            // For macOS, use system_profiler
            $cmd = "system_profiler SPHardwareDataType | grep 'Memory:'";
            $totalMemory = shell_exec($cmd);
            preg_match('/Memory: (\d+) GB/', $totalMemory, $matches);
            $totalGB = isset($matches[1]) ? (int)$matches[1] : 16; // Default to 16GB if not found
            
            // Get used memory using vm_stat
            $vm_stat = shell_exec('vm_stat');
            preg_match('/Pages free:\s+(\d+)/', $vm_stat, $matches);
            $freePages = isset($matches[1]) ? (int)$matches[1] : 0;
            
            $pageSize = 4096; // Default page size on macOS
            $totalBytes = $totalGB * 1024 * 1024 * 1024;
            $freeBytes = $freePages * $pageSize;
            $usedBytes = $totalBytes - $freeBytes;
            
            $usedPercentage = ($usedBytes / $totalBytes) * 100;
            
            return [
                'status' => $usedPercentage > 90 ? 'critical' : ($usedPercentage > 70 ? 'warning' : 'healthy'),
                'message' => sprintf('Memory usage: %.1f%%', $usedPercentage),
                'details' => [
                    'used' => $usedBytes,
                    'total' => $totalBytes,
                    'free' => $freeBytes
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unknown',
                'message' => 'Unable to get memory usage information: ' . $e->getMessage()
            ];
        }
    }

    public function getSystemAlerts()
    {
        $this->systemAlerts = Cache::remember('system_alerts', 60, function () {
            return DB::table('activity_log')
                ->where('log_name', 'system')
                ->where('created_at', '>=', now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($alert) {
                    $properties = json_decode($alert->properties, true);
                    return [
                        'level' => $properties['level'] ?? 'info',
                        'message' => $properties['message'] ?? $alert->description,
                        'timestamp' => Carbon::parse($alert->created_at)
                    ];
                })
                ->toArray();
        });
    }

    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            
            // Get database size for MySQL
            $dbName = DB::connection()->getDatabaseName();
            $result = DB::select("
                SELECT 
                    SUM(data_length + index_length) as size
                FROM information_schema.TABLES 
                WHERE table_schema = ?
                GROUP BY table_schema
            ", [$dbName]);
            
            $dbSize = $result[0]->size ?? 0;
            
            return [
                'status' => 'healthy',
                'message' => 'Database connection successful',
                'details' => [
                    'used' => $dbSize,
                    'total' => $dbSize // For database, we only show total size
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }
    }

    private function checkCacheConnection()
    {
        try {
            Cache::put('health_check', true, 10);
            $hitRatio = Cache::get('cache_hit_ratio', 0);
            return [
                'status' => 'healthy',
                'message' => sprintf('Cache hit ratio: %.1f%%', $hitRatio),
                'details' => [
                    'hit_ratio' => $hitRatio
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Cache system error: ' . $e->getMessage()
            ];
        }
    }

    private function checkRedisConnection()
    {
        try {
            Redis::ping();
            $info = Redis::info();
            $memoryUsed = $info['used_memory'];
            $maxMemory = $info['maxmemory'] ?: PHP_INT_MAX;
            $usedPercentage = ($memoryUsed / $maxMemory) * 100;

            return [
                'status' => $usedPercentage > 90 ? 'warning' : 'healthy',
                'message' => sprintf('Redis memory usage: %.1f%%', $usedPercentage),
                'details' => [
                    'used' => format_bytes($memoryUsed),
                    'total' => format_bytes($maxMemory)
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Redis connection failed: ' . $e->getMessage()
            ];
        }
    }

    private function checkStorageHealth()
    {
        try {
            $disk = 'local';
            $free = disk_free_space(storage_path());
            $total = disk_total_space(storage_path());
            $used = $total - $free;
            $usedPercentage = ($used / $total) * 100;

            return [
                'status' => $usedPercentage > 90 ? 'warning' : 'healthy',
                'message' => sprintf('Storage usage: %.1f%%', $usedPercentage),
                'details' => [
                    'free' => format_bytes($free),
                    'total' => format_bytes($total),
                    'used' => format_bytes($used)
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Storage check failed: ' . $e->getMessage()
            ];
        }
    }

    private function checkQueueHealth()
    {
        try {
            $failedJobs = DB::table('failed_jobs')->count();
            $pendingJobs = DB::table('jobs')->count();
            
            return [
                'status' => $failedJobs > 0 ? 'warning' : 'healthy',
                'message' => $failedJobs > 0 
                    ? "Found {$failedJobs} failed jobs" 
                    : ($pendingJobs > 0 ? "{$pendingJobs} jobs pending" : 'Queue system operational'),
                'details' => [
                    'failed' => $failedJobs,
                    'pending' => $pendingJobs
                ]
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Queue check failed: ' . $e->getMessage()
            ];
        }
    }

    public function render()
    {
        return view('livewire.admin.system-health');
    }
}
