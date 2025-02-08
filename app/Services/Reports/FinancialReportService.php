<?php

namespace App\Services\Reports;

use App\Models\Lead;
use App\Models\ReportTemplate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    public function fetchData(ReportTemplate $template, array $filterValues): array
    {
        return match ($template->category) {
            'revenue' => $this->fetchRevenueData($filterValues),
            'pipeline' => $this->fetchPipelineData($filterValues),
            'forecasting' => $this->fetchForecastingData($filterValues),
            'roi' => $this->fetchROIData($filterValues),
            default => throw new \InvalidArgumentException("Unsupported financial report category: {$template->category}"),
        };
    }

    protected function fetchRevenueData(array $filterValues): array
    {
        return DB::table('leads')
            ->select([
                DB::raw('DATE(converted_at) as date'),
                'teams.name as team_name',
                'source',
                DB::raw('COUNT(*) as converted_leads'),
                DB::raw('SUM(value) as total_value'),
                DB::raw('AVG(value) as avg_value'),
                DB::raw('MIN(value) as min_value'),
                DB::raw('MAX(value) as max_value')
            ])
            ->join('teams', 'leads.team_id', '=', 'teams.id')
            ->whereNotNull('converted_at')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('converted_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('converted_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('leads.team_id', $filterValues['team_id']);
            })
            ->when(isset($filterValues['source']), function (Builder $query) use ($filterValues) {
                $query->where('source', $filterValues['source']);
            })
            ->groupBy('date', 'teams.name', 'source')
            ->orderBy('date')
            ->get()
            ->map(function ($row) {
                $row->value_distribution = [
                    'min' => $row->min_value,
                    'max' => $row->max_value,
                    'avg' => $row->avg_value,
                    'total' => $row->total_value,
                ];
                return $row;
            })
            ->toArray();
    }

    protected function fetchPipelineData(array $filterValues): array
    {
        return DB::table('leads')
            ->select([
                'status',
                DB::raw('COUNT(*) as lead_count'),
                DB::raw('SUM(value) as total_value'),
                DB::raw('AVG(value) as avg_value'),
                DB::raw('MIN(value) as min_value'),
                DB::raw('MAX(value) as max_value'),
                DB::raw('AVG(score) as avg_score'),
                DB::raw('AVG(TIMESTAMPDIFF(DAY, created_at, IFNULL(converted_at, NOW()))) as avg_age')
            ])
            ->whereNull('converted_at')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->when(isset($filterValues['source']), function (Builder $query) use ($filterValues) {
                $query->where('source', $filterValues['source']);
            })
            ->groupBy('status')
            ->get()
            ->map(function ($row) {
                $row->value_distribution = [
                    'min' => $row->min_value,
                    'max' => $row->max_value,
                    'avg' => $row->avg_value,
                    'total' => $row->total_value,
                ];
                return $row;
            })
            ->toArray();
    }

    protected function fetchForecastingData(array $filterValues): array
    {
        // Calculate historical conversion rates and average values
        $historical = DB::table('leads')
            ->select([
                'source',
                'status',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('COUNT(CASE WHEN converted_at IS NOT NULL THEN 1 END) as converted_leads'),
                DB::raw('AVG(CASE WHEN converted_at IS NOT NULL THEN value ELSE 0 END) as avg_converted_value'),
                DB::raw('AVG(CASE WHEN converted_at IS NOT NULL THEN TIMESTAMPDIFF(DAY, created_at, converted_at) ELSE NULL END) as avg_conversion_time')
            ])
            ->where('created_at', '>=', Carbon::parse($filterValues['date_from'] ?? now()->subMonths(3)))
            ->where('created_at', '<=', Carbon::parse($filterValues['date_to'] ?? now()))
            ->groupBy('source', 'status')
            ->get();

        // Get current pipeline
        $pipeline = DB::table('leads')
            ->select([
                'source',
                'status',
                'value',
                'score',
                DB::raw('TIMESTAMPDIFF(DAY, created_at, NOW()) as age')
            ])
            ->whereNull('converted_at')
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->get();

        // Calculate forecasts
        $forecasts = [];
        foreach ($pipeline as $lead) {
            $historicalMetrics = $historical
                ->where('source', $lead->source)
                ->where('status', $lead->status)
                ->first();

            if (!$historicalMetrics) {
                continue;
            }

            $conversionRate = $historicalMetrics->total_leads > 0 ? 
                ($historicalMetrics->converted_leads / $historicalMetrics->total_leads) : 0;

            $timeToConversion = max(0, $historicalMetrics->avg_conversion_time - $lead->age);

            $probability = $conversionRate * ($lead->score / 100);

            $forecast = [
                'expected_value' => $lead->value * $probability,
                'probability' => $probability * 100,
                'expected_days_to_conversion' => $timeToConversion,
                'confidence_score' => $lead->score,
            ];

            $month = Carbon::now()->addDays($timeToConversion)->format('Y-m');
            
            if (!isset($forecasts[$month])) {
                $forecasts[$month] = [
                    'month' => $month,
                    'total_expected_value' => 0,
                    'lead_count' => 0,
                    'high_confidence_value' => 0,
                    'medium_confidence_value' => 0,
                    'low_confidence_value' => 0,
                ];
            }

            $forecasts[$month]['total_expected_value'] += $forecast['expected_value'];
            $forecasts[$month]['lead_count']++;

            if ($lead->score >= 75) {
                $forecasts[$month]['high_confidence_value'] += $forecast['expected_value'];
            } elseif ($lead->score >= 50) {
                $forecasts[$month]['medium_confidence_value'] += $forecast['expected_value'];
            } else {
                $forecasts[$month]['low_confidence_value'] += $forecast['expected_value'];
            }
        }

        return array_values($forecasts);
    }

    protected function fetchROIData(array $filterValues): array
    {
        // Get revenue data
        $revenue = DB::table('leads')
            ->select([
                DB::raw('DATE_FORMAT(converted_at, "%Y-%m") as month'),
                'source',
                DB::raw('COUNT(*) as converted_leads'),
                DB::raw('SUM(value) as total_revenue')
            ])
            ->whereNotNull('converted_at')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('converted_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('converted_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->groupBy('month', 'source')
            ->get();

        // Get cost data (this would come from your cost tracking system)
        $costs = DB::table('marketing_costs')
            ->select([
                'month',
                'source',
                'amount as cost'
            ])
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('month', '>=', Carbon::parse($filterValues['date_from'])->format('Y-m'));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('month', '<=', Carbon::parse($filterValues['date_to'])->format('Y-m'));
            })
            ->get();

        // Calculate ROI metrics
        $results = [];
        foreach ($revenue as $rev) {
            $cost = $costs
                ->where('month', $rev->month)
                ->where('source', $rev->source)
                ->first();

            $costAmount = $cost->cost ?? 0;
            $profit = $rev->total_revenue - $costAmount;
            $roi = $costAmount > 0 ? ($profit / $costAmount) * 100 : 0;

            $results[] = [
                'month' => $rev->month,
                'source' => $rev->source,
                'metrics' => [
                    'revenue' => $rev->total_revenue,
                    'cost' => $costAmount,
                    'profit' => $profit,
                    'roi' => $roi,
                    'converted_leads' => $rev->converted_leads,
                    'cost_per_conversion' => $rev->converted_leads > 0 ? 
                        $costAmount / $rev->converted_leads : 0,
                    'revenue_per_conversion' => $rev->converted_leads > 0 ? 
                        $rev->total_revenue / $rev->converted_leads : 0,
                ],
                'trends' => [
                    'previous_month' => $this->calculateTrend($results, $rev->month, $rev->source),
                ],
            ];
        }

        return $results;
    }

    protected function calculateTrend(array $results, string $currentMonth, string $source): array
    {
        $previousMonth = Carbon::createFromFormat('Y-m', $currentMonth)
            ->subMonth()
            ->format('Y-m');

        $previous = collect($results)
            ->where('month', $previousMonth)
            ->where('source', $source)
            ->first();

        if (!$previous) {
            return [
                'revenue_change' => 0,
                'cost_change' => 0,
                'profit_change' => 0,
                'roi_change' => 0,
            ];
        }

        $current = collect($results)
            ->where('month', $currentMonth)
            ->where('source', $source)
            ->first();

        return [
            'revenue_change' => $this->calculatePercentageChange(
                $previous['metrics']['revenue'],
                $current['metrics']['revenue']
            ),
            'cost_change' => $this->calculatePercentageChange(
                $previous['metrics']['cost'],
                $current['metrics']['cost']
            ),
            'profit_change' => $this->calculatePercentageChange(
                $previous['metrics']['profit'],
                $current['metrics']['profit']
            ),
            'roi_change' => $this->calculatePercentageChange(
                $previous['metrics']['roi'],
                $current['metrics']['roi']
            ),
        ];
    }

    protected function calculatePercentageChange(float $previous, float $current): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (($current - $previous) / $previous) * 100;
    }
}
