<?php

namespace App\Livewire\Marketing;

use App\Models\Lead;
use App\Models\Team;
use App\Models\Campaign;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class LeadManager extends Component
{
    use WithPagination;

    public Team $team;
    public ?Lead $editingLead = null;
    public array $filters = [
        'campaign_id' => '',
        'status' => '',
        'source' => '',
        'dateRange' => '',
        'search' => '',
    ];

    protected $rules = [
        'editingLead.campaign_id' => 'required|exists:campaigns,id',
        'editingLead.name' => 'required|string|max:255',
        'editingLead.email' => 'required|email|max:255',
        'editingLead.phone' => 'required|string|max:20',
        'editingLead.status' => 'required|in:new,contacted,qualified,converted,lost',
        'editingLead.source' => 'required|string|max:50',
        'editingLead.notes' => 'nullable|string',
    ];

    public function mount(Team $team)
    {
        if (!auth()->user()->can('manage_leads', $team)) {
            abort(403);
        }
        $this->team = $team;
    }

    public function createLead()
    {
        if (!auth()->user()->can('create_leads', $this->team)) {
            abort(403);
        }
        $this->editingLead = new Lead();
        $this->editingLead->team_id = $this->team->id;
        $this->dispatch('open-modal', 'lead-form');
    }

    public function editLead(Lead $lead)
    {
        if (!auth()->user()->can('manage_leads', $this->team)) {
            abort(403);
        }
        $this->editingLead = $lead;
        $this->dispatch('open-modal', 'lead-form');
    }

    public function saveLead()
    {
        if (!auth()->user()->can('manage_leads', $this->team)) {
            abort(403);
        }
        $this->validate();
        $this->editingLead->team_id = $this->team->id;
        $this->editingLead->save();

        $this->dispatch('close-modal', 'lead-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Lead saved successfully'),
        ]);
    }

    public function updateLeadStatus(Lead $lead, string $status)
    {
        $lead->status = $status;
        $lead->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Lead status updated'),
        ]);
    }

    public function exportLeads()
    {
        return response()->streamDownload(function () {
            $leads = $this->getFilteredLeadsQuery()->get();
            $headers = ['Name', 'Email', 'Phone', 'Status', 'Source', 'Campaign', 'Created At'];
            
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);

            foreach ($leads as $lead) {
                fputcsv($handle, [
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->status,
                    $lead->source,
                    $lead->campaign->name,
                    $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 'leads.csv');
    }

    private function getFilteredLeadsQuery()
    {
        return Lead::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['campaign_id'], fn($query, $campaignId) => 
                $query->where('campaign_id', $campaignId)
            )
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['source'], fn($query, $source) => 
                $query->where('source', $source)
            )
            ->when($this->filters['dateRange'], function($query, $dateRange) {
                [$start, $end] = explode(' - ', $dateRange);
                return $query->whereBetween('created_at', [$start, $end]);
            })
            ->when($this->filters['search'], fn($query, $search) => 
                $query->where(function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
            );
    }

    public function render()
    {
        $leads = $this->getFilteredLeadsQuery()
            ->with('campaign')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $metrics = [
            'total_leads' => DB::table('leads')
                ->where('team_id', $this->team->id)
                ->count(),
            'converted_leads' => DB::table('leads')
                ->where('team_id', $this->team->id)
                ->where('status', 'converted')
                ->count(),
            'conversion_rate' => DB::table('leads')
                ->where('team_id', $this->team->id)
                ->where('status', 'converted')
                ->count() / max(1, DB::table('leads')->where('team_id', $this->team->id)->count()) * 100,
        ];

        $campaigns = Campaign::where('team_id', $this->team->id)
            ->select('id', 'name')
            ->get();

        $sources = Lead::where('team_id', $this->team->id)
            ->select('source')
            ->distinct()
            ->pluck('source');

        return view('livewire.marketing.lead-manager', [
            'leads' => $leads,
            'metrics' => $metrics,
            'campaigns' => $campaigns,
            'sources' => $sources,
        ]);
    }
}
