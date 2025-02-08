<?php

namespace App\Providers;

use App\Services\LocalizationService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class LocalizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LocalizationService::class, function ($app) {
            return new LocalizationService();
        });
    }

    public function boot(): void
    {
        // Register custom Blade directives for localization
        Blade::directive('number', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatNumber($expression); ?>";
        });

        Blade::directive('currency', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatCurrency($expression); ?>";
        });

        Blade::directive('percent', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatPercent($expression); ?>";
        });

        Blade::directive('localDate', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatDate($expression); ?>";
        });

        Blade::directive('localTime', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatTime($expression); ?>";
        });

        Blade::directive('dateRange', function ($expression) {
            return "<?php echo app(App\Services\LocalizationService::class)->formatDateRange($expression); ?>";
        });

        Blade::directive('greeting', function () {
            return "<?php echo app(App\Services\LocalizationService::class)->getTimeGreeting(); ?>";
        });
    }
}
