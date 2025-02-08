<?php

namespace App\Http\Livewire\Admin;

use App\Models\Lead;
use Livewire\Component;
use Livewire\WithPagination;

class MobileLeadsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;
    public $filters = [
        'status' => '',
        'source' => '',
        'assignedTo' => '',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filters' => ['except' => []],
    ];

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

    public function resetFilters()
    {
        $this->reset('filters');
    }

    public function render()
    {
        $leads = Lead::query()
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filters['status'], function ($query) {
                $query->where('status', $this->filters['status']);
            })
            ->when($this->filters['source'], function ($query) {
                $query->where('source', $this->filters['source']);
            })
            ->when($this->filters['assignedTo'], function ($query) {
                $query->where('assigned_to', $this->filters['assignedTo']);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.mobile-leads-table', [
            'leads' => $leads,
        ]);
    }

    public function create()
    {
        $this->emit('openModal', 'admin.leads.create-lead');
    }

    public function edit($leadId)
    {
        $this->emit('openModal', 'admin.leads.edit-lead', ['leadId' => $leadId]);
    }

    public function delete($leadId)
    {
        $this->emit('openModal', 'admin.leads.delete-lead', ['leadId' => $leadId]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            echo $this->generateCsv();
        }, 'leads.csv');
    }

    protected function generateCsv()
    {
        $leads = Lead::query()
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filters['status'], function ($query) {
                $query->where('status', $this->filters['status']);
            })
            ->when($this->filters['source'], function ($query) {
                $query->where('source', $this->filters['source']);
            })
            ->when($this->filters['assignedTo'], function ($query) {
                $query->where('assigned_to', $this->filters['assignedTo']);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->get();

        $headers = ['Name', 'Email', 'Phone', 'Status', 'Source', 'Assigned To', 'Created At'];
        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);

        foreach ($leads as $lead) {
            fputcsv($output, [
                $lead->name,
                $lead->email,
                $lead->phone,
                $lead->status,
                $lead->source,
                $lead->assignedTo->name,
                $lead->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}
