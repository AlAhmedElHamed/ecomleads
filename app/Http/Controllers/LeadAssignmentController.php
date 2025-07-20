<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Team;
use App\Services\Lead\LeadDistributionService;
use App\Services\Lead\LeadAssignmentService;
use App\Http\Requests\Lead\AssignLeadRequest;
use App\Http\Requests\Lead\UpdateAssignmentRulesRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LeadAssignmentController extends Controller
{
    private LeadDistributionService $distributionService;
    private LeadAssignmentService $assignmentService;

    public function __construct(
        LeadDistributionService $distributionService,
        LeadAssignmentService $assignmentService
    ) {
        $this->distributionService = $distributionService;
        $this->assignmentService = $assignmentService;
        $this->middleware(['auth', 'verified', 'team']);
    }

    public function updateRules(UpdateAssignmentRulesRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $rules = $this->assignmentService->updateRules($team, $request->validated());

            return response()->json([
                'message' => 'Assignment rules updated successfully',
                'rules' => $rules
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update assignment rules',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function assignLead(AssignLeadRequest $request, Lead $lead): JsonResponse
    {
        try {
            $this->authorize('assign', $lead);
            
            $assignment = $this->assignmentService->assignLead(
                $lead,
                $request->get('user_id'),
                $request->get('notes')
            );

            return response()->json([
                'message' => 'Lead assigned successfully',
                'assignment' => $assignment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to assign lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function autoAssign(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('autoAssign', $lead);
            
            $assignment = $this->distributionService->autoAssignLead($lead);

            return response()->json([
                'message' => 'Lead auto-assigned successfully',
                'assignment' => $assignment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to auto-assign lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reassign(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('reassign', $lead);
            
            $assignment = $this->distributionService->reassignLead($lead);

            return response()->json([
                'message' => 'Lead reassigned successfully',
                'assignment' => $assignment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to reassign lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getTeamAssignmentStats(Team $team): JsonResponse
    {
        try {
            $this->authorize('viewStats', $team);
            
            $stats = $this->assignmentService->getTeamAssignmentStats($team);

            return response()->json([
                'message' => 'Team assignment stats retrieved successfully',
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve team assignment stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUserAssignmentStats(Team $team, string $userId): JsonResponse
    {
        try {
            $this->authorize('viewStats', $team);
            
            $stats = $this->assignmentService->getUserAssignmentStats($team, $userId);

            return response()->json([
                'message' => 'User assignment stats retrieved successfully',
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve user assignment stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
