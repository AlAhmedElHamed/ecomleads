<?php

namespace App\Providers;

use App\Services\RoleRedirectService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Get the path to redirect after authentication based on user's role.
     */
    public static function redirectTo(): string
    {
        return app(RoleRedirectService::class)->getRedirectRoute();
    }

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Load API routes from the routes/api directory.
     */
    protected function loadApiRoutes(): void
    {
        $apiRoutesPath = base_path('routes/api');
        
        if (is_dir($apiRoutesPath)) {
            collect(\File::files($apiRoutesPath))
                ->filter(fn ($file) => $file->getExtension() === 'php')
                ->each(fn ($file) => require $file->getPathname());
        }
    }
}
