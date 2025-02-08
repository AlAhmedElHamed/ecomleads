<?php

namespace App\Services\Analytics;

use App\Models\Lead;
use App\Models\LeadScore;
use App\Models\Campaign;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeadAnalyticsService
{
    public function getLeadQualityMetrics(Team $team, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = LeadScore::query()
            ->join('leads', 'lead_scores.lead_id', '=', 'leads.id')
            ->join('campaigns', 'leads.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $team->id);

        if ($startDate) {
            $query->where('leads.created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('leads.created_at', '<=', $endDate);
        }

        $qualityDistribution = $query->select(
            DB::raw('
                CASE 
                    WHEN total_score >= 80 THEN "hot"
                    WHEN total_score >= 50 THEN "warm"
                    ELSE "cold"
                END as quality_level
            '),
            DB::raw('COUNT(*) as count'),
            DB::raw('AVG(total_score) as average_score')
        )
        ->groupBy('quality_level')
        ->get()
        ->keyBy('quality_level');

        $totalLeads = $qualityDistribution->sum('count');

        return [
            'distribution' => $qualityDistribution->map(function ($item) use ($totalLeads) {
                return [
                    'count' => $item->count,
                    'percentage' => round(($item->count / $totalLeads) * 100, 2),
                    'average_score' => round($item->average_score, 2),
                ];
            })->toArray(),
            'total_leads' => $totalLeads,
            'average_score' => round($qualityDistribution->avg('average_score'), 2),
        ];
    }

    public function getQualityTrends(Team $team, int $days = 30): array
    {
        $startDate = now()->subDays($days);

        return LeadScore::query()
            ->join('leads', 'lead_scores.lead_id', '=', 'leads.id')
            ->join('campaigns', 'leads.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $team->id)
            ->where('leads.created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(leads.created_at) as date'),
                DB::raw('
                    CASE 
                        WHEN total_score >= 80 THEN "hot"
                        WHEN total_score >= 50 THEN "warm"
                        ELSE "cold"
                    END as quality_level
                '),
                DB::raw('COUNT(*) as count'),
                DB::raw('AVG(total_score) as average_score')
            )
            ->groupBy('date', 'quality_level')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($dayData) {
                return $dayData->keyBy('quality_level')->map(function ($item) {
                    return [
                        'count' => $item->count,
                        'average_score' => round($item->average_score, 2),
                    ];
                })->toArray();
            })
            ->toArray();
    }

    public function getTopPerformingRules(Team $team, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = LeadScore::query()
            ->join('leads', 'lead_scores.lead_id', '=', 'leads.id')
            ->join('campaigns', 'leads.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $team->id)
            ->whereNotNull('rule_matches');

        if ($startDate) {
            $query->where('leads.created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('leads.created_at', '<=', $endDate);
        }

        $ruleMatches = $query->get()
            ->flatMap(function ($score) {
                return $score->rule_matches;
            })
            ->groupBy('rule_id')
            ->map(function ($matches) {
                return [
                    'rule_name' => $matches->first()['rule_name'],
                    'matches' => $matches->count(),
                    'total_score' => $matches->sum('score'),
                    'average_score' => round($matches->avg('score'), 2),
                ];
            })
            ->sortByDesc('matches')
            ->take(10)
            ->values()
            ->toArray();

        return $ruleMatches;
    }

    public function getCampaignQualityComparison(Team $team, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = Campaign::query()
            ->where('team_id', $team->id)
            ->with(['leads' => function ($query) use ($startDate, $endDate) {
                $query->with('score')
                    ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
                    ->when($endDate, fn($q) => $q->where('created_at', '<=', $endDate));
            }]);

        return $query->get()
            ->map(function ($campaign) {
                $leads = $campaign->leads;
                $totalLeads = $leads->count();
                
                if ($totalLeads === 0) {
                    return [
                        'campaign_id' => $campaign->id,
                        'campaign_name' => $campaign->name,
                        'total_leads' => 0,
                        'average_score' => 0,
                        'quality_distribution' => [
                            'hot' => 0,
                            'warm' => 0,
                            'cold' => 0,
                        ],
                    ];
                }

                $qualityDistribution = $leads
                    ->groupBy(function ($lead) {
                        $score = $lead->score->total_score ?? 0;
                        return match(true) {
                            $score >= 80 => 'hot',
                            $score >= 50 => 'warm',
                            default => 'cold',
                        };
                    })
                    ->map(function ($leads) use ($totalLeads) {
                        return round(($leads->count() / $totalLeads) * 100, 2);
                    })
                    ->toArray();

                return [
                    'campaign_id' => $campaign->id,
                    'campaign_name' => $campaign->name,
                    'total_leads' => $totalLeads,
                    'average_score' => round($leads->avg('score.total_score'), 2),
                    'quality_distribution' => $qualityDistribution,
                ];
            })
            ->sortByDesc('average_score')
            ->values()
            ->toArray();
    }

    public function getLeadQualityInsights(Team $team): array
    {
        $lastMonth = now()->subMonth();
        $lastWeek = now()->subWeek();

        $monthlyMetrics = $this->getLeadQualityMetrics($team, $lastMonth);
        $weeklyMetrics = $this->getLeadQualityMetrics($team, $lastWeek);
        $trends = $this->getQualityTrends($team, 30);
        $topRules = $this->getTopPerformingRules($team, $lastMonth);
        $campaignComparison = $this->getCampaignQualityComparison($team, $lastMonth);

        return [
            'monthly_metrics' => $monthlyMetrics,
            'weekly_metrics' => $weeklyMetrics,
            'trends' => $trends,
            'top_rules' => $topRules,
            'campaign_comparison' => $campaignComparison,
            'insights' => $this->generateInsights(
                $monthlyMetrics,
                $weeklyMetrics,
                $trends,
                $campaignComparison
            ),
        ];
    }

    protected function generateInsights(
        array $monthlyMetrics,
        array $weeklyMetrics,
        array $trends,
        array $campaignComparison
    ): array {
        $insights = [];

        // Quality distribution insights
        $hotLeadsPercentage = $weeklyMetrics['distribution']['hot']['percentage'] ?? 0;
        if ($hotLeadsPercentage < 20) {
            $insights[] = [
                'type' => 'warning',
                'message' => "Low percentage of high-quality leads ({$hotLeadsPercentage}%). Consider reviewing lead generation strategies.",
            ];
        }

        // Score trends insights
        $recentTrends = array_slice($trends, -7, 7, true);
        $averageScores = array_map(function ($day) {
            return array_sum(array_column($day, 'average_score')) / count($day);
        }, $recentTrends);

        if (end($averageScores) < reset($averageScores)) {
            $insights[] = [
                'type' => 'alert',
                'message' => 'Declining lead quality trend observed over the past week. Investigate potential causes.',
            ];
        }

        // Campaign performance insights
        $topCampaign = reset($campaignComparison);
        $bottomCampaign = end($campaignComparison);
        
        if ($topCampaign && $bottomCampaign) {
            $scoreDiff = $topCampaign['average_score'] - $bottomCampaign['average_score'];
            if ($scoreDiff > 20) {
                $insights[] = [
                    'type' => 'opportunity',
                    'message' => "Significant quality gap ({$scoreDiff} points) between best and worst performing campaigns. Consider applying successful strategies from {$topCampaign['campaign_name']} to other campaigns.",
                ];
            }
        }

        return $insights;
    }
}
