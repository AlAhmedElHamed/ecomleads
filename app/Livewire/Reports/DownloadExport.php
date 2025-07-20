<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Report;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadExport extends Component
{
    use WithFileUploads;

    public $reportId;
    public $format = 'csv';
    public $dateRange = null;
    public $filters = [];

    public function mount($reportId)
    {
        $this->reportId = $reportId;
    }

    public function downloadReport(): StreamedResponse
    {
        $report = Report::findOrFail($this->reportId);
        
        if (!auth()->user()->can('download', $report)) {
            abort(403);
        }

        $filename = sprintf(
            '%s-%s.%s',
            str($report->name)->slug(),
            now()->format('Y-m-d'),
            $this->format
        );

        $data = $report->generateExport([
            'format' => $this->format,
            'date_range' => $this->dateRange,
            'filters' => $this->filters,
        ]);

        return response()->streamDownload(function () use ($data) {
            echo $data;
        }, $filename);
    }

    public function render()
    {
        $report = Report::findOrFail($this->reportId);
        
        return view('livewire.reports.download-export', [
            'report' => $report,
            'availableFormats' => [
                'csv' => 'CSV',
                'xlsx' => 'Excel',
                'pdf' => 'PDF',
            ],
        ]);
    }
}
