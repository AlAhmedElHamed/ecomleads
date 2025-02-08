<?php

namespace App\Services;

use App\Models\ReportTemplate;
use App\Models\ReportExport;
use App\Models\ReportSchedule;
use App\Models\ReportSnapshot;
use App\Jobs\GenerateReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\Reports\ReportFactory;

class ReportingService
{
    private ReportFactory $reportFactory;

    public function __construct(ReportFactory $reportFactory)
    {
        $this->reportFactory = $reportFactory;
    }

    public function generateReport(
        ReportTemplate $template,
        array $filterValues = [],
        string $format = 'csv',
        ?ReportSchedule $schedule = null
    ): ReportExport {
        $filterValues = $template->validateFilterValues($filterValues);
        
        $export = ReportExport::create([
            'report_template_id' => $template->id,
            'report_schedule_id' => $schedule?->id,
            'user_id' => auth()->id(),
            'team_id' => auth()->user()->currentTeam?->id,
            'status' => 'pending',
            'format' => $format,
            'filter_values' => $filterValues,
            'started_at' => now(),
        ]);

        GenerateReport::dispatch($export);

        return $export;
    }

    public function processReport(ReportExport $export)
    {
        try {
            $export->markAsStarted();

            $data = $this->reportFactory->createReport($export->template, $export->filter_values);
            $formattedData = $this->formatReportData($data, $export->template);
            
            $filePath = $this->exportToFile($formattedData, $export);
            
            $export->markAsCompleted($filePath, count($data));
        } catch (\Exception $e) {
            $export->markAsFailed($e->getMessage());
            throw $e;
        }
    }

    protected function formatReportData(array $data, ReportTemplate $template): array
    {
        $fields = collect($template->fields);
        
        return collect($data)->map(function ($row) use ($fields) {
            return $fields->mapWithKeys(function ($field) use ($row) {
                $value = data_get($row, $field['key']);
                return [$field['key'] => $this->formatFieldValue($value, $field)];
            })->toArray();
        })->toArray();
    }

    protected function formatFieldValue($value, array $field)
    {
        if (is_null($value)) {
            return '';
        }

        return match ($field['type'] ?? 'string') {
            'date' => $value instanceof Carbon ? 
                     $value->format($field['format'] ?? 'Y-m-d') : $value,
            'datetime' => $value instanceof Carbon ? 
                         $value->format($field['format'] ?? 'Y-m-d H:i:s') : $value,
            'number' => is_numeric($value) ? 
                       number_format($value, $field['decimals'] ?? 0) : $value,
            'currency' => is_numeric($value) ? 
                         number_format($value, 2) : $value,
            'percentage' => is_numeric($value) ? 
                          number_format($value, 1) . '%' : $value,
            'duration' => is_numeric($value) ? 
                         $this->formatDuration($value) : $value,
            'boolean' => $value ? 'Yes' : 'No',
            default => (string) $value,
        };
    }

    protected function formatDuration(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        
        if ($hours > 0) {
            return sprintf('%dh %dm', $hours, $minutes);
        }
        
        return sprintf('%dm', $minutes);
    }

    protected function exportToFile(array $data, ReportExport $export): string
    {
        $filename = sprintf(
            'reports/%s/%s.%s',
            $export->team_id,
            Str::random(40),
            $export->format
        );

        $content = match ($export->format) {
            'csv' => $this->generateCsv($data),
            'xlsx' => $this->generateExcel($data),
            'pdf' => $this->generatePdf($data),
            'json' => json_encode($data),
            default => throw new \InvalidArgumentException("Unsupported format: {$export->format}"),
        };

        Storage::put($filename, $content);

        return $filename;
    }

    protected function generateCsv(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $output = fopen('php://temp', 'r+');
        
        // Write headers
        fputcsv($output, array_keys(reset($data)));
        
        // Write data
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);
        
        return $content;
    }

    protected function generateExcel(array $data): string
    {
        // Implementation would use a library like PhpSpreadsheet
        throw new \RuntimeException('Excel export not implemented');
    }

    protected function generatePdf(array $data): string
    {
        // Implementation would use a library like DOMPDF
        throw new \RuntimeException('PDF export not implemented');
    }

    public function createSnapshot(
        ReportTemplate $template,
        string $name,
        array $filterValues = []
    ): ReportSnapshot {
        $filterValues = $template->validateFilterValues($filterValues);
        
        $data = $this->reportFactory->createReport($template, $filterValues);
        
        return ReportSnapshot::create([
            'report_template_id' => $template->id,
            'user_id' => auth()->id(),
            'team_id' => auth()->user()->currentTeam?->id,
            'name' => $name,
            'filter_values' => $filterValues,
            'data' => $data,
            'captured_at' => now(),
        ]);
    }

    public function scheduleReport(
        ReportTemplate $template,
        string $name,
        string $frequency,
        array $scheduleConfig,
        array $deliveryConfig,
        array $filterValues = []
    ): ReportSchedule {
        $filterValues = $template->validateFilterValues($filterValues);
        
        $schedule = ReportSchedule::create([
            'report_template_id' => $template->id,
            'user_id' => auth()->id(),
            'team_id' => auth()->user()->currentTeam?->id,
            'name' => $name,
            'frequency' => $frequency,
            'schedule_config' => $scheduleConfig,
            'delivery_config' => $deliveryConfig,
            'filter_values' => $filterValues,
            'is_active' => true,
        ]);

        $schedule->updateNextRunDate();

        return $schedule;
    }
}
