<?php

namespace App\Services\Export;

use App\Models\Lead;
use App\Models\Team;
use App\Models\ExportJob;
use App\Services\Export\Contracts\ExportDriverInterface;
use App\Services\Export\Drivers\CsvExportDriver;
use App\Services\Export\Drivers\ExcelExportDriver;
use App\Services\Export\Drivers\JsonExportDriver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ExportService
{
    protected array $drivers = [];
    protected array $defaultFields = [
        ['name' => 'id', 'label' => 'ID', 'type' => 'integer'],
        ['name' => 'campaign.name', 'label' => 'Campaign', 'type' => 'string'],
        ['name' => 'form_data', 'label' => 'Form Data', 'type' => 'array'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'string'],
        ['name' => 'score.total_score', 'label' => 'Score', 'type' => 'integer'],
        ['name' => 'score.qualification_status', 'label' => 'Qualification', 'type' => 'string'],
        ['name' => 'created_at', 'label' => 'Created At', 'type' => 'datetime'],
    ];

    public function __construct()
    {
        $this->drivers = [
            'csv' => new CsvExportDriver(),
            'excel' => new ExcelExportDriver(),
            'json' => new JsonExportDriver(),
        ];
    }

    public function exportLeads(
        Team $team,
        string $format,
        ?array $filters = null,
        ?array $fields = null,
        ?string $dateRange = null
    ): string {
        try {
            // Validate format
            if (!isset($this->drivers[$format])) {
                throw new \InvalidArgumentException("Unsupported export format: {$format}");
            }

            // Build query
            $query = Lead::with(['campaign', 'score'])
                ->whereHas('campaign', function ($query) use ($team) {
                    $query->where('team_id', $team->id);
                });

            // Apply filters
            if ($filters) {
                foreach ($filters as $filter) {
                    $query->where($filter['field'], $filter['operator'], $filter['value']);
                }
            }

            // Apply date range
            if ($dateRange) {
                [$start, $end] = explode(',', $dateRange);
                $query->whereBetween('created_at', [$start, $end]);
            }

            // Get data
            $leads = $query->get();

            // Prepare export fields
            $exportFields = $fields ?? $this->defaultFields;

            // Generate export
            $driver = $this->drivers[$format];
            $content = $driver->export($leads, $exportFields);

            // Generate filename
            $filename = sprintf(
                'leads_export_%s_%s.%s',
                $team->id,
                now()->format('Y-m-d_His'),
                $driver->getFileExtension()
            );

            // Store file
            Storage::disk('exports')->put($filename, $content);

            // Log export
            Log::info('Leads exported successfully', [
                'team_id' => $team->id,
                'format' => $format,
                'count' => $leads->count(),
                'filename' => $filename,
            ]);

            return $filename;

        } catch (\Exception $e) {
            Log::error('Failed to export leads', [
                'team_id' => $team->id,
                'format' => $format,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function getAvailableFormats(): array
    {
        return [
            'csv' => 'CSV (Comma Separated Values)',
            'excel' => 'Excel Spreadsheet',
            'json' => 'JSON (JavaScript Object Notation)',
        ];
    }

    public function getAvailableFields(): array
    {
        return $this->defaultFields;
    }

    public function getDriver(string $format): ExportDriverInterface
    {
        if (!isset($this->drivers[$format])) {
            throw new \InvalidArgumentException("Unsupported export format: {$format}");
        }

        return $this->drivers[$format];
    }
}
