<?php

namespace App\Services;

use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class UserActivityService
{
    private const CACHE_TTL = 1800; // 30 minutes

    public function recordActivity(User $user, string $type, array $data = []): void
    {
        Activity::create([
            'user_id' => $user->id,
            'type' => $type,
            'data' => $data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->clearUserCache($user);
    }

    public function getUserActivity(User $user, ?array $dateRange = null): Collection
    {
        $cacheKey = "user_activity:{$user->id}:" . md5(json_encode($dateRange));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($user, $dateRange) {
            $query = Activity::where('user_id', $user->id);
            
            if ($dateRange) {
                $query->whereBetween('created_at', [
                    Carbon::parse($dateRange['start']),
                    Carbon::parse($dateRange['end']),
                ]);
            }
            
            return $query->latest()->get();
        });
    }

    public function getActivitySummary(User $user, ?array $dateRange = null): array
    {
        $activities = $this->getUserActivity($user, $dateRange);
        
        return [
            'total_activities' => $activities->count(),
            'activity_types' => $this->summarizeActivityTypes($activities),
            'hourly_distribution' => $this->getHourlyDistribution($activities),
            'daily_trend' => $this->getDailyTrend($activities),
            'most_active_periods' => $this->getMostActivePeriods($activities),
            'platform_usage' => $this->analyzePlatformUsage($activities),
            'location_data' => $this->analyzeLocationData($activities),
            'risk_indicators' => $this->analyzeRiskIndicators($activities, $user),
        ];
    }

    public function getTeamActivity(?array $dateRange = null): Collection
    {
        return User::with(['activities' => function ($query) use ($dateRange) {
            if ($dateRange) {
                $query->whereBetween('created_at', [
                    Carbon::parse($dateRange['start']),
                    Carbon::parse($dateRange['end']),
                ]);
            }
        }])->get()->map(function ($user) {
            return [
                'user' => $user,
                'summary' => $this->getActivitySummary($user),
            ];
        });
    }

    public function detectAnomalies(User $user): array
    {
        $recentActivities = $this->getUserActivity($user, [
            'start' => now()->subDays(30)->toDateTimeString(),
            'end' => now()->toDateTimeString(),
        ]);

        return [
            'unusual_times' => $this->detectUnusualTimes($recentActivities),
            'location_changes' => $this->detectLocationChanges($recentActivities),
            'suspicious_patterns' => $this->detectSuspiciousPatterns($recentActivities),
            'risk_level' => $this->calculateRiskLevel($recentActivities),
        ];
    }

    private function summarizeActivityTypes(Collection $activities): array
    {
        return $activities->groupBy('type')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'last_activity' => $group->first()->created_at,
                    'trend' => $this->calculateTrend($group),
                ];
            })->toArray();
    }

    private function getHourlyDistribution(Collection $activities): array
    {
        $distribution = array_fill(0, 24, 0);
        
        foreach ($activities as $activity) {
            $hour = $activity->created_at->hour;
            $distribution[$hour]++;
        }
        
        return $distribution;
    }

    private function getDailyTrend(Collection $activities): array
    {
        return $activities->groupBy(function ($activity) {
            return $activity->created_at->format('Y-m-d');
        })->map->count()->toArray();
    }

    private function getMostActivePeriods(Collection $activities): array
    {
        $hourlyData = $this->getHourlyDistribution($activities);
        arsort($hourlyData);
        
        return array_slice($hourlyData, 0, 5, true);
    }

    private function analyzePlatformUsage(Collection $activities): array
    {
        return $activities->groupBy(function ($activity) {
            return $this->detectPlatform($activity->user_agent);
        })->map->count()->toArray();
    }

    private function analyzeLocationData(Collection $activities): array
    {
        return $activities->groupBy('ip_address')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'last_seen' => $group->first()->created_at,
                    'location' => $this->getLocationFromIp($group->first()->ip_address),
                ];
            })->toArray();
    }

    private function analyzeRiskIndicators(Collection $activities, User $user): array
    {
        $indicators = [
            'multiple_locations' => $this->checkMultipleLocations($activities),
            'unusual_times' => $this->checkUnusualTimes($activities),
            'rapid_actions' => $this->checkRapidActions($activities),
            'failed_attempts' => $this->checkFailedAttempts($activities),
        ];
        
        return [
            'indicators' => $indicators,
            'risk_level' => $this->calculateOverallRisk($indicators),
            'recommendations' => $this->generateSecurityRecommendations($indicators, $user),
        ];
    }

    private function detectPlatform(string $userAgent): string
    {
        if (str_contains($userAgent, 'Mobile')) return 'mobile';
        if (str_contains($userAgent, 'Tablet')) return 'tablet';
        return 'desktop';
    }

    private function getLocationFromIp(string $ip): array
    {
        // Implement IP geolocation using a service of your choice
        // This is a placeholder implementation
        return [
            'country' => 'Unknown',
            'city' => 'Unknown',
            'coordinates' => null,
        ];
    }

    private function calculateTrend(Collection $activities): string
    {
        $recent = $activities->where('created_at', '>=', now()->subDays(7))->count();
        $previous = $activities->where('created_at', '<', now()->subDays(7))
            ->where('created_at', '>=', now()->subDays(14))
            ->count();
        
        if ($recent > $previous * 1.2) return 'increasing';
        if ($recent < $previous * 0.8) return 'decreasing';
        return 'stable';
    }

    private function detectUnusualTimes(Collection $activities): array
    {
        $unusualActivities = $activities->filter(function ($activity) {
            $hour = $activity->created_at->hour;
            return $hour >= 22 || $hour <= 5; // Consider 10 PM - 5 AM as unusual
        });
        
        return $unusualActivities->map(function ($activity) {
            return [
                'timestamp' => $activity->created_at,
                'type' => $activity->type,
                'data' => $activity->data,
            ];
        })->values()->all();
    }

    private function detectLocationChanges(Collection $activities): array
    {
        $locations = collect();
        $changes = collect();
        
        foreach ($activities as $activity) {
            $location = $this->getLocationFromIp($activity->ip_address);
            
            if ($locations->isNotEmpty() && !$locations->last()->equals($location)) {
                $changes->push([
                    'timestamp' => $activity->created_at,
                    'from' => $locations->last(),
                    'to' => $location,
                    'time_difference' => $activities[$locations->keys()->last()]
                        ->created_at->diffInMinutes($activity->created_at),
                ]);
            }
            
            $locations->push($location);
        }
        
        return $changes->all();
    }

    private function detectSuspiciousPatterns(Collection $activities): array
    {
        return [
            'rapid_succession' => $this->findRapidSuccessionEvents($activities),
            'concurrent_sessions' => $this->findConcurrentSessions($activities),
            'unusual_patterns' => $this->findUnusualPatterns($activities),
        ];
    }

    private function findRapidSuccessionEvents(Collection $activities): array
    {
        $rapidEvents = collect();
        $activities = $activities->sortBy('created_at');
        
        for ($i = 1; $i < $activities->count(); $i++) {
            $timeDiff = $activities[$i]->created_at->diffInSeconds($activities[$i-1]->created_at);
            
            if ($timeDiff < 2) { // Less than 2 seconds between actions
                $rapidEvents->push([
                    'events' => [$activities[$i-1], $activities[$i]],
                    'time_difference' => $timeDiff,
                ]);
            }
        }
        
        return $rapidEvents->all();
    }

    private function findConcurrentSessions(Collection $activities): array
    {
        $sessions = collect();
        $concurrent = collect();
        
        foreach ($activities as $activity) {
            $activeSessions = $sessions->filter(function ($session) use ($activity) {
                return $session['end_time'] > $activity->created_at;
            });
            
            if ($activeSessions->count() > 1) {
                $concurrent->push([
                    'timestamp' => $activity->created_at,
                    'sessions' => $activeSessions->all(),
                ]);
            }
            
            $sessions->push([
                'start_time' => $activity->created_at,
                'end_time' => $activity->created_at->addMinutes(30),
                'ip_address' => $activity->ip_address,
            ]);
        }
        
        return $concurrent->all();
    }

    private function findUnusualPatterns(Collection $activities): array
    {
        // Implement pattern recognition logic
        // This is a placeholder implementation
        return [];
    }

    private function calculateRiskLevel(Collection $activities): string
    {
        $score = 0;
        $anomalies = $this->detectAnomalies($activities->first()->user);
        
        if (!empty($anomalies['unusual_times'])) $score += 2;
        if (!empty($anomalies['location_changes'])) $score += 3;
        if (!empty($anomalies['suspicious_patterns'])) $score += 4;
        
        if ($score >= 7) return 'high';
        if ($score >= 4) return 'medium';
        return 'low';
    }

    private function checkMultipleLocations(Collection $activities): bool
    {
        return $activities->groupBy('ip_address')->count() > 2;
    }

    private function checkUnusualTimes(Collection $activities): bool
    {
        return !empty($this->detectUnusualTimes($activities));
    }

    private function checkRapidActions(Collection $activities): bool
    {
        return !empty($this->findRapidSuccessionEvents($activities));
    }

    private function checkFailedAttempts(Collection $activities): bool
    {
        return $activities->where('type', 'auth.failed')->count() > 3;
    }

    private function calculateOverallRisk(array $indicators): string
    {
        $score = 0;
        if ($indicators['multiple_locations']) $score += 3;
        if ($indicators['unusual_times']) $score += 2;
        if ($indicators['rapid_actions']) $score += 2;
        if ($indicators['failed_attempts']) $score += 4;
        
        if ($score >= 8) return 'high';
        if ($score >= 5) return 'medium';
        return 'low';
    }

    private function generateSecurityRecommendations(array $indicators, User $user): array
    {
        $recommendations = [];
        
        if ($indicators['multiple_locations']) {
            $recommendations[] = [
                'type' => 'security',
                'priority' => 'high',
                'message' => 'Multiple login locations detected. Enable location-based authentication.',
            ];
        }
        
        if ($indicators['unusual_times']) {
            $recommendations[] = [
                'type' => 'security',
                'priority' => 'medium',
                'message' => 'Unusual activity times detected. Review and confirm these activities.',
            ];
        }
        
        if ($indicators['rapid_actions']) {
            $recommendations[] = [
                'type' => 'security',
                'priority' => 'medium',
                'message' => 'Rapid successive actions detected. Consider implementing rate limiting.',
            ];
        }
        
        if ($indicators['failed_attempts']) {
            $recommendations[] = [
                'type' => 'security',
                'priority' => 'high',
                'message' => 'Multiple failed login attempts detected. Consider temporary account lockout.',
            ];
        }
        
        if (!$user->hasTwoFactorAuth()) {
            $recommendations[] = [
                'type' => 'security',
                'priority' => 'high',
                'message' => 'Enable two-factor authentication for additional security.',
            ];
        }
        
        return $recommendations;
    }

    private function clearUserCache(User $user): void
    {
        Cache::forget("user_activity:{$user->id}");
    }
}
