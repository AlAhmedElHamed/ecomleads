<?php

namespace App\Services;

use App\Models\UserActivity;
use App\Models\UserSession;
use App\Models\UserActivityMetric;
use App\Models\User;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Jenssegers\Agent\Agent;

class UserActivityTrackingService
{
    protected Agent $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    public function startSession(User $user, ?Team $team = null, array $data = []): UserSession
    {
        $this->endInactiveSessions($user);

        return UserSession::create([
            'user_id' => $user->id,
            'team_id' => $team?->id,
            'session_id' => session()->getId(),
            'started_at' => now(),
            'last_activity_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'device_type' => $this->getDeviceType(),
            'browser' => $this->agent->browser(),
            'platform' => $this->agent->platform(),
            'location_data' => $data['location_data'] ?? null,
        ]);
    }

    public function trackActivity(User $user, string $type, string $action, string $section, array $details = []): UserActivity
    {
        $session = $this->getCurrentSession($user);
        $session?->updateLastActivity();

        return UserActivity::create([
            'user_id' => $user->id,
            'team_id' => $session?->team_id,
            'type' => $type,
            'action' => $action,
            'section' => $section,
            'page' => request()->path(),
            'details' => $details,
            'metadata' => [
                'session_id' => $session?->session_id,
                'referrer' => request()->header('referer'),
                'route_name' => request()->route()?->getName(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'started_at' => now(),
        ]);
    }

    public function endActivity(UserActivity $activity): void
    {
        if (!$activity->ended_at) {
            $activity->end();
        }
    }

    public function calculateDailyMetrics(User $user, ?Team $team = null, ?Carbon $date = null): void
    {
        $date = $date ?? now()->subDay();
        $cacheKey = "user_metrics:{$user->id}:{$team?->id}:{$date->format('Y-m-d')}";

        if (Cache::has($cacheKey)) {
            return;
        }

        $activities = UserActivity::query()
            ->forUser($user->id)
            ->when($team, fn($q) => $q->forTeam($team->id))
            ->whereDate('started_at', $date)
            ->get();

        $sessions = UserSession::query()
            ->forUser($user->id)
            ->when($team, fn($q) => $q->forTeam($team->id))
            ->whereDate('started_at', $date)
            ->get();

        $activityBreakdown = $activities->groupBy('type')
            ->map(fn($group) => $group->count())
            ->toArray();

        $sectionDurations = $activities->groupBy('section')
            ->map(function($group) {
                return $group->sum(function($activity) {
                    return $activity->ended_at 
                        ? $activity->started_at->diffInSeconds($activity->ended_at)
                        : 0;
                });
            })
            ->toArray();

        $hourlyActivity = collect(range(0, 23))->mapWithKeys(function($hour) use ($activities) {
            $count = $activities->filter(function($activity) use ($hour) {
                return $activity->started_at->hour === $hour;
            })->count();
            return [$hour => $count];
        })->toArray();

        UserActivityMetric::updateOrCreate(
            [
                'user_id' => $user->id,
                'team_id' => $team?->id,
                'date' => $date->format('Y-m-d'),
            ],
            [
                'total_activities' => $activities->count(),
                'total_duration' => $sessions->sum('duration'),
                'session_count' => $sessions->count(),
                'activity_breakdown' => $activityBreakdown,
                'section_durations' => $sectionDurations,
                'hourly_activity' => $hourlyActivity,
            ]
        );

        Cache::put($cacheKey, true, now()->addHours(1));
    }

    protected function getCurrentSession(User $user): ?UserSession
    {
        return UserSession::query()
            ->forUser($user->id)
            ->active()
            ->latest('last_activity_at')
            ->first();
    }

    protected function endInactiveSessions(User $user): void
    {
        UserSession::query()
            ->forUser($user->id)
            ->whereNull('ended_at')
            ->where('last_activity_at', '<=', now()->subMinutes(30))
            ->get()
            ->each
            ->end();
    }

    protected function getDeviceType(): string
    {
        if ($this->agent->isTablet()) {
            return 'tablet';
        }

        if ($this->agent->isMobile()) {
            return 'mobile';
        }

        return 'desktop';
    }

    public function getActivitySummary(User $user, ?Team $team = null, Carbon $startDate, Carbon $endDate): array
    {
        $metrics = UserActivityMetric::query()
            ->forUser($user->id)
            ->when($team, fn($q) => $q->forTeam($team->id))
            ->forDateRange($startDate, $endDate)
            ->get();

        return [
            'total_activities' => $metrics->sum('total_activities'),
            'total_duration' => $metrics->sum('total_duration'),
            'average_session_duration' => $metrics->avg('average_session_duration'),
            'total_sessions' => $metrics->sum('session_count'),
            'activity_breakdown' => $this->aggregateMetricArrays($metrics->pluck('activity_breakdown')),
            'section_durations' => $this->aggregateMetricArrays($metrics->pluck('section_durations')),
            'hourly_pattern' => $this->aggregateMetricArrays($metrics->pluck('hourly_activity')),
            'most_active_sections' => $this->getTopItems($this->aggregateMetricArrays($metrics->pluck('section_durations'))),
            'most_common_activities' => $this->getTopItems($this->aggregateMetricArrays($metrics->pluck('activity_breakdown'))),
            'peak_hours' => $this->getPeakHours($this->aggregateMetricArrays($metrics->pluck('hourly_activity'))),
        ];
    }

    protected function aggregateMetricArrays($arrays): array
    {
        $result = [];
        foreach ($arrays as $array) {
            foreach ($array ?? [] as $key => $value) {
                if (!isset($result[$key])) {
                    $result[$key] = 0;
                }
                $result[$key] += $value;
            }
        }
        return $result;
    }

    protected function getTopItems(array $items, int $limit = 5): array
    {
        arsort($items);
        return array_slice($items, 0, $limit, true);
    }

    protected function getPeakHours(array $hourlyActivity): array
    {
        arsort($hourlyActivity);
        $peakHours = array_slice($hourlyActivity, 0, 3, true);
        
        return array_map(function($count, $hour) {
            return [
                'hour' => (int) $hour,
                'formatted_hour' => sprintf('%02d:00', $hour),
                'activity_count' => $count,
            ];
        }, $peakHours, array_keys($peakHours));
    }
}
