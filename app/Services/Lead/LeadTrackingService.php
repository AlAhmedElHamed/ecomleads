<?php

declare(strict_types=1);

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\Team;
use App\Jobs\ExportLeadActivities;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class LeadTrackingService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function updateSettings(Team $team, array $settings): array
    {
        $this->validateSettings($settings);

        $teamSettings = $team->settings;
        $teamSettings['lead_tracking'] = $settings;
        
        $team->update(['settings' => $teamSettings]);
        
        // Clear cache
        Cache::forget("team:{$team->id}:tracking_settings");

        return $settings;
    }

    public function logActivity(Lead $lead, string $type, array $data, string $source): array
    {
        $settings = $this->getTrackingSettings($lead->team);

        if (!in_array($type, $settings['tracked_activities'])) {
            throw new \Exception("Activity type '{$type}' is not configured for tracking");
        }

        $activity = DB::table('lead_activities')->insert([
            'lead_id' => $lead->id,
            'type' => $type,
            'data' => json_encode($data),
            'source' => $source,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        // Update lead's last activity timestamp
        $lead->update(['last_activity_at' => Carbon::now()]);

        // Process activity triggers
        $this->processActivityTriggers($lead, $type, $data);

        return [
            'lead_id' => $lead->id,
            'type' => $type,
            'data' => $data,
            'source' => $source,
            'created_at' => Carbon::now()
        ];
    }

    public function updateStatus(Lead $lead, string $status): array
    {
        $settings = $this->getTrackingSettings($lead->team);
        
        if (!in_array($status, $settings['allowed_statuses'])) {
            throw new \Exception("Status '{$status}' is not allowed");
        }

        $oldStatus = $lead->status;
        
        $lead->update([
            'status' => $status,
            'status_changed_at' => Carbon::now()
        ]);

        // Log status change activity
        $this->logActivity($lead, 'status_change', [
            'old_status' => $oldStatus,
            'new_status' => $status
        ], 'system');

        return [
            'id' => $lead->id,
            'status' => $status,
            'status_changed_at' => Carbon::now()
        ];
    }

    public function getActivityTimeline(Lead $lead): Collection
    {
        return DB::table('lead_activities')
            ->where('lead_id', $lead->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($activity) {
                $activity->data = json_decode($activity->data, true);
                return $activity;
            });
    }

    public function getTeamAnalytics(Team $team): array
    {
        $period = Carbon::now()->subDays(30);

        $activityStats = DB::table('lead_activities')
            ->join('leads', 'lead_activities.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->where('lead_activities.created_at', '>=', $period)
            ->select(
                'lead_activities.type',
                DB::raw('COUNT(*) as count'),
                DB::raw('COUNT(DISTINCT lead_activities.lead_id) as unique_leads')
            )
            ->groupBy('lead_activities.type')
            ->get();

        $statusStats = DB::table('leads')
            ->where('team_id', $team->id)
            ->select(
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, status_changed_at)) as avg_time_to_status')
            )
            ->groupBy('status')
            ->get();

        $conversionStats = $this->calculateConversionStats($team);

        return [
            'activity_metrics' => [
                'total_activities' => $activityStats->sum('count'),
                'active_leads' => $activityStats->max('unique_leads'),
                'activity_breakdown' => $activityStats
            ],
            'status_metrics' => [
                'status_distribution' => $statusStats,
                'conversion_rate' => $conversionStats['conversion_rate'],
                'avg_conversion_time' => $conversionStats['avg_conversion_time']
            ],
            'time_metrics' => [
                'avg_response_time' => $this->calculateAverageResponseTime($team),
                'avg_engagement_duration' => $this->calculateAverageEngagementDuration($team)
            ]
        ];
    }

    public function getLeadAnalytics(Lead $lead): array
    {
        $activities = DB::table('lead_activities')
            ->where('lead_id', $lead->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $engagementScore = $this->calculateEngagementScore($activities);
        $responseTime = $this->calculateLeadResponseTime($lead);
        
        return [
            'activity_count' => $activities->count(),
            'last_activity' => $lead->last_activity_at,
            'engagement_score' => $engagementScore,
            'response_time' => $responseTime,
            'status_history' => $this->getStatusHistory($lead),
            'activity_breakdown' => $this->getActivityBreakdown($activities)
        ];
    }

    public function queueActivityExport(Team $team): array
    {
        $job = new ExportLeadActivities($team);
        $job->dispatch();

        return [
            'job_id' => $job->job_id,
            'status' => 'queued',
            'estimated_completion' => Carbon::now()->addMinutes(5)
        ];
    }

    private function validateSettings(array $settings): void
    {
        $requiredKeys = [
            'tracked_activities',
            'allowed_statuses',
            'activity_triggers',
            'retention_period'
        ];

        foreach ($requiredKeys as $key) {
            if (!isset($settings[$key])) {
                throw new \Exception("Missing required setting: {$key}");
            }
        }

        if (!is_array($settings['tracked_activities']) || empty($settings['tracked_activities'])) {
            throw new \Exception('At least one tracked activity must be specified');
        }

        if (!is_array($settings['allowed_statuses']) || empty($settings['allowed_statuses'])) {
            throw new \Exception('At least one allowed status must be specified');
        }

        if (!is_numeric($settings['retention_period']) || $settings['retention_period'] < 1) {
            throw new \Exception('Retention period must be a positive number');
        }
    }

    private function processActivityTriggers(Lead $lead, string $type, array $data): void
    {
        $settings = $this->getTrackingSettings($lead->team);
        $triggers = $settings['activity_triggers'];

        foreach ($triggers as $trigger) {
            if ($trigger['activity_type'] === $type) {
                $this->executeTrigger($lead, $trigger, $data);
            }
        }
    }

    private function executeTrigger(Lead $lead, array $trigger, array $data): void
    {
        switch ($trigger['action']) {
            case 'update_status':
                if (isset($trigger['conditions']) && $this->checkTriggerConditions($data, $trigger['conditions'])) {
                    $this->updateStatus($lead, $trigger['status']);
                }
                break;

            case 'notify_team':
                // Implementation for team notification
                break;

            case 'assign_score':
                if (isset($trigger['score'])) {
                    // Implementation for score assignment
                }
                break;
        }
    }

    private function checkTriggerConditions(array $data, array $conditions): bool
    {
        foreach ($conditions as $key => $value) {
            if (!isset($data[$key]) || $data[$key] !== $value) {
                return false;
            }
        }
        return true;
    }

    private function calculateConversionStats(Team $team): array
    {
        $stats = DB::table('leads')
            ->where('team_id', $team->id)
            ->whereNotNull('converted_at')
            ->select(
                DB::raw('COUNT(*) as converted_count'),
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, converted_at)) as avg_time')
            )
            ->first();

        $totalLeads = DB::table('leads')
            ->where('team_id', $team->id)
            ->count();

        return [
            'conversion_rate' => $totalLeads > 0 ? ($stats->converted_count / $totalLeads) * 100 : 0,
            'avg_conversion_time' => $stats->avg_time ?? 0
        ];
    }

    private function calculateAverageResponseTime(Team $team): float
    {
        return DB::table('leads')
            ->where('team_id', $team->id)
            ->whereNotNull('first_response_at')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at)')) ?? 0;
    }

    private function calculateAverageEngagementDuration(Team $team): float
    {
        return DB::table('lead_activities')
            ->join('leads', 'lead_activities.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $team->id)
            ->where('lead_activities.type', 'engagement')
            ->avg('lead_activities.duration') ?? 0;
    }

    private function calculateEngagementScore(Collection $activities): float
    {
        $weights = [
            'view' => 1,
            'click' => 2,
            'form_submission' => 5,
            'email_open' => 1,
            'email_click' => 2,
            'email_reply' => 3
        ];

        $score = 0;
        foreach ($activities as $activity) {
            $type = $activity->type;
            if (isset($weights[$type])) {
                $score += $weights[$type];
            }
        }

        return $score;
    }

    private function calculateLeadResponseTime(Lead $lead): ?int
    {
        if (!$lead->first_response_at) {
            return null;
        }

        return Carbon::parse($lead->created_at)
            ->diffInMinutes(Carbon::parse($lead->first_response_at));
    }

    private function getStatusHistory(Lead $lead): Collection
    {
        return DB::table('lead_activities')
            ->where('lead_id', $lead->id)
            ->where('type', 'status_change')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($activity) {
                $activity->data = json_decode($activity->data, true);
                return $activity;
            });
    }

    private function getActivityBreakdown(Collection $activities): array
    {
        $breakdown = [];
        foreach ($activities as $activity) {
            $type = $activity->type;
            if (!isset($breakdown[$type])) {
                $breakdown[$type] = 0;
            }
            $breakdown[$type]++;
        }

        return $breakdown;
    }

    private function getTrackingSettings(Team $team): array
    {
        return Cache::remember("team:{$team->id}:tracking_settings", self::CACHE_TTL, function () use ($team) {
            $settings = $team->settings;
            return $settings['lead_tracking'] ?? $this->getDefaultTrackingSettings();
        });
    }

    private function getDefaultTrackingSettings(): array
    {
        return [
            'tracked_activities' => [
                'view',
                'click',
                'form_submission',
                'email_open',
                'email_click',
                'email_reply',
                'status_change'
            ],
            'allowed_statuses' => [
                'new',
                'contacted',
                'qualified',
                'proposal',
                'negotiation',
                'won',
                'lost'
            ],
            'activity_triggers' => [
                [
                    'activity_type' => 'form_submission',
                    'action' => 'update_status',
                    'status' => 'new'
                ],
                [
                    'activity_type' => 'email_reply',
                    'action' => 'update_status',
                    'status' => 'contacted'
                ]
            ],
            'retention_period' => 365 // days
        ];
    }
}
