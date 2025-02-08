<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RedisServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Configure Redis connection pools and events
        Redis::enableEvents();
        
        // Set up Redis event listeners
        Redis::listen(function ($event) {
            if ($event->command === 'pipeline' || $event->command === 'transaction') {
                Log::debug('Redis Command', [
                    'command' => $event->command,
                    'time' => $event->time,
                ]);
            }
        });
        
        // Configure Redis for different use cases
        $this->configureSessionHandling();
        $this->configureCaching();
        $this->configureQueueing();
        $this->configureLocking();
        $this->configureRateLimiting();
    }

    protected function configureSessionHandling()
    {
        // Configure session handling with Redis
        config(['session.driver' => 'redis']);
        config(['session.connection' => 'session']);
        config(['session.lifetime' => env('SESSION_LIFETIME', 120)]);
        
        // Add session-specific Redis connection with optimized settings
        config(['database.redis.session' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_SESSION_DB', '2'),
            'read_write_timeout' => 60,
            'persistent' => true,
            'retry_interval' => 100,
            'retry_limit' => 3,
            'timeout' => 0.5,
        ]]);
    }

    protected function configureCaching()
    {
        // Set Redis as default cache
        config(['cache.default' => 'redis']);
        
        // Configure cache prefix and tags
        config(['cache.prefix' => env('CACHE_PREFIX', 'ecomleads_cache')]);
        
        // Configure cache TTLs with optimized values
        $cacheTTLs = [
            'campaigns' => [
                'list' => 3600,      // 1 hour
                'detail' => 1800,    // 30 minutes
                'stats' => 300,      // 5 minutes
            ],
            'leads' => [
                'list' => 1800,      // 30 minutes
                'detail' => 900,     // 15 minutes
                'stats' => 300,      // 5 minutes
            ],
            'analytics' => [
                'dashboard' => 300,   // 5 minutes
                'reports' => 1800,    // 30 minutes
                'realtime' => 60,    // 1 minute
            ],
            'user' => [
                'preferences' => 86400,  // 24 hours
                'permissions' => 3600,   // 1 hour
            ],
        ];

        foreach ($cacheTTLs as $tag => $items) {
            foreach ($items as $key => $ttl) {
                Cache::tags([$tag, $key])->setDefaultCacheTime($ttl);
            }
        }

        // Configure cache connection with optimized settings
        config(['database.redis.cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'persistent' => true,
            'read_timeout' => 1,
            'retry_interval' => 100,
            'retry_limit' => 3,
            'timeout' => 0.5,
        ]]);
    }

    protected function configureQueueing()
    {
        // Configure Redis for queue handling
        config(['queue.default' => 'redis']);
        
        // Configure queue settings
        config(['queue.connections.redis.retry_after' => 90]);
        config(['queue.connections.redis.block_for' => null]);
        
        // Add queue-specific Redis connection with optimized settings
        config(['database.redis.queue' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_QUEUE_DB', '3'),
            'persistent' => true,
            'read_write_timeout' => 60,
            'retry_interval' => 100,
            'retry_limit' => 3,
            'timeout' => 0.5,
        ]]);
    }

    protected function configureLocking()
    {
        // Configure Redis for distributed locking
        config(['cache.stores.redis.lock_connection' => 'default']);
        config(['cache.stores.redis.lock_timeout' => 30]);
        
        // Configure lock retry settings
        config(['cache.stores.redis.retry_interval' => 250]);
        config(['cache.stores.redis.retry_times' => 3]);
    }

    protected function configureRateLimiting()
    {
        // Configure Redis for rate limiting
        config(['cache.stores.redis.limiter_connection' => 'default']);
        
        // Configure rate limiting settings
        config(['cache.stores.redis.limiter_timeout' => 3]);
        config(['cache.stores.redis.limiter_precision' => 1000]);
    }
}
