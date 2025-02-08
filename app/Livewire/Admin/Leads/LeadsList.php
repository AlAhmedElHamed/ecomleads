<?php

namespace App\Livewire\Admin\Leads;

use App\Models\Lead;
use App\Models\Team;
use App\Models\Campaign;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

class LeadsList extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $team = '';
    public $campaign = '';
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
    public function campaigns()
    {
        return Campaign::orderBy('name')->get();
    }

    #[Computed]
    public function leads()
    {
        return Lead::with(['team', 'campaign'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status, fn($query) => $query->where('status', $this->status))
            ->when($this->team, fn($query) => $query->where('team_id', $this->team))
            ->when($this->campaign, fn($query) => $query->where('campaign_id', $this->campaign))
            ->when($this->dateRange !== 'all', function ($query) {
                $query->where('created_at', '>=', now()->sub($this->dateRange));
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function exportCsv()
    {
        $filename = 'leads-' . now()->format('Y-m-d') . '.csv';
        
        return response()->streamDownload(function () {
            $csv = fopen('php://output', 'w');
            
            // Add headers
            fputcsv($csv, ['Name', 'Email', 'Phone', 'Status', 'Team', 'Campaign', 'Created At']);
            
            // Add data
            Lead::with(['team', 'campaign'])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%')
                            ->orWhere('phone', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->status, fn($query) => $query->where('status', $this->status))
                ->when($this->team, fn($query) => $query->where('team_id', $this->team))
                ->when($this->campaign, fn($query) => $query->where('campaign_id', $this->campaign))
                ->when($this->dateRange !== 'all', function ($query) {
                    $query->where('created_at', '>=', now()->sub($this->dateRange));
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->chunk(1000, function ($leads) use ($csv) {
                    foreach ($leads as $lead) {
                        fputcsv($csv, [
                            $lead->name,
                            $lead->email,
                            $lead->phone,
                            $lead->status,
                            $lead->team?->name,
                            $lead->campaign?->name,
                            $lead->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                });
            
            fclose($csv);
        }, $filename);
    }

    public function render()
    {
        return view('livewire.admin.leads.leads-list', [
            'leads' => $this->leads,
            'teams' => $this->teams,
            'campaigns' => $this->campaigns,
        ]);
    }
}
