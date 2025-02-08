# Performance Optimization Guide

## Database Optimization

### Query Optimization
```php
// Bad: N+1 Problem
$users = User::all();
foreach ($users as $user) {
    echo $user->profile->name;
}

// Good: Eager Loading
$users = User::with('profile')->get();
foreach ($users as $user) {
    echo $user->profile->name;
}

// Better: Select Specific Columns
$users = User::with('profile:id,user_id,name')->select('id', 'email')->get();
```

### Indexing Strategy
```sql
-- Add indexes for frequently queried columns
ALTER TABLE users ADD INDEX idx_email (email);
ALTER TABLE leads ADD INDEX idx_status (status);
ALTER TABLE campaigns ADD INDEX idx_date (created_at);

-- Composite indexes for common queries
ALTER TABLE leads ADD INDEX idx_status_date (status, created_at);
```

## Caching Implementation

### Redis Caching
```php
// Cache configuration
// config/cache.php
'redis' => [
    'driver' => 'redis',
    'connection' => 'cache',
    'lock_connection' => 'default',
],

// Implementation
class CampaignService
{
    public function getCampaignStats($id)
    {
        return Cache::remember("campaign.{$id}.stats", 3600, function () use ($id) {
            return Campaign::find($id)->calculateStats();
        });
    }
}
```

### Query Caching
```php
// Model caching
class User extends Model
{
    public function cachedPosts()
    {
        return Cache::remember(
            "user.{$this->id}.posts", 
            3600, 
            fn() => $this->posts()->get()
        );
    }
}
```

## Queue Optimization

### Job Configuration
```php
// config/queue.php
'redis' => [
    'driver' => 'redis',
    'connection' => 'default',
    'queue' => env('REDIS_QUEUE', 'default'),
    'retry_after' => 90,
    'block_for' => null,
],

// Job implementation
class ProcessCampaignReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public $timeout = 120;
    public $tries = 3;
    
    public function handle()
    {
        // Process report
    }
}
```

## Asset Optimization

### JavaScript Bundling
```javascript
// vite.config.js
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    build: {
        chunkSizeWarningLimit: 1000,
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['chart.js', 'alpinejs'],
                }
            }
        }
    }
});
```

### Image Optimization
```php
// config/media-library.php
'image_optimizers' => [
    Spatie\ImageOptimizer\Optimizers\Jpegoptim::class => [
        '--strip-all',
        '--all-progressive',
    ],
    Spatie\ImageOptimizer\Optimizers\Pngquant::class => [
        '--force',
    ],
],
```

## Monitoring Tools

### Telescope Configuration
```php
// config/telescope.php
return [
    'enabled' => env('TELESCOPE_ENABLED', true),
    
    'storage' => [
        'database' => [
            'connection' => env('DB_CONNECTION', 'mysql'),
            'chunk' => 1000,
        ],
    ],
    
    'entries' => [
        'slow_queries' => [
            'enabled' => true,
            'threshold' => 100,
        ],
    ],
];
```

### Health Checks
```php
// app/Console/Commands/HealthCheck.php
class HealthCheck extends Command
{
    protected $signature = 'health:check';
    
    public function handle()
    {
        $checks = [
            $this->checkDatabase(),
            $this->checkRedis(),
            $this->checkQueue(),
            $this->checkStorage(),
        ];
        
        return collect($checks)->every(fn($check) => $check);
    }
}
```

## Memory Management

### Chunk Processing
```php
// Process large datasets
User::chunk(1000, function ($users) {
    foreach ($users as $user) {
        ProcessUser::dispatch($user);
    }
});

// Using lazy loading for large collections
$users = User::cursor()->each(function ($user) {
    ProcessUser::dispatch($user);
});
```

## Performance Monitoring

### Custom Middleware
```php
// app/Http/Middleware/PerformanceMonitor.php
class PerformanceMonitor
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);
        
        $response = $next($request);
        
        $duration = microtime(true) - $start;
        
        if ($duration > 1.0) {
            Log::warning("Slow request: {$request->url()} took {$duration}s");
        }
        
        return $response;
    }
}
```
