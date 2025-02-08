# Troubleshooting Guide

## Common Issues

### Authentication Issues
```php
// app/Exceptions/AuthenticationException.php
class AuthenticationException extends Exception
{
    public static function invalidCredentials(): self
    {
        return new self('Invalid email or password. Please check your credentials and try again.');
    }

    public static function accountLocked(): self
    {
        return new self('Your account has been locked due to multiple failed login attempts. Please reset your password or contact support.');
    }

    public static function tokenExpired(): self
    {
        return new self('Your session has expired. Please log in again.');
    }
}
```

### API Connection Issues
```php
// app/Services/ApiDiagnosticService.php
class ApiDiagnosticService
{
    public function diagnoseConnection(): array
    {
        $results = [];

        // Check API endpoint availability
        try {
            $response = Http::timeout(5)->get(config('services.api.endpoint'));
            $results['endpoint'] = [
                'status' => 'success',
                'latency' => $response->handlerStats()['total_time'] ?? null,
            ];
        } catch (Exception $e) {
            $results['endpoint'] = [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }

        // Check authentication
        try {
            $token = $this->getAuthToken();
            $results['auth'] = [
                'status' => 'success',
                'token_valid' => true,
            ];
        } catch (Exception $e) {
            $results['auth'] = [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }

        return $results;
    }
}
```

### Database Connection Issues
```php
// app/Services/DatabaseDiagnosticService.php
class DatabaseDiagnosticService
{
    public function checkConnection(): array
    {
        try {
            $start = microtime(true);
            DB::connection()->getPdo();
            $end = microtime(true);

            return [
                'status' => 'connected',
                'latency' => round(($end - $start) * 1000, 2) . 'ms',
                'database' => DB::connection()->getDatabaseName(),
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'solution' => $this->getSuggestedSolution($e),
            ];
        }
    }

    private function getSuggestedSolution(Exception $e): string
    {
        $solutions = [
            'SQLSTATE[HY000] [2002]' => 'Check if MySQL service is running and the host is correct',
            'SQLSTATE[28000]' => 'Verify database credentials in .env file',
            'SQLSTATE[42000]' => 'Ensure database exists and user has proper permissions',
        ];

        foreach ($solutions as $pattern => $solution) {
            if (str_contains($e->getMessage(), $pattern)) {
                return $solution;
            }
        }

        return 'Contact system administrator for assistance';
    }
}
```

### Integration Issues
```php
// app/Services/IntegrationDiagnosticService.php
class IntegrationDiagnosticService
{
    private $integrations = [
        'salesforce' => SalesforceHealthCheck::class,
        'stripe' => StripeHealthCheck::class,
        'mailchimp' => MailchimpHealthCheck::class,
    ];

    public function checkIntegrations(): array
    {
        $results = [];

        foreach ($this->integrations as $name => $checker) {
            try {
                $results[$name] = (new $checker)->check();
            } catch (Exception $e) {
                $results[$name] = [
                    'status' => 'error',
                    'message' => $e->getMessage(),
                    'timestamp' => now(),
                ];
            }
        }

        return $results;
    }
}
```

## System Health Checks

### Performance Monitoring
```php
// app/Services/PerformanceMonitoringService.php
class PerformanceMonitoringService
{
    public function getSystemMetrics(): array
    {
        return [
            'memory' => $this->getMemoryUsage(),
            'cpu' => $this->getCpuUsage(),
            'disk' => $this->getDiskUsage(),
            'queue' => $this->getQueueMetrics(),
        ];
    }

    private function getMemoryUsage(): array
    {
        $memoryLimit = ini_get('memory_limit');
        $memoryUsage = memory_get_usage(true);
        
        return [
            'usage' => $this->formatBytes($memoryUsage),
            'limit' => $memoryLimit,
            'percentage' => ($memoryUsage / $this->getMemoryLimitInBytes($memoryLimit)) * 100,
        ];
    }

    private function getQueueMetrics(): array
    {
        return [
            'failed_jobs' => DB::table('failed_jobs')->count(),
            'pending_jobs' => Queue::size(),
            'delayed_jobs' => Queue::later()->count(),
        ];
    }
}
```

### Error Logging
```php
// app/Services/ErrorLogService.php
class ErrorLogService
{
    public function getRecentErrors($limit = 100): Collection
    {
        return Log::query()
            ->where('level', 'error')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                return [
                    'message' => $log->message,
                    'context' => $log->context,
                    'timestamp' => $log->created_at,
                    'trace' => $this->formatTrace($log->context['exception'] ?? null),
                ];
            });
    }

    private function formatTrace($exception): ?array
    {
        if (!$exception) {
            return null;
        }

        return collect($exception->getTrace())
            ->map(function ($trace) {
                return [
                    'file' => $trace['file'] ?? null,
                    'line' => $trace['line'] ?? null,
                    'function' => $trace['function'] ?? null,
                    'class' => $trace['class'] ?? null,
                ];
            })
            ->take(10)
            ->toArray();
    }
}
```

## Recovery Procedures

### Data Recovery
```php
// app/Services/DataRecoveryService.php
class DataRecoveryService
{
    public function recoverDeletedData(string $model, $id)
    {
        try {
            $modelClass = "App\\Models\\$model";
            $record = $modelClass::withTrashed()->findOrFail($id);
            
            if (!$record->trashed()) {
                throw new Exception("Record is not deleted");
            }

            DB::beginTransaction();
            
            $record->restore();
            
            // Restore related records if necessary
            if (method_exists($record, 'restoreRelated')) {
                $record->restoreRelated();
            }

            DB::commit();

            Log::info("Successfully recovered {$model} #{$id}");
            
            return $record;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Failed to recover {$model} #{$id}: " . $e->getMessage());
            throw $e;
        }
    }
}
```

### System Recovery
```php
// app/Services/SystemRecoveryService.php
class SystemRecoveryService
{
    public function performRecovery(): array
    {
        $steps = [
            'cache' => fn() => $this->clearCache(),
            'sessions' => fn() => $this->clearSessions(),
            'failed_jobs' => fn() => $this->retryFailedJobs(),
            'locks' => fn() => $this->clearLocks(),
        ];

        $results = [];

        foreach ($steps as $step => $action) {
            try {
                $results[$step] = [
                    'status' => 'success',
                    'result' => $action(),
                ];
            } catch (Exception $e) {
                $results[$step] = [
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    private function clearCache()
    {
        Cache::flush();
        Artisan::call('cache:clear');
        return true;
    }

    private function retryFailedJobs()
    {
        return Artisan::call('queue:retry all');
    }
}
```
