<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\ReportTemplate;
use App\Models\ReportSchedule;
use Illuminate\Database\Seeder;

class ReportsSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $reportTypes = [
            'campaign_performance',
            'lead_analytics',
            'budget_tracking',
            'social_media_metrics',
            'conversion_funnel',
        ];

        foreach ($teams as $team) {
            foreach ($reportTypes as $type) {
                // Create report
                $report = ReportTemplate::create([
                    'team_id' => $team->id,
                    'name' => $this->getReportName($type),
                    'description' => $this->getReportDescription($type),
                    'type' => $type,
                    'status' => 'active',
                    'filters' => json_encode($this->getReportFilters($type)),
                    'metrics' => json_encode($this->getReportMetrics($type)),
                    'visualizations' => json_encode($this->getReportVisualizations($type)),
                    'date_range' => json_encode([
                        'type' => 'last_30_days',
                        'custom_start' => null,
                        'custom_end' => null,
                    ]),
                    'settings' => json_encode([
                        'show_comparison' => true,
                        'comparison_period' => 'previous_period',
                        'currency' => 'USD',
                        'timezone' => 'UTC',
                    ]),

                ]);

                // Create report schedule
                if (rand(0, 1)) {
                    ReportSchedule::create([
                        'report_template_id' => $report->id,
                        'user_id' => 1, // Assuming admin user with ID 1
                        'team_id' => $team->id,
                        'name' => $this->getReportName($type) . ' Schedule',
                        'frequency' => ['daily', 'weekly', 'monthly'][array_rand([0,1,2])],
                        'schedule_config' => json_encode([
                            'time' => '09:00',
                            'days' => [rand(1, 7)], // For weekly reports
                            'dates' => [rand(1, 28)], // For monthly reports
                        ]),
                        'delivery_config' => json_encode([
                            'recipients' => [
                                ['email' => 'team@example.com', 'name' => 'Team'],
                                ['email' => 'manager@example.com', 'name' => 'Manager'],
                            ],
                            'format' => ['pdf', 'excel'][array_rand([0,1])],
                        ]),
                        'filter_values' => json_encode([
                            'date_range' => 'last_30_days',
                            'platforms' => ['facebook', 'instagram'],
                        ]),
                        'last_run_at' => now()->subDay(),
                        'next_run_at' => now()->addDay(),
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    private function getReportName(string $type): string
    {
        return match($type) {
            'campaign_performance' => 'Campaign Performance Overview',
            'lead_analytics' => 'Lead Generation Analytics',
            'budget_tracking' => 'Marketing Budget Analysis',
            'social_media_metrics' => 'Social Media Performance',
            'conversion_funnel' => 'Conversion Funnel Analysis',
            default => 'Custom Report',
        };
    }

    private function getReportDescription(string $type): string
    {
        return match($type) {
            'campaign_performance' => 'Comprehensive analysis of campaign performance across all channels',
            'lead_analytics' => 'Detailed insights into lead generation and qualification metrics',
            'budget_tracking' => 'Track marketing spend and ROI across campaigns and channels',
            'social_media_metrics' => 'Analysis of social media engagement and performance metrics',
            'conversion_funnel' => 'Track user journey and conversion rates through the sales funnel',
            default => 'Custom report analysis',
        };
    }

    private function getReportFilters(string $type): array
    {
        $baseFilters = [
            'date_range' => true,
            'platforms' => true,
        ];

        return match($type) {
            'campaign_performance' => [
                ...$baseFilters,
                'campaign_type' => true,
                'campaign_status' => true,
                'objective' => true,
            ],
            'lead_analytics' => [
                ...$baseFilters,
                'lead_source' => true,
                'lead_status' => true,
                'form_type' => true,
            ],
            'budget_tracking' => [
                ...$baseFilters,
                'budget_type' => true,
                'spend_category' => true,
                'campaign_id' => true,
            ],
            'social_media_metrics' => [
                ...$baseFilters,
                'content_type' => true,
                'post_type' => true,
                'engagement_type' => true,
            ],
            'conversion_funnel' => [
                ...$baseFilters,
                'funnel_stage' => true,
                'source' => true,
                'user_type' => true,
            ],
            default => $baseFilters,
        };
    }

    private function getReportMetrics(string $type): array
    {
        $baseMetrics = [
            'impressions' => true,
            'clicks' => true,
            'ctr' => true,
            'spend' => true,
        ];

        return match($type) {
            'campaign_performance' => [
                ...$baseMetrics,
                'conversions' => true,
                'cost_per_conversion' => true,
                'conversion_rate' => true,
                'roas' => true,
            ],
            'lead_analytics' => [
                'leads_generated' => true,
                'qualified_leads' => true,
                'conversion_rate' => true,
                'cost_per_lead' => true,
                'lead_quality_score' => true,
            ],
            'budget_tracking' => [
                'total_spend' => true,
                'remaining_budget' => true,
                'spend_rate' => true,
                'roi' => true,
                'cost_per_result' => true,
            ],
            'social_media_metrics' => [
                'followers' => true,
                'engagement_rate' => true,
                'reach' => true,
                'interactions' => true,
                'sentiment_score' => true,
            ],
            'conversion_funnel' => [
                'visitors' => true,
                'leads' => true,
                'opportunities' => true,
                'customers' => true,
                'conversion_rates' => true,
            ],
            default => $baseMetrics,
        };
    }

    private function getReportVisualizations(string $type): array
    {
        $baseCharts = [
            'time_series' => [
                'type' => 'line',
                'metrics' => ['impressions', 'clicks'],
            ],
        ];

        return match($type) {
            'campaign_performance' => [
                ...$baseCharts,
                'performance_by_campaign' => [
                    'type' => 'bar',
                    'metrics' => ['conversions', 'cost_per_conversion'],
                ],
                'roas_trend' => [
                    'type' => 'line',
                    'metrics' => ['roas'],
                ],
            ],
            'lead_analytics' => [
                'leads_by_source' => [
                    'type' => 'pie',
                    'metrics' => ['leads_generated'],
                ],
                'conversion_funnel' => [
                    'type' => 'funnel',
                    'metrics' => ['visitors', 'leads', 'qualified_leads'],
                ],
            ],
            'budget_tracking' => [
                'spend_by_platform' => [
                    'type' => 'bar',
                    'metrics' => ['spend'],
                ],
                'budget_utilization' => [
                    'type' => 'gauge',
                    'metrics' => ['spend_rate'],
                ],
            ],
            'social_media_metrics' => [
                'engagement_by_platform' => [
                    'type' => 'radar',
                    'metrics' => ['engagement_rate'],
                ],
                'sentiment_analysis' => [
                    'type' => 'pie',
                    'metrics' => ['sentiment_score'],
                ],
            ],
            'conversion_funnel' => [
                'funnel_stages' => [
                    'type' => 'funnel',
                    'metrics' => ['visitors', 'leads', 'opportunities', 'customers'],
                ],
                'conversion_by_source' => [
                    'type' => 'bar',
                    'metrics' => ['conversion_rates'],
                ],
            ],
            default => $baseCharts,
        };
    }
}
