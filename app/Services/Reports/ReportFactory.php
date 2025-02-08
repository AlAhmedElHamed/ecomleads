<?php

namespace App\Services\Reports;

use App\Models\ReportTemplate;

class ReportFactory
{
    private LeadsReportService $leadsReportService;
    private ActivitiesReportService $activitiesReportService;
    private PerformanceReportService $performanceReportService;
    private FinancialReportService $financialReportService;

    public function __construct(
        LeadsReportService $leadsReportService,
        ActivitiesReportService $activitiesReportService,
        PerformanceReportService $performanceReportService,
        FinancialReportService $financialReportService
    ) {
        $this->leadsReportService = $leadsReportService;
        $this->activitiesReportService = $activitiesReportService;
        $this->performanceReportService = $performanceReportService;
        $this->financialReportService = $financialReportService;
    }

    public function createReport(ReportTemplate $template, array $filterValues): array
    {
        return match ($template->type) {
            'leads' => $this->leadsReportService->fetchData($template, $filterValues),
            'activities' => $this->activitiesReportService->fetchData($template, $filterValues),
            'performance' => $this->performanceReportService->fetchData($template, $filterValues),
            'financial' => $this->financialReportService->fetchData($template, $filterValues),
            default => throw new \InvalidArgumentException("Unsupported report type: {$template->type}"),
        };
    }

    public function getDefaultTemplate(string $type, string $category): array
    {
        return match ($type) {
            'leads' => $this->getLeadsTemplate($category),
            'activities' => $this->getActivitiesTemplate($category),
            'performance' => $this->getPerformanceTemplate($category),
            'financial' => $this->getFinancialTemplate($category),
            default => throw new \InvalidArgumentException("Unsupported report type: {$type}"),
        };
    }

