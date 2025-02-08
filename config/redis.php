<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Redis Connection Settings
    |--------------------------------------------------------------------------
    |
    | Here you can configure the Redis connection settings for different purposes
    | like caching, session handling, queuing, and real-time features.
    |
    */

    'client' => env('REDIS_CLIENT', 'phpredis'),

    'options' => [
        'cluster' => env('REDIS_CLUSTER', 'redis'),
        'prefix' => env('REDIS_PREFIX', 'ecomleads:'),
        'serializer' => env('REDIS_SERIALIZER', 'igbinary'),
        'compression' => env('REDIS_COMPRESSION', true),
        'retry_interval' => 100,
        'read_timeout' => 60,
        'persistent' => true,
    ],

    'connections' => [
        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'read_write_timeout' => 60,
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'read_write_timeout' => 60,
            'compression_level' => 6,
        ],

        'session' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_SESSION_DB', '2'),
            'read_write_timeout' => 60,
            'persistent' => true,
        ],

        'queue' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_QUEUE_DB', '3'),
            'read_write_timeout' => 60,
            'retry_after' => 90,
            'block_for' => 5,
        ],

        'broadcasting' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_BROADCAST_DB', '4'),
            'read_write_timeout' => 60,
        ],

        'locks' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_LOCKS_DB', '5'),
            'read_write_timeout' => 60,
            'retry_after' => 30,
            'block_for' => 5,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Cache Tags Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure the default TTL for different cache tag groups.
    | These settings will be used by the RedisServiceProvider.
    |
    */

    'cache_tags' => [
        'campaigns' => [
            'ttl' => 3600,        // 1 hour
            'prefix' => 'camp',
        ],
        'leads' => [
            'ttl' => 1800,        // 30 minutes
            'prefix' => 'lead',
        ],
        'analytics' => [
            'ttl' => 300,         // 5 minutes
            'prefix' => 'anl',
        ],
        'user_preferences' => [
            'ttl' => 86400,       // 24 hours
            'prefix' => 'upref',
        ],
        'api_responses' => [
            'ttl' => 60,          // 1 minute
            'prefix' => 'api',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting settings for different types of operations.
    |
    */

    'rate_limiting' => [
        'api' => [
            'max_attempts' => 60,
            'decay_minutes' => 1,
        ],
        'login' => [
            'max_attempts' => 5,
            'decay_minutes' => 15,
        ],
        'password_reset' => [
            'max_attempts' => 3,
            'decay_minutes' => 60,
        ],
    ],
];
