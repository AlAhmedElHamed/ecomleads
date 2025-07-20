<?php

namespace App\Services\Support;

use App\Models\Support\AgentPerformanceMetric;
use App\Models\Support\CustomerSatisfactionResponse;
use App\Models\Support\QualityAssessmentRecord;
use App\Models\Support\ResponseTimeLog;
use App\Models\User;
use App\Models\Team;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class MetricsService
{
    /**
     * Calculate and store daily agent performance metrics
     */
    public function calculateDailyMetrics(User $agent, Team $team, Carbon $date): AgentPerformanceMetric
    {
        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();

        // Calculate metrics
        $ticketsResolved = Ticket::where('assigned_to', $agent->id)
            ->whereBetween('resolved_at', [$startOfDay, $endOfDay])
            ->count();

        $responseTimes = ResponseTimeLog::forAgent($agent)
            ->forPeriod($startOfDay, $endOfDay)
            ->whereNotNull('total_response_time')
            ->pluck('total_response_time');

        $averageResponseTime = $responseTimes->avg() ?? 0;

        $resolutionTimes = ResponseTimeLog::forAgent($agent)
            ->forPeriod($startOfDay, $endOfDay)
            ->whereNotNull('resolution_time')
            ->pluck('resolution_time');

        $averageResolutionTime = $resolutionTimes->avg() ?? 0;

        $satisfactionScores = CustomerSatisfactionResponse::forAgent($agent)
            ->forPeriod($startOfDay, $endOfDay)
            ->pluck('rating');

        $satisfactionScore = $satisfactionScores->avg() ?? 0;

        $firstResponseTimes = ResponseTimeLog::forAgent($agent)
            ->forPeriod($startOfDay, $endOfDay)
            ->whereNotNull('first_response_at')
            ->get()
            ->map(function ($log) {
                return $log->first_response_at->diffInSeconds($log->created_at);
            });

        $averageFirstResponseTime = $firstResponseTimes->avg() ?? 0;

        $qualityScores = QualityAssessmentRecord::forAgent($agent)
            ->forPeriod($startOfDay, $endOfDay)
            ->get()
            ->map(function ($record) {
                return $record->getOverallScore();
            });

        $qualityScore = $qualityScores->avg() ?? 0;

        // Store or update metrics
        return AgentPerformanceMetric::updateOrCreate(
            [
                'user_id' => $agent->id,
                'team_id' => $team->id,
                'date' => $date->toDateString(),
            ],
            [
                'tickets_resolved' => $ticketsResolved,
                'average_response_time' => round($averageResponseTime),
                'average_resolution_time' => round($averageResolutionTime),
                'customer_satisfaction_score' => round($satisfactionScore, 2),
                'first_response_time' => round($averageFirstResponseTime),
                'quality_score' => round($qualityScore, 2),
            ]
        );
    }

    /**
     * Record a customer satisfaction response
     */
    public function recordSatisfaction(
        Ticket $ticket,
        int $rating,
        ?string $feedback = null,
        ?array $surveyResponses = null
    ): CustomerSatisfactionResponse {
        return CustomerSatisfactionResponse::create([
            'ticket_id' => $ticket->id,
            'user_id' => $ticket->assigned_to,
            'customer_id' => $ticket->created_by,
            'rating' => $rating,
            'feedback' => $feedback,
            'survey_responses' => $surveyResponses,
        ]);
    }

    /**
     * Record a quality assessment
     */
    public function recordQualityAssessment(
        Ticket $ticket,
        User $assessor,
        array $scores,
        ?string $feedback = null,
        ?array $details = null
    ): QualityAssessmentRecord {
        return QualityAssessmentRecord::create([
            'ticket_id' => $ticket->id,
            'agent_id' => $ticket->assigned_to,
            'assessor_id' => $assessor->id,
            'communication_score' => $scores['communication'] ?? 0,
            'technical_score' => $scores['technical'] ?? 0,
            'process_adherence_score' => $scores['process'] ?? 0,
            'resolution_score' => $scores['resolution'] ?? 0,
            'feedback' => $feedback,
            'assessment_details' => $details,
        ]);
    }

    /**
     * Record response time for a ticket
     */
    public function recordResponseTime(Ticket $ticket): ResponseTimeLog
    {
        $firstResponse = $ticket->responses()
            ->where('user_id', $ticket->assigned_to)
            ->orderBy('created_at')
            ->first();

        $totalResponseTime = $ticket->responses()
            ->where('user_id', $ticket->assigned_to)
            ->sum(DB::raw('TIMESTAMPDIFF(SECOND, created_at, updated_at)'));

        $resolutionTime = $ticket->resolved_at
            ? $ticket->resolved_at->diffInSeconds($ticket->created_at)
            : null;

        return ResponseTimeLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => $ticket->assigned_to,
            'first_response_at' => $firstResponse?->created_at,
            'resolution_at' => $ticket->resolved_at,
            'total_response_time' => $totalResponseTime,
            'resolution_time' => $resolutionTime,
        ]);
    }

    /**
     * Get team performance summary for a period
     */
    public function getTeamPerformanceSummary(Team $team, Carbon $startDate, Carbon $endDate): array
    {
        $metrics = AgentPerformanceMetric::forTeam($team)
            ->forPeriod($startDate, $endDate)
            ->get();

        return [
            'total_tickets_resolved' => $metrics->sum('tickets_resolved'),
            'average_response_time' => round($metrics->avg('average_response_time')),
            'average_resolution_time' => round($metrics->avg('average_resolution_time')),
            'average_satisfaction' => round($metrics->avg('customer_satisfaction_score'), 2),
            'average_quality_score' => round($metrics->avg('quality_score'), 2),
            'top_performers' => $this->getTopPerformers($team, $startDate, $endDate),
            'metrics_by_date' => $this->getMetricsByDate($team, $startDate, $endDate),
        ];
    }

    /**
     * Get top performing agents for a period
     */
    private function getTopPerformers(Team $team, Carbon $startDate, Carbon $endDate): Collection
    {
        return AgentPerformanceMetric::forTeam($team)
            ->forPeriod($startDate, $endDate)
            ->select('user_id')
            ->selectRaw('AVG(quality_score) as avg_quality_score')
            ->selectRaw('AVG(customer_satisfaction_score) as avg_satisfaction_score')
            ->selectRaw('SUM(tickets_resolved) as total_tickets')
            ->groupBy('user_id')
            ->with('user:id,name')
            ->orderByDesc('avg_quality_score')
            ->limit(5)
            ->get();
    }

    /**
     * Get metrics grouped by date
     */
    private function getMetricsByDate(Team $team, Carbon $startDate, Carbon $endDate): Collection
    {
        return AgentPerformanceMetric::forTeam($team)
            ->forPeriod($startDate, $endDate)
            ->select('date')
            ->selectRaw('SUM(tickets_resolved) as total_tickets')
            ->selectRaw('AVG(average_response_time) as avg_response_time')
            ->selectRaw('AVG(customer_satisfaction_score) as avg_satisfaction')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
