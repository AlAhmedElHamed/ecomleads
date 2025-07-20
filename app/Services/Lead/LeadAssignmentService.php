<?php

declare(strict_types=1);

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LeadAssignmentService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function updateRules(Team $team, array $rules): array
    {
        $this->validateRules($rules);

        $settings = $team->settings;
        $settings['lead_assignment_rules'] = $rules;
        
        $team->update(['settings' => $settings]);
        
        // Clear cache
        Cache::forget("team:{$team->id}:assignment_rules");

        return $rules;
    }

    public function assignLead(Lead $lead, string $userId, ?string $notes = null): array
    {
        // Validate user belongs to team
        $team = $lead->team;
        $userBelongsToTeam = DB::table('team_user')
            ->where('team_id', $team->id)
            ->where('user_id', $userId)
            ->exists();

        if (!$userBelongsToTeam) {
            throw new \Exception('User does not belong to the team');
        }

        // Check if user has reached daily limit
        $rules = $this->getTeamAssignmentRules($team);
        $dailyAssignments = $this->getUserDailyAssignments($userId);

        if ($dailyAssignments >= $rules['max_leads_per_day']) {
            throw new \Exception('User has reached maximum daily lead assignments');
        }

        // Create assignment
        $assignment = $lead->assignment()->create([
            'user_id' => $userId,
            'assigned_at' => Carbon::now(),
            'notes' => $notes,
            'status' => 'assigned'
        ]);

        return [
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'assigned_at' => $assignment->assigned_at,
            'notes' => $notes,
            'status' => $assignment->status
        ];
    }

    public function getTeamAssignmentStats(Team $team): array
    {
        $stats = DB::table('lead_assignments')
            ->join('leads', 'lead_assignments.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->select(
                DB::raw('COUNT(*) as total_assignments'),
                DB::raw('COUNT(DISTINCT lead_id) as total_leads'),
                DB::raw('COUNT(DISTINCT user_id) as total_users'),
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, leads.created_at, lead_assignments.assigned_at)) as avg_assignment_time')
            )
            ->first();

        $dailyStats = DB::table('lead_assignments')
            ->join('leads', 'lead_assignments.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->whereDate('lead_assignments.created_at', Carbon::today())
            ->select(
                DB::raw('COUNT(*) as today_assignments'),
                DB::raw('COUNT(DISTINCT lead_id) as today_leads'),
                DB::raw('COUNT(DISTINCT user_id) as today_active_users')
            )
            ->first();

        return [
            'total' => [
                'assignments' => $stats->total_assignments,
                'leads' => $stats->total_leads,
                'users' => $stats->total_users,
                'avg_assignment_time' => round($stats->avg_assignment_time ?? 0, 2)
            ],
            'today' => [
                'assignments' => $dailyStats->today_assignments,
                'leads' => $dailyStats->today_leads,
                'active_users' => $dailyStats->today_active_users
            ]
        ];
    }

    public function getUserAssignmentStats(Team $team, string $userId): array
    {
        $stats = DB::table('lead_assignments')
            ->join('leads', 'lead_assignments.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->where('lead_assignments.user_id', $userId)
            ->select(
                DB::raw('COUNT(*) as total_assignments'),
                DB::raw('COUNT(CASE WHEN leads.status = "converted" THEN 1 END) as conversions'),
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, assigned_at, IFNULL(leads.first_response_at, NOW()))) as avg_response_time')
            )
            ->first();

        $dailyStats = DB::table('lead_assignments')
            ->join('leads', 'lead_assignments.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->where('lead_assignments.user_id', $userId)
            ->whereDate('lead_assignments.created_at', Carbon::today())
            ->count();

        return [
            'total_assignments' => $stats->total_assignments,
            'total_conversions' => $stats->conversions,
            'conversion_rate' => $stats->total_assignments > 0 
                ? round(($stats->conversions / $stats->total_assignments) * 100, 2)
                : 0,
            'avg_response_time' => round($stats->avg_response_time ?? 0, 2),
            'today_assignments' => $dailyStats
        ];
    }

    private function validateRules(array $rules): void
    {
        $requiredKeys = [
            'distribution_method',
            'auto_assign',
            'working_hours',
            'max_leads_per_day'
        ];

        foreach ($requiredKeys as $key) {
            if (!isset($rules[$key])) {
                throw new \Exception("Missing required key: {$key}");
            }
        }

        if (!in_array($rules['distribution_method'], ['round-robin', 'load-balancing', 'manual'])) {
            throw new \Exception('Invalid distribution method');
        }

        if ($rules['working_hours']['enabled']) {
            $this->validateWorkingHours($rules['working_hours']);
        }

        if ($rules['max_leads_per_day'] < 1) {
            throw new \Exception('Maximum leads per day must be at least 1');
        }
    }

    private function validateWorkingHours(array $hours): void
    {
        $requiredKeys = ['start', 'end', 'timezone', 'workdays'];

        foreach ($requiredKeys as $key) {
            if (!isset($hours[$key])) {
                throw new \Exception("Missing required working hours key: {$key}");
            }
        }

        if (!in_array($hours['timezone'], timezone_identifiers_list())) {
            throw new \Exception('Invalid timezone');
        }

        try {
            Carbon::parse($hours['start']);
            Carbon::parse($hours['end']);
        } catch (\Exception $e) {
            throw new \Exception('Invalid time format for working hours');
        }
    }

    private function getTeamAssignmentRules(Team $team): array
    {
        return Cache::remember("team:{$team->id}:assignment_rules", self::CACHE_TTL, function () use ($team) {
            $settings = $team->settings;
            return $settings['lead_assignment_rules'] ?? [
                'distribution_method' => 'round-robin',
                'auto_assign' => true,
                'working_hours' => [
                    'enabled' => false,
                    'start' => '09:00',
                    'end' => '17:00',
                    'timezone' => 'UTC',
                    'workdays' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
                ],
                'max_leads_per_day' => 50
            ];
        });
    }

    private function getUserDailyAssignments(string $userId): int
    {
        return DB::table('lead_assignments')
            ->where('user_id', $userId)
            ->whereDate('created_at', Carbon::today())
            ->count();
    }
}
