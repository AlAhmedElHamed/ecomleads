<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Team;
use App\Services\Lead\LeadScoringService;
use App\Http\Requests\Lead\UpdateScoringRulesRequest;
use App\Http\Requests\Lead\ManualScoreRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LeadScoringController extends Controller
{
    private LeadScoringService $scoringService;

    public function __construct(LeadScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
        $this->middleware(['auth', 'verified', 'team']);
    }

    public function updateRules(UpdateScoringRulesRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $rules = $this->scoringService->updateRules($team, $request->validated());

            return response()->json([
                'message' => 'Scoring rules updated successfully',
                'rules' => $rules
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update scoring rules',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function calculateScore(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('score', $lead);
            
            $score = $this->scoringService->calculateScore($lead);

            return response()->json([
                'message' => 'Lead score calculated successfully',
                'score' => $score
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to calculate lead score',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function manualScore(ManualScoreRequest $request, Lead $lead): JsonResponse
    {
        try {
            $this->authorize('manualScore', $lead);
            
            $score = $this->scoringService->setManualScore(
                $lead,
                $request->get('score'),
                $request->get('notes')
            );

            return response()->json([
                'message' => 'Manual score set successfully',
                'score' => $score
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to set manual score',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function recalculateTeamScores(Team $team): JsonResponse
    {
        try {
            $this->authorize('recalculateScores', $team);
            
            $results = $this->scoringService->recalculateTeamScores($team);

            return response()->json([
                'message' => 'Team lead scores recalculated successfully',
                'results' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to recalculate team lead scores',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getScoreHistory(Lead $lead): JsonResponse
    {
        try {
            $this->authorize('viewScore', $lead);
            
            $history = $this->scoringService->getScoreHistory($lead);

            return response()->json([
                'message' => 'Score history retrieved successfully',
                'history' => $history
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve score history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getTeamScoreStats(Team $team): JsonResponse
    {
        try {
            $this->authorize('viewStats', $team);
            
            $stats = $this->scoringService->getTeamScoreStats($team);

            return response()->json([
                'message' => 'Team score stats retrieved successfully',
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve team score stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
