<?php

namespace App\Livewire\Reports;

use App\Models\ReportTemplate;
use App\Services\ReportingService;
use Livewire\Component;
use Livewire\WithPagination;

class ReportTable extends Component
{
    use WithPagination;

    public ReportTemplate $template;
    public array $filterValues = [];
    public $sortField = null;
    public $sortDirection = 'asc';
    public $perPage = 25;
    public $searchQuery = '';
    public $selectedRows = [];
    public $selectAll = false;

    protected $queryString = [
        'sortField' => ['except' => ''],
        'sortDirection' => ['except' => 'asc'],
        'perPage' => ['except' => 25],
        'searchQuery' => ['except' => ''],
    ];

    public function mount(ReportTemplate $template, array $filterValues = [])
    {
        $this->template = $template;
        $this->filterValues = $filterValues;
        $this->sortField = $template->default_sort_field ?? null;
    }

    public function getReportDataProperty()
    {
        return app(ReportingService::class)->createReport(
            $this->template,
            $this->filterValues
        );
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
            $this->selectedRows = collect($this->reportData)
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } else {
            $this->selectedRows = [];
        }
    }

    public function updatedSelectedRows()
    {
        $this->selectAll = false;
    }

    public function exportSelected()
    {
        if (empty($this->selectedRows)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Please select at least one row to export.',
            ]);
            return;
        }

        $selectedData = collect($this->reportData)
            ->filter(fn($row) => in_array((string) $row['id'], $this->selectedRows))
            ->values()
            ->toArray();

        $export = app(ReportingService::class)->generateReport(
            $this->template,
            $this->filterValues,
            'csv',
            null,
            $selectedData
        );

        $this->dispatch('report-generated', exportId: $export->id);
    }

    public function render()
    {
        $data = collect($this->reportData);

        // Apply search
        if ($this->searchQuery) {
            $data = $data->filter(function ($row) {
                return collect($row)->some(function ($value) {
                    return str_contains(strtolower((string) $value), strtolower($this->searchQuery));
                });
            });
        }

        // Apply sorting
        if ($this->sortField) {
            $data = $data->sortBy($this->sortField, SORT_REGULAR, $this->sortDirection === 'desc');
        }

        // Apply pagination
        $paginatedData = $data->forPage($this->page, $this->perPage);

        return view('livewire.reports.report-table', [
            'data' => $paginatedData,
            'total' => $data->count(),
        ]);
    }
}
