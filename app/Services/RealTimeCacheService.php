<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Database\Eloquent\Model;

class RealTimeCacheService
{
    private const CACHE_TTL = 300; // 5 minutes
    private const LOCK_TTL = 10; // 10 seconds

    public function getOrSet(string $key, callable $callback)
    {
        // Try to get from cache first
        $value = Cache::get($key);
        if ($value !== null) {
            return $value;
        }

        // Try to acquire lock to prevent cache stampede
        $lock = Cache::lock("lock_{$key}", self::LOCK_TTL);
        
        try {
            if ($lock->get()) {
                // Check cache again in case another process has already set it
                $value = Cache::get($key);
                if ($value !== null) {
                    return $value;
                }

                // Generate and cache the value
                $value = $callback();
                Cache::put($key, $value, self::CACHE_TTL);
                return $value;
            }

            // If we couldn't get the lock, wait and try to get from cache
            sleep(1);
            return Cache::get($key) ?? $callback();
        } finally {
            optional($lock)->release();
        }
    }

    public function invalidate(string $key): void
    {
        Cache::forget($key);
    }

    public function setRealTimeValue(string $channel, $value): void
    {
        Redis::publish($channel, json_encode($value));
    }

    public function subscribeToChannel(string $channel, callable $callback): void
    {
        Redis::subscribe([$channel], function ($message) use ($callback) {
            $callback(json_decode($message, true));
        });
    }

    public function cacheModel(Model $model, string $key = null): void
    {
        $key = $key ?? $this->getModelCacheKey($model);
        Cache::put($key, $model, self::CACHE_TTL);
    }

    public function getCachedModel(string $modelClass, $id, string $key = null): ?Model
    {
        $key = $key ?? $this->getModelCacheKey($modelClass, $id);
        return Cache::get($key);
    }

    private function getModelCacheKey($model, $id = null): string
    {
        if ($model instanceof Model) {
            return sprintf(
                '%s_%s',
                strtolower(class_basename($model)),
                $model->getKey()
            );
        }

        return sprintf(
            '%s_%s',
            strtolower(class_basename($model)),
            $id
        );
    }
}
