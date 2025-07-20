<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Performance\GetPerformanceMetricsRequest;
use App\Services\Performance\PerformanceMetricsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PerformanceMetricsController extends Controller
{
    private PerformanceMetricsService $metricsService;

    public function __construct(PerformanceMetricsService $metricsService)
    {
        $this->metricsService = $metricsService;
    }

    public function getROIMetrics(GetPerformanceMetricsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $metrics = $this->metricsService->getTeamROI($team, $request->validated());

        return response()->json($metrics);
    }

    public function getCampaignMetrics(GetPerformanceMetricsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $metrics = $this->metricsService->getCampaignPerformance($team, $request->validated());

        return response()->json($metrics);
    }

    public function getTeamMemberMetrics(GetPerformanceMetricsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $metrics = $this->metricsService->getTeamMemberPerformance($team, $request->validated());

        return response()->json($metrics);
    }

    public function getDashboardMetrics(GetPerformanceMetricsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        
        return response()->json([
            'roi' => $this->metricsService->getTeamROI($team, $request->validated()),
            'campaigns' => $this->metricsService->getCampaignPerformance($team, $request->validated()),
            'team_members' => $this->metricsService->getTeamMemberPerformance($team, $request->validated())
        ]);
    }
}
