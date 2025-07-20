<?php

declare(strict_types=1);

namespace App\Services\Report;

use App\Models\Report;
use App\Models\Team;
use App\Jobs\GenerateScheduledReport;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;

class ReportingService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const AVAILABLE_FORMATS = [
        'csv' => 'text/csv',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'pdf' => 'application/pdf',
        'json' => 'application/json'
    ];

    public function getTeamReports(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:reports",
            self::CACHE_TTL,
            fn () => Report::where('team_id', $team->id)
                ->with(['schedule', 'template'])
                ->orderBy('updated_at', 'desc')
                ->get()
        );
    }

    public function createReport(Team $team, array $data): Report
    {
        DB::beginTransaction();

        try {
            // Create report
            $report = Report::create([
                'team_id' => $team->id,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'filters' => $data['filters'] ?? [],
                'columns' => $data['columns'],
                'sort_by' => $data['sort_by'] ?? null,
                'group_by' => $data['group_by'] ?? null,
                'template_id' => $data['template_id'] ?? null,
                'settings' => $this->validateReportSettings($data['settings'] ?? [])
            ]);

            // Create schedule if provided
            if (isset($data['schedule'])) {
                $this->createSchedule($report, $data['schedule']);
            }

            DB::commit();
            Cache::tags(["team:{$team->id}:reports"])->flush();

            return $report;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getReportDetails(Report $report): array
    {
        return [
            'id' => $report->id,
            'name' => $report->name,
            'description' => $report->description,
            'type' => $report->type,
            'filters' => $report->filters,
            'columns' => $report->columns,
            'sort_by' => $report->sort_by,
            'group_by' => $report->group_by,
            'template' => $report->template,
            'settings' => $report->settings,
            'schedule' => $report->schedule,
            'last_generated' => $report->last_generated,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at
        ];
    }

    public function updateReport(Report $report, array $data): Report
    {
        DB::beginTransaction();

        try {
            $updateData = [
                'name' => $data['name'] ?? $report->name,
                'description' => $data['description'] ?? $report->description,
                'filters' => $data['filters'] ?? $report->filters,
                'columns' => $data['columns'] ?? $report->columns,
                'sort_by' => $data['sort_by'] ?? $report->sort_by,
                'group_by' => $data['group_by'] ?? $report->group_by,
                'template_id' => $data['template_id'] ?? $report->template_id,
                'settings' => array_merge(
                    $report->settings,
                    $this->validateReportSettings($data['settings'] ?? [])
                )
            ];

            $report->update($updateData);

            // Update schedule if provided
            if (isset($data['schedule'])) {
                if ($report->schedule) {
                    $report->schedule->update($data['schedule']);
                } else {
                    $this->createSchedule($report, $data['schedule']);
                }
            }

            DB::commit();
            Cache::tags(["team:{$report->team_id}:reports"])->flush();

            return $report;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteReport(Report $report): void
    {
        DB::beginTransaction();

        try {
            // Delete generated files
            $this->deleteReportFiles($report);

            // Delete report and related data
            $report->schedule()->delete();
            $report->delete();

            DB::commit();
            Cache::tags(["team:{$report->team_id}:reports"])->flush();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function generateReport(Report $report, array $options = []): array
    {
        $jobId = uniqid('report_', true);
        $estimatedTime = $this->estimateGenerationTime($report);

        // Queue report generation
        GenerateScheduledReport::dispatch($report, $options, $jobId)
            ->delay(now()->addSeconds(5));

        return [
            'job_id' => $jobId,
            'estimated_time' => $estimatedTime
        ];
    }

    public function scheduleReport(Report $report, array $schedule): object
    {
        return DB::transaction(function () use ($report, $schedule) {
            if ($report->schedule) {
                return $report->schedule->update($schedule);
            }

            return $this->createSchedule($report, $schedule);
        });
    }

    public function getReportSchedule(Report $report): ?object
    {
        return $report->schedule;
    }

    public function getReportTemplates(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:report_templates",
            self::CACHE_TTL,
            fn () => DB::table('report_templates')
                ->where('team_id', $team->id)
                ->orWhereNull('team_id')
                ->get()
        );
    }

    public function getAvailableExportFormats(): array
    {
        return self::AVAILABLE_FORMATS;
    }

    private function validateReportSettings(array $settings): array
    {
        $defaults = [
            'export_format' => 'csv',
            'include_headers' => true,
            'date_format' => 'Y-m-d H:i:s',
            'timezone' => 'UTC',
            'chunk_size' => 1000,
            'max_rows' => 100000
        ];

        $settings = array_merge($defaults, $settings);

        if (!isset(self::AVAILABLE_FORMATS[$settings['export_format']])) {
            throw new \InvalidArgumentException('Invalid export format specified');
        }

        if ($settings['chunk_size'] < 100 || $settings['chunk_size'] > 5000) {
            throw new \InvalidArgumentException('Chunk size must be between 100 and 5000');
        }

        if ($settings['max_rows'] < 1000 || $settings['max_rows'] > 1000000) {
            throw new \InvalidArgumentException('Max rows must be between 1,000 and 1,000,000');
        }

        return $settings;
    }

    private function createSchedule(Report $report, array $schedule): object
    {
        return $report->schedule()->create([
            'frequency' => $schedule['frequency'],
            'interval' => $schedule['interval'],
            'time' => $schedule['time'],
            'day_of_week' => $schedule['day_of_week'] ?? null,
            'day_of_month' => $schedule['day_of_month'] ?? null,
            'timezone' => $schedule['timezone'] ?? 'UTC',
            'recipients' => $schedule['recipients'] ?? [],
            'active' => $schedule['active'] ?? true
        ]);
    }

    private function deleteReportFiles(Report $report): void
    {
        $pattern = "reports/team_{$report->team_id}/report_{$report->id}_*";
        
        foreach (Storage::disk('reports')->files($pattern) as $file) {
            Storage::disk('reports')->delete($file);
        }
    }

    private function estimateGenerationTime(Report $report): int
    {
        // Base time in seconds
        $baseTime = 5;

        // Add time based on filters
        $baseTime += count($report->filters) * 2;

        // Add time based on columns
        $baseTime += count($report->columns);

        // Add time if grouping is used
        if ($report->group_by) {
            $baseTime += 5;
        }

        // Add time based on data volume (example calculation)
        $rowCount = $this->estimateRowCount($report);
        $baseTime += intval($rowCount / 1000);

        return $baseTime;
    }

    private function estimateRowCount(Report $report): int
    {
        $key = "report:{$report->id}:row_estimate";

        return Cache::remember($key, 300, function () use ($report) {
            // This is a simplified example. In reality, you would:
            // 1. Use EXPLAIN or similar to estimate query size
            // 2. Consider filters and joins
            // 3. Use table statistics if available
            return DB::table($report->type)
                ->where('team_id', $report->team_id)
                ->count();
        });
    }
}
