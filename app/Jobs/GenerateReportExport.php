<?php

namespace App\Jobs;

use App\Models\ReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerateReportExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected ReportExport $export)
    {
    }

    public function handle()
    {
        try {
            $this->export->update(['status' => 'processing']);

            $report = $this->export->report;
            $query = DB::table($report->type);

            // Apply filters
            foreach ($report->filters as $field => $value) {
                if (!empty($value)) {
                    if (is_array($value)) {
                        if (isset($value['start']) && isset($value['end'])) {
                            $query->whereBetween($field, [$value['start'], $value['end']]);
                        } else {
                            $query->whereIn($field, $value);
                        }
                    } else {
                        $query->where($field, $value);
                    }
                }
            }

            // Apply sorting
            if ($report->sort_by) {
                $query->orderBy($report->sort_by, $report->sort_direction);
            }

            $results = $query->get($report->columns);
            $fileName = sprintf(
                'reports/%s-%s-%s.%s',
                $report->type,
                $report->id,
                now()->format('Y-m-d-His'),
                $this->export->format
            );

            // Generate the export file based on format
            match ($this->export->format) {
                'csv' => $this->generateCsv($results, $fileName),
                'xlsx' => $this->generateExcel($results, $fileName),
                'pdf' => $this->generatePdf($results, $fileName),
                default => throw new \Exception('Unsupported export format'),
            };

            $this->export->update([
                'status' => 'completed',
                'file_path' => $fileName,
            ]);

            // Notify user that export is ready
            $this->export->user->notify(new ReportExportCompleted($this->export));
        } catch (\Exception $e) {
            $this->export->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function generateCsv($results, $fileName)
    {
        $handle = fopen(Storage::path($fileName), 'w');
        
        // Write headers
        fputcsv($handle, $this->export->report->columns);

        // Write data
        foreach ($results as $row) {
            fputcsv($handle, collect($row)->only($this->export->report->columns)->toArray());
        }

        fclose($handle);
    }

    protected function generateExcel($results, $fileName)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Write headers
        $column = 1;
        foreach ($this->export->report->columns as $header) {
            $sheet->setCellValueByColumnAndRow($column++, 1, $header);
        }

        // Write data
        $row = 2;
        foreach ($results as $result) {
            $column = 1;
            foreach ($this->export->report->columns as $field) {
                $sheet->setCellValueByColumnAndRow($column++, $row, $result->$field);
            }
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save(Storage::path($fileName));
    }

    protected function generatePdf($results, $fileName)
    {
        $pdf = PDF::loadView('reports.export.pdf', [
            'report' => $this->export->report,
            'results' => $results,
        ]);

        Storage::put($fileName, $pdf->output());
    }
}
