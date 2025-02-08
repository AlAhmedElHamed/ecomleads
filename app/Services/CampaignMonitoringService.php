<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\AbTest;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CampaignMonitoringService
{
    private const CACHE_TTL = 300; // 5 minutes

    public function getRealtimeMetrics(Campaign $campaign): array
    {
        $cacheKey = "campaign_metrics_{$campaign->id}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($campaign) {
            return [
                'impressions' => $this->getImpressions($campaign),
                'clicks' => $this->getClicks($campaign),
                'conversions' => $this->getConversions($campaign),
                'spend' => $this->getSpend($campaign),
                'cpc' => $this->calculateCPC($campaign),
                'ctr' => $this->calculateCTR($campaign),
                'cvr' => $this->calculateCVR($campaign),
                'roas' => $this->calculateROAS($campaign),
                'active_tests' => $this->getActiveTests($campaign),
                'audience_insights' => $this->getAudienceInsights($campaign),
                'performance_alerts' => $this->getPerformanceAlerts($campaign),
            ];
        });
    }

    public function getAudienceSegments(Campaign $campaign): Collection
    {
        return DB::table('campaign_events')
            ->select([
                'user_attributes->country as country',
                'user_attributes->age_group as age_group',
                'user_attributes->interests as interests',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(CASE WHEN event_type = "conversion" THEN 1 ELSE 0 END) as conversions'),
                DB::raw('AVG(CASE WHEN event_type = "conversion" THEN value ELSE 0 END) as avg_value')
            ])
            ->where('campaign_id', $campaign->id)
            ->groupBy('country', 'age_group', 'interests')
            ->orderByDesc('count')
            ->get();
    }

    public function getTopPerformingSegments(Campaign $campaign, string $metric = 'cvr'): Collection
    {
        $segments = $this->getAudienceSegments($campaign);

        return $segments->map(function ($segment) {
            $segment->cvr = $segment->count > 0 ? ($segment->conversions / $segment->count) * 100 : 0;
            $segment->value_per_user = $segment->count > 0 ? $segment->avg_value / $segment->count : 0;
            return $segment;
        })->sortByDesc($metric)->take(5);
    }

    public function suggestAudienceOptimizations(Campaign $campaign): array
    {
        $topSegments = $this->getTopPerformingSegments($campaign);
        $suggestions = [];

        foreach ($topSegments as $segment) {
            if ($segment->cvr > $campaign->average_cvr * 1.2) { // 20% better than average
                $suggestions[] = [
                    'type' => 'increase_budget',
                    'segment' => [
                        'country' => $segment->country,
                        'age_group' => $segment->age_group,
                        'interests' => $segment->interests,
                    ],
                    'reason' => 'High conversion rate',
                    'expected_improvement' => ($segment->cvr - $campaign->average_cvr) / $campaign->average_cvr * 100,
                ];
            }
        }

        return $suggestions;
    }

    private function getImpressions(Campaign $campaign): int
    {
        return DB::table('campaign_events')
            ->where('campaign_id', $campaign->id)
            ->where('event_type', 'impression')
            ->count();
    }

    private function getClicks(Campaign $campaign): int
    {
        return DB::table('campaign_events')
            ->where('campaign_id', $campaign->id)
            ->where('event_type', 'click')
            ->count();
    }

    private function getConversions(Campaign $campaign): int
    {
        return DB::table('campaign_events')
            ->where('campaign_id', $campaign->id)
            ->where('event_type', 'conversion')
            ->count();
    }

    private function getSpend(Campaign $campaign): float
    {
        return DB::table('campaign_costs')
            ->where('campaign_id', $campaign->id)
            ->sum('amount');
    }

    private function calculateCPC(Campaign $campaign): float
    {
        $clicks = $this->getClicks($campaign);
        $spend = $this->getSpend($campaign);
        return $clicks > 0 ? $spend / $clicks : 0;
    }

    private function calculateCTR(Campaign $campaign): float
    {
        $impressions = $this->getImpressions($campaign);
        $clicks = $this->getClicks($campaign);
        return $impressions > 0 ? ($clicks / $impressions) * 100 : 0;
    }

    private function calculateCVR(Campaign $campaign): float
    {
        $clicks = $this->getClicks($campaign);
        $conversions = $this->getConversions($campaign);
        return $clicks > 0 ? ($conversions / $clicks) * 100 : 0;
    }

    private function calculateROAS(Campaign $campaign): float
    {
        $spend = $this->getSpend($campaign);
        $revenue = DB::table('campaign_events')
            ->where('campaign_id', $campaign->id)
            ->where('event_type', 'conversion')
            ->sum('value');
        return $spend > 0 ? $revenue / $spend : 0;
    }

    private function getActiveTests(Campaign $campaign): Collection
    {
        return AbTest::where('campaign_id', $campaign->id)
            ->where('status', 'running')
            ->with(['variants'])
            ->get()
            ->map(function ($test) {
                return [
                    'name' => $test->name,
                    'type' => $test->type,
                    'improvement' => $test->calculateResults()['improvement']['conversion_rate'],
                    'confidence' => $test->confidence_level * 100,
                ];
            });
    }

    private function getAudienceInsights(Campaign $campaign): array
    {
        $events = DB::table('campaign_events')
            ->where('campaign_id', $campaign->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->get();

        return [
            'total_reach' => $events->where('event_type', 'impression')->count(),
            'unique_users' => $events->unique('user_id')->count(),
            'engagement_rate' => $this->calculateEngagementRate($events),
            'peak_hours' => $this->getPeakHours($events),
            'device_breakdown' => $this->getDeviceBreakdown($events),
            'location_heatmap' => $this->getLocationHeatmap($events),
        ];
    }

    private function getPerformanceAlerts(Campaign $campaign): array
    {
        $alerts = [];
        $metrics = $this->getRealtimeMetrics($campaign);

        // Check for significant metric changes
        if ($metrics['ctr'] < $campaign->target_ctr * 0.8) {
            $alerts[] = [
                'type' => 'warning',
                'metric' => 'CTR',
                'message' => 'CTR is 20% below target',
                'suggestion' => 'Consider reviewing ad creatives or audience targeting',
            ];
        }

        if ($metrics['cvr'] < $campaign->target_cvr * 0.8) {
            $alerts[] = [
                'type' => 'warning',
                'metric' => 'CVR',
                'message' => 'Conversion rate is 20% below target',
                'suggestion' => 'Review landing page or offer',
            ];
        }

        if ($metrics['roas'] < $campaign->target_roas * 0.8) {
            $alerts[] = [
                'type' => 'danger',
                'metric' => 'ROAS',
                'message' => 'ROAS is significantly below target',
                'suggestion' => 'Consider pausing campaign or adjusting bidding strategy',
            ];
        }

        return $alerts;
    }

    private function calculateEngagementRate(Collection $events): float
    {
        $impressions = $events->where('event_type', 'impression')->count();
        $engagements = $events->whereIn('event_type', ['click', 'like', 'share', 'comment'])->count();
        return $impressions > 0 ? ($engagements / $impressions) * 100 : 0;
    }

    private function getPeakHours(Collection $events): array
    {
        return $events->groupBy(function ($event) {
            return \Carbon\Carbon::parse($event->created_at)->format('H');
        })->map->count()->toArray();
    }

    private function getDeviceBreakdown(Collection $events): array
    {
        return $events->groupBy('user_attributes->device')->map->count()->toArray();
    }

    private function getLocationHeatmap(Collection $events): array
    {
        return $events->groupBy('user_attributes->location')->map->count()->toArray();
    }
}
