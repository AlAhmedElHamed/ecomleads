<?php

namespace App\Services\Dashboard;

use App\Models\Widget;
use App\Models\Team;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class WidgetService
{
    public function createWidget(array $data, Team $team): Widget
    {
        return DB::transaction(function () use ($data, $team) {
            $widget = Widget::create([
                'team_id' => $team->id,
                'name' => $data['name'],
                'type' => $data['type'],
                'data_source' => $data['data_source'],
                'refresh_interval' => $data['refresh_interval'] ?? 300, // 5 minutes default
                'settings' => $data['settings'] ?? [],
                'position' => $this->getNextPosition($team),
                'size' => $data['size'] ?? 'medium',
                'created_by' => auth()->id(),
            ]);

            $this->clearDashboardCache($team);
            return $widget;
        });
    }

    public function updateWidget(Widget $widget, array $data): Widget
    {
        return DB::transaction(function () use ($widget, $data) {
            $widget->update([
                'name' => $data['name'] ?? $widget->name,
                'type' => $data['type'] ?? $widget->type,
                'data_source' => $data['data_source'] ?? $widget->data_source,
                'refresh_interval' => $data['refresh_interval'] ?? $widget->refresh_interval,
                'settings' => array_merge($widget->settings, $data['settings'] ?? []),
                'size' => $data['size'] ?? $widget->size,
                'updated_by' => auth()->id(),
            ]);

            $this->clearDashboardCache($widget->team);
            return $widget;
        });
    }

    public function updateWidgetPositions(array $positions, Team $team): void
    {
        DB::transaction(function () use ($positions, $team) {
            foreach ($positions as $position) {
                Widget::where('id', $position['id'])
                    ->where('team_id', $team->id)
                    ->update(['position' => $position['position']]);
            }
        });

        $this->clearDashboardCache($team);
    }

    public function deleteWidget(Widget $widget): void
    {
        $team = $widget->team;
        $widget->delete();
        $this->clearDashboardCache($team);
    }

    public function getWidgetData(Widget $widget): array
    {
        $cacheKey = "widget:{$widget->id}:data";
        $cacheDuration = now()->addSeconds($widget->refresh_interval);

        return Cache::remember($cacheKey, $cacheDuration, function () use ($widget) {
            return match($widget->type) {
                'chart' => $this->getChartData($widget),
                'metric' => $this->getMetricData($widget),
                'list' => $this->getListData($widget),
                'table' => $this->getTableData($widget),
                'status' => $this->getStatusData($widget),
                default => throw new \InvalidArgumentException("Unsupported widget type: {$widget->type}"),
            };
        });
    }

    protected function getChartData(Widget $widget): array
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        if (!empty($widget->settings['group_by'])) {
            $query->groupBy($widget->settings['group_by']);
        }

        if (!empty($widget->settings['time_range'])) {
            $query->whereBetween('created_at', $this->getTimeRange($widget->settings['time_range']));
        }

        return [
            'type' => $widget->settings['chart_type'] ?? 'line',
            'data' => $query->get(),
            'options' => $widget->settings['chart_options'] ?? [],
        ];
    }

    protected function getMetricData(Widget $widget): array
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        return [
            'value' => $query->count(),
            'previous_value' => $this->getPreviousMetricValue($widget),
            'trend' => $widget->settings['show_trend'] ?? true,
            'format' => $widget->settings['format'] ?? 'number',
        ];
    }

    protected function getListData(Widget $widget): array
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        if (!empty($widget->settings['order_by'])) {
            $query->orderBy($widget->settings['order_by'], $widget->settings['order_direction'] ?? 'desc');
        }

        $limit = $widget->settings['limit'] ?? 5;
        
        return [
            'items' => $query->limit($limit)->get(),
            'total' => $query->count(),
        ];
    }

    protected function getTableData(Widget $widget): array
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        if (!empty($widget->settings['order_by'])) {
            $query->orderBy($widget->settings['order_by'], $widget->settings['order_direction'] ?? 'desc');
        }

        return [
            'columns' => $widget->settings['columns'] ?? [],
            'rows' => $query->paginate($widget->settings['per_page'] ?? 10),
        ];
    }

    protected function getStatusData(Widget $widget): array
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        return [
            'status' => $query->value($widget->settings['status_field'] ?? 'status'),
            'last_updated' => now()->toIso8601String(),
        ];
    }

    protected function getNextPosition(Team $team): int
    {
        return Widget::where('team_id', $team->id)->max('position') + 1;
    }

    protected function getPreviousMetricValue(Widget $widget): int
    {
        $query = DB::table($widget->data_source);
        
        if (!empty($widget->settings['filters'])) {
            foreach ($widget->settings['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        $previousRange = $this->getPreviousTimeRange($widget->settings['time_range'] ?? 'today');
        return $query->whereBetween('created_at', $previousRange)->count();
    }

    protected function getTimeRange(string $range): array
    {
        return match($range) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'this_week' => [now()->startOfWeek(), now()->endOfWeek()],
            'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
            'this_year' => [now()->startOfYear(), now()->endOfYear()],
            default => throw new \InvalidArgumentException("Unsupported time range: {$range}"),
        };
    }

    protected function getPreviousTimeRange(string $range): array
    {
        return match($range) {
            'today' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'this_week' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
            'this_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'this_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            default => throw new \InvalidArgumentException("Unsupported time range: {$range}"),
        };
    }

    protected function clearDashboardCache(Team $team): void
    {
        Cache::tags(["team:{$team->id}:dashboard"])->flush();
    }
}
