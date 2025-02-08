<?php

use App\Http\Controllers\Analytics\LeadAnalyticsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('analytics')->group(function () {
        // Lead quality analytics routes
        Route::prefix('leads')->group(function () {
            Route::get('/quality-metrics', [LeadAnalyticsController::class, 'getQualityMetrics']);
            Route::get('/quality-trends', [LeadAnalyticsController::class, 'getQualityTrends']);
            Route::get('/top-rules', [LeadAnalyticsController::class, 'getTopPerformingRules']);
            Route::get('/campaign-comparison', [LeadAnalyticsController::class, 'getCampaignComparison']);
            Route::get('/insights', [LeadAnalyticsController::class, 'getQualityInsights']);
            Route::post('/export', [LeadAnalyticsController::class, 'exportAnalytics']);
        });
    });
});
