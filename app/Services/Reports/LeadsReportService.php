<?php

namespace App\Services\Reports;

use App\Models\Lead;
use App\Models\ReportTemplate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LeadsReportService
{
    public function fetchData(ReportTemplate $template, array $filterValues): array
    {
        return match ($template->category) {
            'conversion' => $this->fetchConversionData($filterValues),
            'source' => $this->fetchSourceData($filterValues),
            'status' => $this->fetchStatusData($filterValues),
            'team' => $this->fetchTeamData($filterValues),
            'quality' => $this->fetchQualityData($filterValues),
            default => throw new \InvalidArgumentException("Unsupported leads report category: {$template->category}"),
        };
    }

    protected function fetchConversionData(array $filterValues): array
    {
        $query = Lead::query()
            ->select([
                DB::raw('DATE(created_at) as date'),
                'status',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN converted_at IS NOT NULL THEN 1 ELSE 0 END) as converted'),
                DB::raw('AVG(CASE WHEN converted_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, created_at, converted_at) ELSE NULL END) as avg_conversion_time')
            ])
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
            ->groupBy('date', 'status')
            ->orderBy('date');

        return $query->get()->map(function ($row) {
            $row->conversion_rate = $row->total > 0 ? ($row->converted / $row->total) * 100 : 0;
            return $row;
        })->toArray();
    }

    protected function fetchSourceData(array $filterValues): array
    {
        return Lead::query()
            ->select([
                'source',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('SUM(CASE WHEN converted_at IS NOT NULL THEN 1 ELSE 0 END) as converted_leads'),
                DB::raw('AVG(CASE WHEN score IS NOT NULL THEN score ELSE 0 END) as avg_score'),
                DB::raw('SUM(CASE WHEN converted_at IS NOT NULL THEN value ELSE 0 END) as total_value')
            ])
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->groupBy('source')
            ->orderByDesc('total_leads')
            ->get()
            ->map(function ($row) {
                $row->conversion_rate = $row->total_leads > 0 ? ($row->converted_leads / $row->total_leads) * 100 : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchStatusData(array $filterValues): array
    {
        return Lead::query()
            ->select([
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_time_in_status'),
                DB::raw('AVG(CASE WHEN score IS NOT NULL THEN score ELSE 0 END) as avg_score'),
                DB::raw('SUM(value) as total_value')
            ])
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
            ->orderByDesc('count')
            ->get()
            ->toArray();
    }

    protected function fetchTeamData(array $filterValues): array
    {
        return Lead::query()
            ->select([
                'teams.name as team_name',
                DB::raw('COUNT(leads.id) as total_leads'),
                DB::raw('SUM(CASE WHEN leads.converted_at IS NOT NULL THEN 1 ELSE 0 END) as converted_leads'),
                DB::raw('AVG(CASE WHEN leads.score IS NOT NULL THEN leads.score ELSE 0 END) as avg_score'),
                DB::raw('SUM(leads.value) as total_value'),
                DB::raw('AVG(CASE WHEN leads.converted_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, leads.created_at, leads.converted_at) ELSE NULL END) as avg_conversion_time')
            ])
            ->join('teams', 'leads.team_id', '=', 'teams.id')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['source']), function (Builder $query) use ($filterValues) {
                $query->where('leads.source', $filterValues['source']);
            })
            ->groupBy('teams.id', 'teams.name')
            ->orderByDesc('total_leads')
            ->get()
            ->map(function ($row) {
                $row->conversion_rate = $row->total_leads > 0 ? ($row->converted_leads / $row->total_leads) * 100 : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchQualityData(array $filterValues): array
    {
        return Lead::query()
            ->select([
                DB::raw('FLOOR(score/10)*10 as score_range'),
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('SUM(CASE WHEN converted_at IS NOT NULL THEN 1 ELSE 0 END) as converted_leads'),
                DB::raw('AVG(value) as avg_value'),
                DB::raw('SUM(value) as total_value')
            ])
            ->whereNotNull('score')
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
            ->groupBy('score_range')
            ->orderBy('score_range')
            ->get()
            ->map(function ($row) {
                $row->score_range_label = sprintf('%d-%d', $row->score_range, $row->score_range + 9);
                $row->conversion_rate = $row->total_leads > 0 ? ($row->converted_leads / $row->total_leads) * 100 : 0;
                return $row;
            })
            ->toArray();
    }
}
