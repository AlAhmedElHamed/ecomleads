<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class AuditLogViewer extends Component
{
    use WithPagination;

    public $search = '';
    public $dateRange = 'all';
    public $logType = 'all';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedLogs = [];
    public $selectAll = false;
    public $showFilters = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'dateRange' => ['except' => 'all'],
        'logType' => ['except' => 'all'],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage' => ['except' => 10],
    ];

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

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedLogs = $this->getActivityQuery()->pluck('id')->map(fn($id) => (string) $id);
        } else {
            $this->selectedLogs = [];
        }
    }

    public function exportSelected()
    {
        return response()->streamDownload(function() {
            $logs = Activity::whereIn('id', $this->selectedLogs)->get();
            $csv = fopen('php://output', 'w');
            
            // Headers
            fputcsv($csv, ['ID', 'Log Name', 'Description', 'Subject Type', 'Subject ID', 'Causer Type', 'Causer ID', 'Properties', 'Created At']);
            
            foreach ($logs as $log) {
                fputcsv($csv, [
                    $log->id,
                    $log->log_name,
                    $log->description,
                    $log->subject_type,
                    $log->subject_id,
                    $log->causer_type,
                    $log->causer_id,
                    json_encode($log->properties),
                    $log->created_at
                ]);
            }
            
            fclose($csv);
        }, 'audit-logs-' . now()->format('Y-m-d') . '.csv');
    }

    public function deleteSelected()
    {
        Activity::whereIn('id', $this->selectedLogs)->delete();
        $this->selectedLogs = [];
        $this->selectAll = false;
        session()->flash('message', 'Selected logs have been deleted.');
    }

    protected function getActivityQuery()
    {
        $query = Activity::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                        ->orWhere('log_name', 'like', '%' . $this->search . '%')
                        ->orWhere('subject_type', 'like', '%' . $this->search . '%')
                        ->orWhere('causer_type', 'like', '%' . $this->search . '%')
                        ->orWhereRaw('CAST(properties AS TEXT) LIKE ?', ['%' . $this->search . '%']);
                });
            })
            ->when($this->logType !== 'all', function ($query) {
                $query->where('log_name', $this->logType);
            })
            ->when($this->dateRange !== 'all', function ($query) {
                switch ($this->dateRange) {
                    case 'today':
                        $query->whereDate('created_at', Carbon::today());
                        break;
                    case 'yesterday':
                        $query->whereDate('created_at', Carbon::yesterday());
                        break;
                    case 'this_week':
                        $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                        break;
                    case 'last_week':
                        $query->whereBetween('created_at', [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()]);
                        break;
                    case 'this_month':
                        $query->whereMonth('created_at', Carbon::now()->month);
                        break;
                    case 'last_month':
                        $query->whereMonth('created_at', Carbon::now()->subMonth()->month);
                        break;
                }
            });

        return $query->orderBy($this->sortField, $this->sortDirection);
    }

    public function getLogTypes()
    {
        return Activity::select('log_name')
            ->distinct()
            ->whereNotNull('log_name')
            ->pluck('log_name');
    }

    public function render()
    {
        return view('livewire.admin.audit-log-viewer', [
            'activities' => $this->getActivityQuery()->paginate($this->perPage),
            'logTypes' => $this->getLogTypes(),
        ]);
    }
}
