<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Models\ReportSnapshot;
use Illuminate\Support\Facades\Auth;

class ViewSnapshot extends Component
{
    public $snapshot;
    public $showRawData = false;

    public function mount(ReportSnapshot $snapshot)
    {
        if (!Auth::user()->can('view', $snapshot)) {
            abort(403);
        }

        $this->snapshot = $snapshot;
        
        // Record view
        $this->snapshot->increment('views_count');
    }

    public function toggleRawData()
    {
        $this->showRawData = !$this->showRawData;
    }

    public function downloadSnapshot()
    {
        return response()->streamDownload(function () {
            echo json_encode($this->snapshot->data, JSON_PRETTY_PRINT);
        }, $this->snapshot->filename . '.json');
    }

    public function render()
    {
        return view('livewire.reports.view-snapshot', [
            'snapshot' => $this->snapshot,
            'report' => $this->snapshot->report,
            'data' => $this->snapshot->data,
            'metadata' => [
                'Created' => $this->snapshot->created_at->format('M d, Y H:i:s'),
                'Created By' => $this->snapshot->creator->name,
                'Report Type' => $this->snapshot->report->name,
                'Size' => human_filesize(strlen(json_encode($this->snapshot->data))),
                'Views' => $this->snapshot->views_count,
            ],
        ]);
    }
}
