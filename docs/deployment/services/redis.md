# Redis Configuration Guide

## Installation & Setup

### 1. Server Installation
```bash
# Install Redis
apt update
apt install redis-server

# Edit Redis configuration
nano /etc/redis/redis.conf

# Key configurations:
bind 127.0.0.1
port 6379
maxmemory 256mb
maxmemory-policy allkeys-lru
appendonly yes
requirepass your_strong_password
```

### 2. Laravel Configuration
```php
// .env
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your_strong_password
REDIS_PORT=6379
REDIS_CLIENT=phpredis

// config/database.php
'redis' => [
    'client' => env('REDIS_CLIENT', 'phpredis'),
    
    'options' => [
        'cluster' => env('REDIS_CLUSTER', 'redis'),
        'prefix' => env('REDIS_PREFIX', 'ecomleads_database_'),
    ],
    
    'default' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_DB', '0'),
    ],
    
    'cache' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_CACHE_DB', '1'),
    ],
    
    'queue' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_QUEUE_DB', '2'),
    ],
    
    'session' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_SESSION_DB', '3'),
    ],
],
```

## Cache Configuration

### 1. Cache Setup
```php
// config/cache.php
'default' => env('CACHE_DRIVER', 'redis'),

'stores' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
    ],
],

'prefix' => env('CACHE_PREFIX', 'ecomleads_cache'),
```

### 2. Cache Implementation
```php
// app/Services/CacheService.php
class CacheService
{
    public function rememberKey(string $key, $data, $ttl = 3600)
    {
        return Cache::tags(['ecomleads'])
            ->remember($key, $ttl, function () use ($data) {
                return is_callable($data) ? $data() : $data;
            });
    }

    public function invalidateTag(string $tag)
    {
        Cache::tags([$tag])->flush();
    }

    public function getStats(): array
    {
        return [
            'hits' => Redis::info()['keyspace_hits'],
            'misses' => Redis::info()['keyspace_misses'],
            'memory' => Redis::info()['used_memory_human'],
            'connected_clients' => Redis::info()['connected_clients'],
        ];
    }
}
```

## Queue Configuration

### 1. Queue Setup
```php
// config/queue.php
'default' => env('QUEUE_CONNECTION', 'redis'),

'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'queue',
        'queue' => env('REDIS_QUEUE', 'default'),
        'retry_after' => 90,
        'block_for' => null,
        'after_commit' => false,
    ],
],
```

### 2. Queue Worker
```bash
# Supervisor configuration
[program:ecomleads-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/log/ecomleads-worker.log
```

## Session Configuration

### 1. Session Setup
```php
// config/session.php
'driver' => env('SESSION_DRIVER', 'redis'),

'connection' => 'session',

'lifetime' => env('SESSION_LIFETIME', 120),

'expire_on_close' => false,

'encrypt' => true,

'secure' => env('SESSION_SECURE_COOKIE'),
```

### 2. Session Implementation
```php
// app/Services/SessionService.php
class SessionService
{
    public function getUserSessions(User $user): Collection
    {
        return Session::where('user_id', $user->id)
            ->orderBy('last_activity', 'desc')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'ip_address' => $session->ip_address,
                    'user_agent' => $session->user_agent,
                    'last_activity' => Carbon::createFromTimestamp($session->last_activity),
                ];
            });
    }

    public function invalidateOtherSessions(): bool
    {
        if (Auth::check()) {
            Session::where('user_id', Auth::id())
                ->where('id', '!=', Session::getId())
                ->delete();
            return true;
        }
        return false;
    }
}
```

## Monitoring & Maintenance

### 1. Health Checks
```php
// app/Services/Redis/HealthCheckService.php
class HealthCheckService
{
    public function check(): array
    {
        try {
            $ping = Redis::ping();
            $info = Redis::info();
            
            return [
                'status' => 'healthy',
                'ping' => $ping === 'PONG',
                'memory_usage' => [
                    'used' => $info['used_memory_human'],
                    'peak' => $info['used_memory_peak_human'],
                ],
                'clients' => [
                    'connected' => $info['connected_clients'],
                    'blocked' => $info['blocked_clients'],
                ],
                'stats' => [
                    'keys' => $this->getKeysCount(),
                    'ops_per_sec' => $info['instantaneous_ops_per_sec'],
                ],
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    protected function getKeysCount(): int
    {
        $keys = 0;
        foreach (Redis::info('keyspace') as $db => $stats) {
            if (preg_match('/keys=(\d+)/', $stats, $matches)) {
                $keys += (int) $matches[1];
            }
        }
        return $keys;
    }
}
```

### 2. Maintenance Tasks
```php
// app/Console/Commands/RedisMaintenanceCommand.php
class RedisMaintenanceCommand extends Command
{
    protected $signature = 'redis:maintenance';

    public function handle()
    {
        // Clean expired keys
        $this->cleanExpiredKeys();
        
        // Compact memory if fragmentation is high
        $this->optimizeMemory();
        
        // Backup if needed
        $this->backupIfNeeded();
    }

    protected function cleanExpiredKeys()
    {
        Redis::command('SCAN', [0, 'MATCH', '*', 'COUNT', 1000], function ($keys) {
            foreach ($keys as $key) {
                if (Redis::ttl($key) < 0) {
                    Redis::del($key);
                }
            }
        });
    }

    protected function optimizeMemory()
    {
        $info = Redis::info('memory');
        $fragmentation = $info['mem_fragmentation_ratio'];
        
        if ($fragmentation > 1.5) {
            Redis::command('MEMORY PURGE');
        }
    }
}
```

## Error Handling

### 1. Redis Exception Handler
```php
// app/Exceptions/RedisException.php
class RedisException extends Exception
{
    public static function connectionFailed($message): self
    {
        Log::error('Redis Connection Failed', ['message' => $message]);
        return new self("Failed to connect to Redis: {$message}");
    }

    public static function commandFailed($command, $message): self
    {
        Log::error('Redis Command Failed', [
            'command' => $command,
            'message' => $message,
        ]);
        return new self("Redis command '{$command}' failed: {$message}");
    }
}
```

### 2. Fallback Handling
```php
// app/Services/Redis/FallbackService.php
class FallbackService
{
    public function handleFailure($exception)
    {
        // Log the failure
        Log::error('Redis Failure', [
            'exception' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        // Notify admin
        Notification::route('mail', config('admin.email'))
            ->notify(new RedisFailureNotification($exception));

        // Switch to alternative cache driver
        Config::set('cache.default', 'file');

        // Return fallback data
        return $this->getFallbackData();
    }
}
```
