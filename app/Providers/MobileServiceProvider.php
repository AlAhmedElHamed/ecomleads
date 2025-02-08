<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Jenssegers\Agent\Agent;

class MobileServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('mobile.detector', function () {
            return new Agent();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share mobile detection with all views
        View::composer('*', function ($view) {
            $agent = app('mobile.detector');
            $view->with('isMobile', $agent->isMobile());
            $view->with('isTablet', $agent->isTablet());
            $view->with('isDesktop', $agent->isDesktop());
        });

        // Share mobile-specific data with mobile dashboard
        View::composer('mobile.dashboard', function ($view) {
            $view->with([
                'totalLeads' => \App\Models\Lead::count(),
                'totalRevenue' => \App\Models\Lead::sum('revenue'),
                'leadsTrend' => $this->calculateLeadsTrend(),
                'revenueTrend' => $this->calculateRevenueTrend(),
                'recentLeads' => \App\Models\Lead::latest()->take(5)->get(),
                'activeCampaigns' => \App\Models\Campaign::where('status', 'Active')->take(5)->get(),
            ]);
        });
    }

    /**
     * Calculate the trend in leads compared to last month.
     */
    private function calculateLeadsTrend(): float
    {
        $currentMonth = \App\Models\Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $lastMonth = \App\Models\Lead::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        if ($lastMonth === 0) {
            return $currentMonth > 0 ? 100 : 0;
        }

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 2);
    }

    /**
     * Calculate the trend in revenue compared to last month.
     */
    private function calculateRevenueTrend(): float
    {
        $currentMonth = \App\Models\Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('revenue');

        $lastMonth = \App\Models\Lead::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('revenue');

        if ($lastMonth === 0) {
            return $currentMonth > 0 ? 100 : 0;
        }

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 2);
    }
}
