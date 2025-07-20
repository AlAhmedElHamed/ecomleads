<?php

declare(strict_types=1);

namespace App\Services\Performance;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PerformanceMetricsService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getTeamROI(Team $team, array $filters = []): array
    {
        $cacheKey = "team:{$team->id}:roi:" . md5(json_encode($filters));

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team, $filters) {
            $query = DB::table('campaigns')
                ->where('team_id', $team->id)
                ->where('status', 'completed');

            if (isset($filters['start_date'])) {
                $query->where('end_date', '>=', $filters['start_date']);
            }

            if (isset($filters['end_date'])) {
                $query->where('end_date', '<=', $filters['end_date']);
            }

            $campaigns = $query->get();

            $totalCost = $campaigns->sum('budget_spent');
            $totalRevenue = $this->calculateCampaignRevenue($campaigns->pluck('id'));
            $roi = $totalCost > 0 ? (($totalRevenue - $totalCost) / $totalCost) * 100 : 0;

            return [
                'total_cost' => $totalCost,
                'total_revenue' => $totalRevenue,
                'roi_percentage' => round($roi, 2),
                'campaigns_count' => $campaigns->count(),
                'breakdown' => [
                    'by_channel' => $this->getROIByChannel($campaigns),
                    'by_campaign_type' => $this->getROIByCampaignType($campaigns),
                    'monthly_trend' => $this->getMonthlyROITrend($campaigns)
                ]
            ];
        });
    }

    public function getCampaignPerformance(Team $team, array $filters = []): array
    {
        $cacheKey = "team:{$team->id}:campaign_performance:" . md5(json_encode($filters));

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team, $filters) {
            $query = Campaign::where('team_id', $team->id);

            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (isset($filters['channel'])) {
                $query->where('channel', $filters['channel']);
            }

            if (isset($filters['start_date'])) {
                $query->where('start_date', '>=', $filters['start_date']);
            }

            if (isset($filters['end_date'])) {
                $query->where('end_date', '<=', $filters['end_date']);
            }

            $campaigns = $query->with(['leads', 'conversions'])->get();

            return [
                'summary' => [
                    'total_campaigns' => $campaigns->count(),
                    'active_campaigns' => $campaigns->where('status', 'active')->count(),
                    'total_spend' => $campaigns->sum('budget_spent'),
                    'total_leads' => $campaigns->sum('leads_count'),
                    'total_conversions' => $campaigns->sum('conversions_count')
                ],
                'metrics' => [
                    'average_cpl' => $this->calculateAverageCPL($campaigns),
                    'average_cpc' => $this->calculateAverageCPC($campaigns),
                    'conversion_rate' => $this->calculateConversionRate($campaigns),
                    'engagement_rate' => $this->calculateEngagementRate($campaigns)
                ],
                'trends' => [
                    'daily_leads' => $this->getDailyLeadsTrend($campaigns),
                    'daily_spend' => $this->getDailySpendTrend($campaigns),
                    'conversion_trend' => $this->getConversionTrend($campaigns)
                ],
                'top_performing' => [
                    'by_leads' => $this->getTopCampaignsByLeads($campaigns),
                    'by_conversions' => $this->getTopCampaignsByConversions($campaigns),
                    'by_roi' => $this->getTopCampaignsByROI($campaigns)
                ]
            ];
        });
    }

    public function getTeamMemberPerformance(Team $team, array $filters = []): array
    {
        $cacheKey = "team:{$team->id}:member_performance:" . md5(json_encode($filters));

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team, $filters) {
            $query = $team->users();

            if (isset($filters['role'])) {
                $query->where('role', $filters['role']);
            }

            $members = $query->get();

            return [
                'summary' => [
                    'total_members' => $members->count(),
                    'active_members' => $members->where('status', 'active')->count()
                ],
                'metrics' => [
                    'leads_generated' => $this->getMemberLeadsMetrics($members),
                    'conversion_rates' => $this->getMemberConversionRates($members),
                    'response_times' => $this->getMemberResponseTimes($members),
                    'activity_scores' => $this->getMemberActivityScores($members)
                ],
                'rankings' => [
                    'by_leads' => $this->getMemberRankingsByLeads($members),
                    'by_conversions' => $this->getMemberRankingsByConversions($members),
                    'by_response_time' => $this->getMemberRankingsByResponseTime($members)
                ],
                'trends' => [
                    'weekly_performance' => $this->getWeeklyMemberPerformance($members),
                    'monthly_trends' => $this->getMonthlyMemberTrends($members)
                ]
            ];
        });
    }

    private function calculateCampaignRevenue(Collection $campaignIds): float
    {
        return DB::table('conversions')
            ->whereIn('campaign_id', $campaignIds)
            ->sum('revenue');
    }

    private function getROIByChannel(Collection $campaigns): array
    {
        return $campaigns->groupBy('channel')
            ->map(function ($channelCampaigns) {
                $cost = $channelCampaigns->sum('budget_spent');
                $revenue = $this->calculateCampaignRevenue($channelCampaigns->pluck('id'));
                $roi = $cost > 0 ? (($revenue - $cost) / $cost) * 100 : 0;

                return [
                    'cost' => $cost,
                    'revenue' => $revenue,
                    'roi' => round($roi, 2)
                ];
            })->toArray();
    }

    private function getROIByCampaignType(Collection $campaigns): array
    {
        return $campaigns->groupBy('type')
            ->map(function ($typeCampaigns) {
                $cost = $typeCampaigns->sum('budget_spent');
                $revenue = $this->calculateCampaignRevenue($typeCampaigns->pluck('id'));
                $roi = $cost > 0 ? (($revenue - $cost) / $cost) * 100 : 0;

                return [
                    'cost' => $cost,
                    'revenue' => $revenue,
                    'roi' => round($roi, 2)
                ];
            })->toArray();
    }

    private function getMonthlyROITrend(Collection $campaigns): array
    {
        return $campaigns->groupBy(function ($campaign) {
            return Carbon::parse($campaign->end_date)->format('Y-m');
        })->map(function ($monthCampaigns) {
            $cost = $monthCampaigns->sum('budget_spent');
            $revenue = $this->calculateCampaignRevenue($monthCampaigns->pluck('id'));
            $roi = $cost > 0 ? (($revenue - $cost) / $cost) * 100 : 0;

            return [
                'cost' => $cost,
                'revenue' => $revenue,
                'roi' => round($roi, 2)
            ];
        })->toArray();
    }

    private function calculateAverageCPL(Collection $campaigns): float
    {
        $totalLeads = $campaigns->sum('leads_count');
        return $totalLeads > 0 ? $campaigns->sum('budget_spent') / $totalLeads : 0;
    }

    private function calculateAverageCPC(Collection $campaigns): float
    {
        $totalClicks = $campaigns->sum('clicks_count');
        return $totalClicks > 0 ? $campaigns->sum('budget_spent') / $totalClicks : 0;
    }

    private function calculateConversionRate(Collection $campaigns): float
    {
        $totalLeads = $campaigns->sum('leads_count');
        $totalConversions = $campaigns->sum('conversions_count');
        return $totalLeads > 0 ? ($totalConversions / $totalLeads) * 100 : 0;
    }

    private function calculateEngagementRate(Collection $campaigns): float
    {
        $totalImpressions = $campaigns->sum('impressions_count');
        $totalEngagements = $campaigns->sum('engagements_count');
        return $totalImpressions > 0 ? ($totalEngagements / $totalImpressions) * 100 : 0;
    }

    private function getDailyLeadsTrend(Collection $campaigns): array
    {
        return DB::table('leads')
            ->whereIn('campaign_id', $campaigns->pluck('id'))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    private function getDailySpendTrend(Collection $campaigns): array
    {
        return DB::table('campaign_spends')
            ->whereIn('campaign_id', $campaigns->pluck('id'))
            ->select(DB::raw('DATE(date) as date'), DB::raw('SUM(amount) as amount'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('amount', 'date')
            ->toArray();
    }

    private function getConversionTrend(Collection $campaigns): array
    {
        return DB::table('conversions')
            ->whereIn('campaign_id', $campaigns->pluck('id'))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    private function getTopCampaignsByLeads(Collection $campaigns): array
    {
        return $campaigns->sortByDesc('leads_count')
            ->take(5)
            ->map(fn($campaign) => [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'leads_count' => $campaign->leads_count,
                'conversion_rate' => $campaign->conversion_rate
            ])
            ->toArray();
    }

    private function getTopCampaignsByConversions(Collection $campaigns): array
    {
        return $campaigns->sortByDesc('conversions_count')
            ->take(5)
            ->map(fn($campaign) => [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'conversions_count' => $campaign->conversions_count,
                'revenue' => $campaign->revenue
            ])
            ->toArray();
    }

    private function getTopCampaignsByROI(Collection $campaigns): array
    {
        return $campaigns->sortByDesc(function ($campaign) {
                $cost = $campaign->budget_spent;
                $revenue = $campaign->revenue;
                return $cost > 0 ? (($revenue - $cost) / $cost) * 100 : 0;
            })
            ->take(5)
            ->map(fn($campaign) => [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'roi' => round((($campaign->revenue - $campaign->budget_spent) / $campaign->budget_spent) * 100, 2),
                'revenue' => $campaign->revenue
            ])
            ->toArray();
    }

    private function getMemberLeadsMetrics(Collection $members): array
    {
        return $members->mapWithKeys(function ($member) {
            $leads = Lead::where('assigned_to', $member->id)
                ->select(DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted'))
                ->first();

            return [$member->id => [
                'total' => $leads->total,
                'converted' => $leads->converted,
                'conversion_rate' => $leads->total > 0 ? ($leads->converted / $leads->total) * 100 : 0
            ]];
        })->toArray();
    }

    private function getMemberConversionRates(Collection $members): array
    {
        return $members->mapWithKeys(function ($member) {
            $stats = Lead::where('assigned_to', $member->id)
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted'),
                    DB::raw('AVG(CASE WHEN status = "converted" THEN time_to_conversion ELSE NULL END) as avg_time_to_conversion')
                )
                ->first();

            return [$member->id => [
                'conversion_rate' => $stats->total > 0 ? ($stats->converted / $stats->total) * 100 : 0,
                'avg_time_to_conversion' => $stats->avg_time_to_conversion
            ]];
        })->toArray();
    }

    private function getMemberResponseTimes(Collection $members): array
    {
        return $members->mapWithKeys(function ($member) {
            $stats = Lead::where('assigned_to', $member->id)
                ->whereNotNull('first_response_at')
                ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, first_response_at)) as avg_response_time'))
                ->first();

            return [$member->id => round($stats->avg_response_time ?? 0)];
        })->toArray();
    }

    private function getMemberActivityScores(Collection $members): array
    {
        return $members->mapWithKeys(function ($member) {
            $score = $this->calculateMemberActivityScore($member);
            return [$member->id => $score];
        })->toArray();
    }

    private function calculateMemberActivityScore(User $member): int
    {
        $weights = [
            'leads_converted' => 5,
            'responses_within_hour' => 3,
            'daily_activities' => 1
        ];

        $metrics = [
            'leads_converted' => Lead::where('assigned_to', $member->id)
                ->where('status', 'converted')
                ->where('updated_at', '>=', now()->subDays(30))
                ->count(),
            'responses_within_hour' => Lead::where('assigned_to', $member->id)
                ->whereRaw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at) <= 60')
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
            'daily_activities' => DB::table('activity_log')
                ->where('causer_id', $member->id)
                ->where('created_at', '>=', now()->subDays(30))
                ->count()
        ];

        $score = 0;
        foreach ($weights as $metric => $weight) {
            $score += $metrics[$metric] * $weight;
        }

        return $score;
    }

    private function getMemberRankingsByLeads(Collection $members): array
    {
        return $members->map(function ($member) {
                $leads = Lead::where('assigned_to', $member->id)
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count();

                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'leads_count' => $leads
                ];
            })
            ->sortByDesc('leads_count')
            ->values()
            ->toArray();
    }

    private function getMemberRankingsByConversions(Collection $members): array
    {
        return $members->map(function ($member) {
                $conversions = Lead::where('assigned_to', $member->id)
                    ->where('status', 'converted')
                    ->where('updated_at', '>=', now()->subDays(30))
                    ->count();

                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'conversions_count' => $conversions
                ];
            })
            ->sortByDesc('conversions_count')
            ->values()
            ->toArray();
    }

    private function getMemberRankingsByResponseTime(Collection $members): array
    {
        return $members->map(function ($member) {
                $avgResponseTime = Lead::where('assigned_to', $member->id)
                    ->whereNotNull('first_response_at')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, first_response_at)) as avg_time'))
                    ->first()
                    ->avg_time ?? 0;

                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'avg_response_time' => round($avgResponseTime)
                ];
            })
            ->sortBy('avg_response_time')
            ->values()
            ->toArray();
    }

    private function getWeeklyMemberPerformance(Collection $members): array
    {
        $startDate = now()->startOfWeek();
        $endDate = now()->endOfWeek();

        return $members->mapWithKeys(function ($member) use ($startDate, $endDate) {
            $dailyStats = Lead::where('assigned_to', $member->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as leads_count'),
                    DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as conversions_count')
                )
                ->groupBy('date')
                ->get();

            return [$member->id => $dailyStats];
        })->toArray();
    }

    private function getMonthlyMemberTrends(Collection $members): array
    {
        $startDate = now()->startOfMonth()->subMonths(5);
        $endDate = now()->endOfMonth();

        return $members->mapWithKeys(function ($member) use ($startDate, $endDate) {
            $monthlyStats = Lead::where('assigned_to', $member->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as leads_count'),
                    DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as conversions_count')
                )
                ->groupBy('month')
                ->get();

            return [$member->id => $monthlyStats];
        })->toArray();
    }
}
