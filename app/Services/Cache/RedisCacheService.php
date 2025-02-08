<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RedisCacheService
{
    /**
     * Get an item from the cache, or store it if it doesn't exist.
     *
     * @param string $key
     * @param array $tags
     * @param \Closure $callback
     * @param int|null $ttl
     * @return mixed
     */
    public function remember(string $key, array $tags, \Closure $callback, ?int $ttl = null)
    {
        try {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return $callback();
        }
    }

    /**
     * Store an item in the cache.
     *
     * @param string $key
     * @param array $tags
     * @param mixed $value
     * @param int|null $ttl
     * @return bool
     */
    public function put(string $key, array $tags, $value, ?int $ttl = null): bool
    {
        try {
            return Cache::tags($tags)->put($key, $value, $ttl);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Remove an item from the cache.
     *
     * @param string $key
     * @param array $tags
     * @return bool
     */
    public function forget(string $key, array $tags): bool
    {
        try {
            return Cache::tags($tags)->forget($key);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Remove all items with the given tags.
     *
     * @param array $tags
     * @return bool
     */
    public function flushTags(array $tags): bool
    {
        try {
            return Cache::tags($tags)->flush();
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Increment a cached value.
     *
     * @param string $key
     * @param array $tags
     * @param int $value
     * @return int|bool
     */
    public function increment(string $key, array $tags, int $value = 1)
    {
        try {
            return Cache::tags($tags)->increment($key, $value);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Decrement a cached value.
     *
     * @param string $key
     * @param array $tags
     * @param int $value
     * @return int|bool
     */
    public function decrement(string $key, array $tags, int $value = 1)
    {
        try {
            return Cache::tags($tags)->decrement($key, $value);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get multiple items from the cache.
     *
     * @param array $keys
     * @param array $tags
     * @return array
     */
    public function many(array $keys, array $tags): array
    {
        try {
            return Cache::tags($tags)->many($keys);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Store multiple items in the cache.
     *
     * @param array $values
     * @param array $tags
     * @param int|null $ttl
     * @return bool
     */
    public function putMany(array $values, array $tags, ?int $ttl = null): bool
    {
        try {
            return Cache::tags($tags)->putMany($values, $ttl);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the remaining time in seconds for a cached item.
     *
     * @param string $key
     * @param array $tags
     * @return int|null
     */
    public function ttl(string $key, array $tags): ?int
    {
        try {
            return Cache::tags($tags)->getTimeToLive($key);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if an item exists in the cache.
     *
     * @param string $key
     * @param array $tags
     * @return bool
     */
    public function has(string $key, array $tags): bool
    {
        try {
            return Cache::tags($tags)->has($key);
        } catch (\Exception $e) {
            Log::error('Redis cache error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the cache key prefix.
     *
     * @return string
     */
    public function getPrefix(): string
    {
        return config('cache.prefix', '');
    }

    /**
     * Get cache statistics.
     *
     * @return array
     */
    public function getStats(): array
    {
        try {
            $info = Redis::connection()->info();
            return [
                'used_memory' => $info['used_memory_human'] ?? 'N/A',
                'connected_clients' => $info['connected_clients'] ?? 0,
                'uptime_in_seconds' => $info['uptime_in_seconds'] ?? 0,
                'total_commands_processed' => $info['total_commands_processed'] ?? 0,
                'hits' => $info['keyspace_hits'] ?? 0,
                'misses' => $info['keyspace_misses'] ?? 0,
            ];
        } catch (\Exception $e) {
            Log::error('Redis stats error: ' . $e->getMessage());
            return [];
        }
    }
}
