<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Team;
use App\Services\Report\ReportingService;
use App\Http\Requests\Report\StoreReportRequest;
use App\Http\Requests\Report\UpdateReportRequest;
use App\Http\Requests\Report\GenerateReportRequest;
use App\Http\Requests\Report\ScheduleReportRequest;
use App\Jobs\GenerateScheduledReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    private ReportingService $reportService;

    public function __construct(ReportingService $reportService)
    {
        $this->reportService = $reportService;
        $this->middleware(['auth', 'verified', 'team']);
    }

    public function index(): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $reports = $this->reportService->getTeamReports($team);

            return response()->json([
                'message' => 'Reports retrieved successfully',
                'reports' => $reports
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve reports',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreReportRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $report = $this->reportService->createReport($team, $request->validated());

            return response()->json([
                'message' => 'Report created successfully',
                'report' => $report
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Report $report): JsonResponse
    {
        try {
            $this->authorize('view', $report);
            $reportDetails = $this->reportService->getReportDetails($report);

            return response()->json([
                'message' => 'Report details retrieved successfully',
                'report' => $reportDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve report details',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateReportRequest $request, Report $report): JsonResponse
    {
        try {
            $this->authorize('update', $report);
            $updatedReport = $this->reportService->updateReport($report, $request->validated());

            return response()->json([
                'message' => 'Report updated successfully',
                'report' => $updatedReport
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Report $report): JsonResponse
    {
        try {
            $this->authorize('delete', $report);
            $this->reportService->deleteReport($report);

            return response()->json([
                'message' => 'Report deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function generate(GenerateReportRequest $request, Report $report): JsonResponse
    {
        try {
            $this->authorize('generate', $report);
            $result = $this->reportService->generateReport($report, $request->validated());

            return response()->json([
                'message' => 'Report generation started',
                'job_id' => $result['job_id'],
                'estimated_time' => $result['estimated_time']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to generate report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function schedule(ScheduleReportRequest $request, Report $report): JsonResponse
    {
        try {
            $this->authorize('schedule', $report);
            $schedule = $this->reportService->scheduleReport($report, $request->validated());

            return response()->json([
                'message' => 'Report scheduled successfully',
                'schedule' => $schedule
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to schedule report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSchedule(Report $report): JsonResponse
    {
        try {
            $this->authorize('view', $report);
            $schedule = $this->reportService->getReportSchedule($report);

            return response()->json([
                'message' => 'Report schedule retrieved successfully',
                'schedule' => $schedule
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve report schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getTemplates(Team $team): JsonResponse
    {
        try {
            $this->authorize('viewAny', [Report::class, $team]);
            $templates = $this->reportService->getReportTemplates($team);

            return response()->json([
                'message' => 'Report templates retrieved successfully',
                'templates' => $templates
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve report templates',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getExportFormats(): JsonResponse
    {
        try {
            $formats = $this->reportService->getAvailableExportFormats();

            return response()->json([
                'message' => 'Export formats retrieved successfully',
                'formats' => $formats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve export formats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
