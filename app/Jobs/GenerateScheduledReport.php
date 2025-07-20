<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use League\Csv\Writer;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerateScheduledReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $job_id;
    private Report $report;
    private array $options;
    private int $totalRows = 0;
    private int $processedRows = 0;

    public function __construct(Report $report, array $options, string $job_id)
    {
        $this->report = $report;
        $this->options = $options;
        $this->job_id = $job_id;
        $this->queue = 'reports';
    }

    public function handle(): void
    {
        try {
            $this->updateStatus('processing', 'Starting report generation');

            // Get export format
            $format = $this->options['export_format'] ?? $this->report->settings['export_format'] ?? 'csv';
            
            // Get data
            $data = $this->fetchData();
            
            // Generate report file
            $filePath = match ($format) {
                'xlsx' => $this->generateExcel($data),
                'pdf' => $this->generatePdf($data),
                'json' => $this->generateJson($data),
                default => $this->generateCsv($data)
            };

            // Store metadata
            $this->storeMetadata($filePath);

            // Send notifications
            $this->sendNotifications($filePath);

            $this->updateStatus('completed', 'Report generated successfully');
        } catch (\Exception $e) {
            $this->updateStatus('failed', $e->getMessage());
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->updateStatus('failed', $exception->getMessage());

        // Notify team about failure if recipients are specified
        if (!empty($this->options['recipients'])) {
            Notification::route('mail', $this->options['recipients'])
                ->notify(new ReportGenerationFailed($this->report, $exception->getMessage()));
        }
    }

    private function fetchData(): \Generator
    {
        $query = DB::table($this->report->type)
            ->where('team_id', $this->report->team_id);

        // Apply date range if specified
        if (isset($this->options['date_range'])) {
            $query->whereBetween('created_at', [
                $this->options['date_range']['start'],
                $this->options['date_range']['end']
            ]);
        }

        // Apply filters
        foreach ($this->report->filters as $filter) {
            $this->applyFilter($query, $filter);
        }

        // Apply custom filters
        if (isset($this->options['custom_filters'])) {
            foreach ($this->options['custom_filters'] as $filter) {
                $this->applyFilter($query, $filter);
            }
        }

        // Apply grouping
        if ($this->report->group_by) {
            $query->groupBy($this->report->group_by);
        }

        // Apply sorting
        if ($this->report->sort_by) {
            foreach ($this->report->sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['direction']);
            }
        }

        // Get total count
        $this->totalRows = $query->count();

        // Chunk the results
        $chunkSize = $this->options['chunk_size'] ?? $this->report->settings['chunk_size'] ?? 1000;

        $query->select($this->report->columns)->chunkById($chunkSize, function ($records) {
            foreach ($records as $record) {
                $this->processedRows++;
                $this->updateProgress();
                yield $record;
            }
        });
    }

    private function generateCsv(\Generator $data): string
    {
        $csv = Writer::createFromString('');
        
        // Add headers if requested
        if ($this->options['include_headers'] ?? $this->report->settings['include_headers'] ?? true) {
            $csv->insertOne($this->report->columns);
        }

        // Add data
        foreach ($data as $row) {
            $csv->insertOne((array) $row);
        }

        // Save file
        $filename = $this->generateFilename('csv');
        Storage::disk('reports')->put($filename, $csv->getContent());

        return $filename;
    }

    private function generateExcel(\Generator $data): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Add headers if requested
        $row = 1;
        if ($this->options['include_headers'] ?? $this->report->settings['include_headers'] ?? true) {
            foreach ($this->report->columns as $col => $header) {
                $sheet->setCellValueByColumnAndRow($col + 1, $row, $header);
            }
            $row++;
        }

        // Add data
        foreach ($data as $record) {
            foreach ((array) $record as $col => $value) {
                $sheet->setCellValueByColumnAndRow($col + 1, $row, $value);
            }
            $row++;
        }

        // Save file
        $filename = $this->generateFilename('xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save(Storage::disk('reports')->path($filename));

        return $filename;
    }

    private function generatePdf(\Generator $data): string
    {
        $html = view('reports.templates.pdf', [
            'report' => $this->report,
            'data' => iterator_to_array($data),
            'generated_at' => Carbon::now(),
            'include_headers' => $this->options['include_headers'] ?? $this->report->settings['include_headers'] ?? true
        ])->render();

        $filename = $this->generateFilename('pdf');
        
        PDF::loadHTML($html)->save(
            Storage::disk('reports')->path($filename)
        );

        return $filename;
    }

    private function generateJson(\Generator $data): string
    {
        $filename = $this->generateFilename('json');
        
        Storage::disk('reports')->put(
            $filename,
            json_encode(iterator_to_array($data), JSON_PRETTY_PRINT)
        );

        return $filename;
    }

    private function generateFilename(string $extension): string
    {
        return sprintf(
            'team_%d/report_%d_%s.%s',
            $this->report->team_id,
            $this->report->id,
            Carbon::now()->format('Y-m-d_H-i-s'),
            $extension
        );
    }

    private function applyFilter($query, array $filter): void
    {
        $value = $filter['value'];
        
        switch ($filter['operator']) {
            case 'in':
                $query->whereIn($filter['field'], (array) $value);
                break;
            case 'not_in':
                $query->whereNotIn($filter['field'], (array) $value);
                break;
            case 'between':
                $query->whereBetween($filter['field'], (array) $value);
                break;
            case 'not_between':
                $query->whereNotBetween($filter['field'], (array) $value);
                break;
            case 'like':
                $query->where($filter['field'], 'like', "%{$value}%");
                break;
            case 'not_like':
                $query->where($filter['field'], 'not like', "%{$value}%");
                break;
            default:
                $query->where($filter['field'], $filter['operator'], $value);
        }
    }

    private function storeMetadata(string $filePath): void
    {
        $this->report->update([
            'last_generated' => Carbon::now(),
            'last_file_path' => $filePath,
            'last_generation_status' => 'success',
            'generation_metadata' => [
                'total_rows' => $this->totalRows,
                'filters' => array_merge(
                    $this->report->filters,
                    $this->options['custom_filters'] ?? []
                ),
                'date_range' => $this->options['date_range'] ?? null,
                'generated_by' => $this->report->schedule ? 'schedule' : 'manual',
                'generation_time' => time() - LARAVEL_START
            ]
        ]);
    }

    private function sendNotifications(string $filePath): void
    {
        if (empty($this->options['recipients'])) {
            return;
        }

        $url = Storage::disk('reports')->temporaryUrl(
            $filePath,
            now()->addHours(24)
        );

        Notification::route('mail', $this->options['recipients'])
            ->notify(new ReportGenerated($this->report, $url));

        if (isset($this->options['notification_channel'])) {
            match ($this->options['notification_channel']) {
                'slack' => $this->sendSlackNotification($url),
                'teams' => $this->sendTeamsNotification($url),
                default => null
            };
        }
    }

    private function updateStatus(string $status, string $message): void
    {
        cache()->put(
            "report_job_{$this->job_id}",
            [
                'status' => $status,
                'message' => $message,
                'progress' => $this->calculateProgress(),
                'updated_at' => Carbon::now()
            ],
            now()->addHours(24)
        );
    }

    private function updateProgress(): void
    {
        if ($this->processedRows % 100 === 0) {
            $this->updateStatus('processing', 'Processing records');
        }
    }

    private function calculateProgress(): int
    {
        if ($this->totalRows === 0) {
            return 0;
        }

        return (int) (($this->processedRows / $this->totalRows) * 100);
    }

    private function sendSlackNotification(string $url): void
    {
        // Implementation depends on your Slack integration
    }

    private function sendTeamsNotification(string $url): void
    {
        // Implementation depends on your Teams integration
    }
}
