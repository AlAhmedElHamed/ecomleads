<?php

namespace App\Http\Livewire\Admin;

use App\Models\Campaign;
use Livewire\Component;
use Livewire\WithPagination;

class MobileCampaignsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'start_date';
    public $sortDirection = 'desc';
    public $perPage = 10;
    public $filters = [
        'status' => '',
        'dateRange' => '',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'start_date'],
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
        $campaigns = Campaign::query()
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filters['status'], function ($query) {
                $query->where('status', $this->filters['status']);
            })
            ->when($this->filters['dateRange'], function ($query) {
                switch ($this->filters['dateRange']) {
                    case 'today':
                        $query->whereDate('start_date', today());
                        break;
                    case 'this_week':
                        $query->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'this_month':
                        $query->whereMonth('start_date', now()->month)
                            ->whereYear('start_date', now()->year);
                        break;
                    case 'this_year':
                        $query->whereYear('start_date', now()->year);
                        break;
                }
            })
            ->withCount('leads')
            ->withSum('leads', 'revenue')
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Calculate additional metrics
        $campaigns->getCollection()->transform(function ($campaign) {
            $campaign->conversion_rate = $campaign->leads_count > 0 
                ? round(($campaign->converted_leads_count / $campaign->leads_count) * 100, 2) 
                : 0;
            
            $campaign->roi = $campaign->budget > 0 
                ? round(($campaign->leads_sum_revenue - $campaign->budget) / $campaign->budget, 2) 
                : 0;
            
            $campaign->progress = now()->between($campaign->start_date, $campaign->end_date)
                ? round((now()->diffInDays($campaign->start_date) / $campaign->start_date->diffInDays($campaign->end_date)) * 100, 2)
                : ($campaign->end_date->isPast() ? 100 : 0);
            
            return $campaign;
        });

        return view('livewire.admin.mobile-campaigns-table', [
            'campaigns' => $campaigns,
        ]);
    }

    public function create()
    {
        $this->emit('openModal', 'admin.campaigns.create-campaign');
    }

    public function edit($campaignId)
    {
        $this->emit('openModal', 'admin.campaigns.edit-campaign', ['campaignId' => $campaignId]);
    }

    public function delete($campaignId)
    {
        $this->emit('openModal', 'admin.campaigns.delete-campaign', ['campaignId' => $campaignId]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            echo $this->generateCsv();
        }, 'campaigns.csv');
    }

    protected function generateCsv()
    {
        $campaigns = Campaign::query()
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filters['status'], function ($query) {
                $query->where('status', $this->filters['status']);
            })
            ->when($this->filters['dateRange'], function ($query) {
                switch ($this->filters['dateRange']) {
                    case 'today':
                        $query->whereDate('start_date', today());
                        break;
                    case 'this_week':
                        $query->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'this_month':
                        $query->whereMonth('start_date', now()->month)
                            ->whereYear('start_date', now()->year);
                        break;
                    case 'this_year':
                        $query->whereYear('start_date', now()->year);
                        break;
                }
            })
            ->withCount('leads')
            ->withSum('leads', 'revenue')
            ->orderBy($this->sortField, $this->sortDirection)
            ->get();

        $headers = [
            'Name',
            'Description',
            'Status',
            'Start Date',
            'End Date',
            'Budget',
            'Total Leads',
            'Revenue',
            'ROI',
            'Conversion Rate',
            'Progress'
        ];

        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);

        foreach ($campaigns as $campaign) {
            $conversion_rate = $campaign->leads_count > 0 
                ? round(($campaign->converted_leads_count / $campaign->leads_count) * 100, 2) 
                : 0;
            
            $roi = $campaign->budget > 0 
                ? round(($campaign->leads_sum_revenue - $campaign->budget) / $campaign->budget, 2) 
                : 0;
            
            $progress = now()->between($campaign->start_date, $campaign->end_date)
                ? round((now()->diffInDays($campaign->start_date) / $campaign->start_date->diffInDays($campaign->end_date)) * 100, 2)
                : ($campaign->end_date->isPast() ? 100 : 0);

            fputcsv($output, [
                $campaign->name,
                $campaign->description,
                $campaign->status,
                $campaign->start_date->format('Y-m-d'),
                $campaign->end_date->format('Y-m-d'),
                $campaign->budget,
                $campaign->leads_count,
                $campaign->leads_sum_revenue,
                $roi,
                $conversion_rate,
                $progress
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}
