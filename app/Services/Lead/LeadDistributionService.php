<?php

declare(strict_types=1);

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LeadDistributionService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function autoAssignLead(Lead $lead): array
    {
        $team = $lead->team;
        $rules = $this->getTeamAssignmentRules($team);

        if (!$rules['auto_assign']) {
            throw new \Exception('Auto-assignment is disabled for this team');
        }

        if (!$this->isWithinWorkingHours($rules)) {
            throw new \Exception('Outside of working hours');
        }

        $method = $rules['distribution_method'];
        return match ($method) {
            'round-robin' => $this->assignUsingRoundRobin($lead, $team),
            'load-balancing' => $this->assignUsingLoadBalancing($lead, $team),
            default => throw new \Exception("Invalid distribution method: {$method}"),
        };
    }

    public function reassignLead(Lead $lead): array
    {
        // Clear current assignment
        $lead->assignment()->delete();
        
        // Reassign using auto-assignment
        return $this->autoAssignLead($lead);
    }

    private function assignUsingRoundRobin(Lead $lead, Team $team): array
    {
        $lastAssignedUserId = Cache::get("team:{$team->id}:last_assigned_user");
        $availableUsers = $this->getAvailableUsers($team);

        if (empty($availableUsers)) {
            throw new \Exception('No available users for assignment');
        }

        $userIds = array_column($availableUsers, 'id');
        $currentIndex = array_search($lastAssignedUserId, $userIds);
        $nextIndex = ($currentIndex === false) ? 0 : (($currentIndex + 1) % count($userIds));
        $nextUserId = $userIds[$nextIndex];

        // Update cache
        Cache::put("team:{$team->id}:last_assigned_user", $nextUserId, self::CACHE_TTL);

        return $this->createAssignment($lead, $nextUserId);
    }

    private function assignUsingLoadBalancing(Lead $lead, Team $team): array
    {
        $availableUsers = $this->getAvailableUsers($team);

        if (empty($availableUsers)) {
            throw new \Exception('No available users for assignment');
        }

        // Get user with least leads for today
        $userLeadCounts = DB::table('lead_assignments')
            ->select('user_id', DB::raw('count(*) as lead_count'))
            ->whereIn('user_id', array_column($availableUsers, 'id'))
            ->whereDate('created_at', Carbon::today())
            ->groupBy('user_id')
            ->get()
            ->pluck('lead_count', 'user_id')
            ->toArray();

        // Initialize counts for users with no leads
        foreach ($availableUsers as $user) {
            if (!isset($userLeadCounts[$user['id']])) {
                $userLeadCounts[$user['id']] = 0;
            }
        }

        // Get user with minimum leads
        $userId = array_search(min($userLeadCounts), $userLeadCounts);

        return $this->createAssignment($lead, $userId);
    }

    private function getAvailableUsers(Team $team): array
    {
        $rules = $this->getTeamAssignmentRules($team);
        $maxLeadsPerDay = $rules['max_leads_per_day'];

        return DB::table('team_user')
            ->select('users.id', 'users.name')
            ->join('users', 'team_user.user_id', '=', 'users.id')
            ->where('team_user.team_id', $team->id)
            ->whereNotExists(function ($query) use ($maxLeadsPerDay) {
                $query->select(DB::raw(1))
                    ->from('lead_assignments')
                    ->whereColumn('lead_assignments.user_id', 'users.id')
                    ->whereDate('lead_assignments.created_at', Carbon::today())
                    ->havingRaw('COUNT(*) >= ?', [$maxLeadsPerDay])
                    ->groupBy('lead_assignments.user_id');
            })
            ->get()
            ->toArray();
    }

    private function isWithinWorkingHours(array $rules): bool
    {
        if (!$rules['working_hours']['enabled']) {
            return true;
        }

        $now = Carbon::now($rules['working_hours']['timezone']);
        $dayOfWeek = strtolower($now->format('l'));

        if (!in_array($dayOfWeek, $rules['working_hours']['workdays'])) {
            return false;
        }

        $startTime = Carbon::parse($rules['working_hours']['start'], $rules['working_hours']['timezone']);
        $endTime = Carbon::parse($rules['working_hours']['end'], $rules['working_hours']['timezone']);

        return $now->between($startTime, $endTime);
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

    private function createAssignment(Lead $lead, string $userId): array
    {
        $assignment = $lead->assignment()->create([
            'user_id' => $userId,
            'assigned_at' => Carbon::now(),
            'status' => 'assigned'
        ]);

        return [
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'assigned_at' => $assignment->assigned_at,
            'status' => $assignment->status
        ];
    }
}
