<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Team;
use App\Services\Lead\LeadTrackingService;
use App\Http\Requests\Lead\UpdateTrackingSettingsRequest;
use App\Http\Requests\Lead\LogActivityRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LeadTrackingController extends Controller
{
    private LeadTrackingService $trackingService;

    public function __construct(LeadTrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
        $this->middleware(['auth', 'verified', 'team']);
    }

    public function updateSettings(UpdateTrackingSettingsRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $settings = $this->trackingService->updateSettings($team, $request->validated());

            return response()->json([
                'message' => 'Tracking settings updated successfully',
                'settings' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update tracking settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logActivity(LogActivityRequest $request, Lead $lead): JsonResponse
    {
        try {
            $activity = $this->trackingService->logActivity(
                $lead,
                $request->get('type'),
                $request->get('data'),
                $request->get('source')
            );

            return response()->json([
                'message' => 'Activity logged successfully',
                'activity' => $activity
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to log activity',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Lead $lead, string $status): JsonResponse
    {
        try {
            $this->authorize('updateStatus', $lead);
            
            $result = $this->trackingService->updateStatus($lead, $status);

            return response()->json([
                'message' => 'Lead status updated successfully',
                'lead' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update lead status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getActivityTimeline(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('view', $lead);
            
            $timeline = $this->trackingService->getActivityTimeline($lead);

            return response()->json([
                'message' => 'Activity timeline retrieved successfully',
                'timeline' => $timeline
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve activity timeline',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getTeamAnalytics(Team $team): JsonResponse
    {
        try {
            $this->authorize('viewAnalytics', $team);
            
            $analytics = $this->trackingService->getTeamAnalytics($team);

            return response()->json([
                'message' => 'Team analytics retrieved successfully',
                'analytics' => $analytics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve team analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getLeadAnalytics(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('view', $lead);
            
            $analytics = $this->trackingService->getLeadAnalytics($lead);

            return response()->json([
                'message' => 'Lead analytics retrieved successfully',
                'analytics' => $analytics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve lead analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function exportActivities(Team $team): JsonResponse
    {
        try {
            $this->authorize('export', $team);
            
            $exportJob = $this->trackingService->queueActivityExport($team);

            return response()->json([
                'message' => 'Activity export queued successfully',
                'job' => $exportJob
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to queue activity export',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
