<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Report;
use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

class ReportsList extends Component
{
    use WithPagination;

    public $search = '';
    public $type = '';
    public $team = '';
    public $dateRange = '30days';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;

    public function mount()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    #[Computed]
    public function teams()
    {
        return Team::orderBy('name')->get();
    }

    #[Computed]
    public function reports()
    {
        return Report::with(['team', 'user'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->type, fn($query) => $query->where('type', $this->type))
            ->when($this->team, fn($query) => $query->where('team_id', $this->team))
            ->when($this->dateRange !== 'all', function ($query) {
                $query->where('created_at', '>=', now()->sub($this->dateRange));
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function generateReport($id)
    {
        $report = Report::findOrFail($id);
        
        // Queue the report generation
        $report->generate();
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Report generation started. You will be notified when it is ready.'
        ]);
    }

    public function downloadReport($id)
    {
        $report = Report::findOrFail($id);
        
        if (!$report->is_generated) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Report is not yet generated. Please generate it first.'
            ]);
            return;
        }
        
        return response()->download($report->file_path);
    }

    public function deleteReport($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Report deleted successfully.'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.reports.reports-list', [
            'reports' => $this->reports,
            'teams' => $this->teams,
        ]);
    }
}