    protected function getLeadsTemplate(string $category): array
    {
        return match ($category) {
            'conversion' => [
                'fields' => [
                    ['key' => 'date', 'label' => 'Date', 'type' => 'date'],
                    ['key' => 'status', 'label' => 'Status'],
                    ['key' => 'total', 'label' => 'Total Leads', 'type' => 'number'],
                    ['key' => 'converted', 'label' => 'Converted', 'type' => 'number'],
                    ['key' => 'conversion_rate', 'label' => 'Conversion Rate', 'type' => 'percentage'],
                    ['key' => 'avg_conversion_time', 'label' => 'Avg. Time to Convert', 'type' => 'duration'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                    ['key' => 'source', 'label' => 'Source', 'type' => 'select'],
                ],
                'calculations' => [
                    ['key' => 'total_leads', 'label' => 'Total Leads', 'type' => 'sum', 'field' => 'total'],
                    ['key' => 'total_converted', 'label' => 'Total Converted', 'type' => 'sum', 'field' => 'converted'],
                    ['key' => 'overall_conversion_rate', 'label' => 'Overall Conversion Rate', 'type' => 'percentage', 'formula' => 'total_converted/total_leads'],
                ],
            ],
            'source' => [
                'fields' => [
                    ['key' => 'source', 'label' => 'Source'],
                    ['key' => 'total_leads', 'label' => 'Total Leads', 'type' => 'number'],
                    ['key' => 'converted_leads', 'label' => 'Converted Leads', 'type' => 'number'],
                    ['key' => 'conversion_rate', 'label' => 'Conversion Rate', 'type' => 'percentage'],
                    ['key' => 'avg_score', 'label' => 'Average Score', 'type' => 'number'],
                    ['key' => 'total_value', 'label' => 'Total Value', 'type' => 'currency'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                ],
            ],
            default => throw new \InvalidArgumentException("Unsupported leads report category: {$category}"),
        };
    }

    protected function getActivitiesTemplate(string $category): array
    {
        return match ($category) {
            'engagement' => [
                'fields' => [
                    ['key' => 'date', 'label' => 'Date', 'type' => 'date'],
                    ['key' => 'type', 'label' => 'Activity Type'],
                    ['key' => 'unique_users', 'label' => 'Unique Users', 'type' => 'number'],
                    ['key' => 'total_activities', 'label' => 'Total Activities', 'type' => 'number'],
                    ['key' => 'avg_duration', 'label' => 'Average Duration', 'type' => 'duration'],
                    ['key' => 'success_rate', 'label' => 'Success Rate', 'type' => 'percentage'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                    ['key' => 'activity_type', 'label' => 'Activity Type', 'type' => 'select'],
                ],
            ],
            'performance' => [
                'fields' => [
                    ['key' => 'user_name', 'label' => 'User'],
                    ['key' => 'team_name', 'label' => 'Team'],
                    ['key' => 'total_sessions', 'label' => 'Total Sessions', 'type' => 'number'],
                    ['key' => 'avg_session_duration', 'label' => 'Avg Session Duration', 'type' => 'duration'],
                    ['key' => 'total_actions', 'label' => 'Total Actions', 'type' => 'number'],
                    ['key' => 'actions_per_session', 'label' => 'Actions per Session', 'type' => 'number'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                ],
            ],
            default => throw new \InvalidArgumentException("Unsupported activities report category: {$category}"),
        };
    }

    protected function getPerformanceTemplate(string $category): array
    {
        return match ($category) {
            'team_metrics' => [
                'fields' => [
                    ['key' => 'team_name', 'label' => 'Team'],
                    ['key' => 'total_leads', 'label' => 'Total Leads', 'type' => 'number'],
                    ['key' => 'converted_leads', 'label' => 'Converted Leads', 'type' => 'number'],
                    ['key' => 'conversion_rate', 'label' => 'Conversion Rate', 'type' => 'percentage'],
                    ['key' => 'total_value', 'label' => 'Total Value', 'type' => 'currency'],
                    ['key' => 'active_users', 'label' => 'Active Users', 'type' => 'number'],
                    ['key' => 'activities_per_user', 'label' => 'Activities per User', 'type' => 'number'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                ],
            ],
            'efficiency_metrics' => [
                'fields' => [
                    ['key' => 'user_name', 'label' => 'User'],
                    ['key' => 'team_name', 'label' => 'Team'],
                    ['key' => 'leads_per_active_day', 'label' => 'Leads per Day', 'type' => 'number'],
                    ['key' => 'conversions_per_active_day', 'label' => 'Conversions per Day', 'type' => 'number'],
                    ['key' => 'value_per_active_day', 'label' => 'Value per Day', 'type' => 'currency'],
                    ['key' => 'time_per_lead', 'label' => 'Time per Lead', 'type' => 'duration'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                ],
            ],
            default => throw new \InvalidArgumentException("Unsupported performance report category: {$category}"),
        };
    }

    protected function getFinancialTemplate(string $category): array
    {
        return match ($category) {
            'revenue' => [
                'fields' => [
                    ['key' => 'date', 'label' => 'Date', 'type' => 'date'],
                    ['key' => 'team_name', 'label' => 'Team'],
                    ['key' => 'source', 'label' => 'Source'],
                    ['key' => 'converted_leads', 'label' => 'Converted Leads', 'type' => 'number'],
                    ['key' => 'total_value', 'label' => 'Total Value', 'type' => 'currency'],
                    ['key' => 'avg_value', 'label' => 'Average Value', 'type' => 'currency'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                    ['key' => 'source', 'label' => 'Source', 'type' => 'select'],
                ],
            ],
            'roi' => [
                'fields' => [
                    ['key' => 'month', 'label' => 'Month', 'type' => 'month'],
                    ['key' => 'source', 'label' => 'Source'],
                    ['key' => 'metrics.revenue', 'label' => 'Revenue', 'type' => 'currency'],
                    ['key' => 'metrics.cost', 'label' => 'Cost', 'type' => 'currency'],
                    ['key' => 'metrics.profit', 'label' => 'Profit', 'type' => 'currency'],
                    ['key' => 'metrics.roi', 'label' => 'ROI', 'type' => 'percentage'],
                    ['key' => 'metrics.converted_leads', 'label' => 'Converted Leads', 'type' => 'number'],
                    ['key' => 'metrics.cost_per_conversion', 'label' => 'Cost per Conversion', 'type' => 'currency'],
                ],
                'filters' => [
                    ['key' => 'date_from', 'label' => 'From Date', 'type' => 'date'],
                    ['key' => 'date_to', 'label' => 'To Date', 'type' => 'date'],
                    ['key' => 'team_id', 'label' => 'Team', 'type' => 'select'],
                    ['key' => 'source', 'label' => 'Source', 'type' => 'select'],
                ],
            ],
            default => throw new \InvalidArgumentException("Unsupported financial report category: {$category}"),
        };
    }
}
