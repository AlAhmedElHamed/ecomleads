<?php

namespace App\Livewire\Marketing;

use App\Models\Campaign;
use App\Models\Team;
use App\Models\BudgetLog;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class BudgetTracker extends Component
{
    use WithPagination;

    public Team $team;
    public ?BudgetLog $editingLog = null;
    public array $filters = [
        'campaign_id' => '',
        'dateRange' => '',
        'type' => '',
    ];

    protected $rules = [
        'editingLog.campaign_id' => 'required|exists:campaigns,id',
        'editingLog.amount' => 'required|numeric',
        'editingLog.type' => 'required|in:allocation,expense,adjustment',
        'editingLog.description' => 'required|string|max:255',
        'editingLog.date' => 'required|date',
    ];

    public function mount(Team $team)
    {
        if (!auth()->user()->can('manage_budgets', $team)) {
            abort(403);
        }
        $this->team = $team;
    }

    public function createLog()
    {
        if (!auth()->user()->can('manage_budgets', $this->team)) {
            abort(403);
        }
        $this->editingLog = new BudgetLog();
        $this->dispatch('open-modal', 'budget-log-form');
    }

    public function editLog(BudgetLog $log)
    {
        if (!auth()->user()->can('manage_budgets', $this->team)) {
            abort(403);
        }
        $this->editingLog = $log;
        $this->dispatch('open-modal', 'budget-log-form');
    }

    public function saveLog()
    {
        if (!auth()->user()->can('manage_budgets', $this->team)) {
            abort(403);
        }
        $this->validate();
        
        if (!$this->editingLog->exists) {
            $campaign = Campaign::find($this->editingLog->campaign_id);
            if ($this->editingLog->type === 'expense') {
                $campaign->decrement('budget', $this->editingLog->amount);
            } else {
                $campaign->increment('budget', $this->editingLog->amount);
            }
        }
        
        $this->editingLog->team_id = $this->team->id;
        $this->editingLog->save();
        
        $this->dispatch('close-modal', 'budget-log-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Budget log saved successfully'),
        ]);
    }

    public function render()
    {
        $logs = BudgetLog::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['campaign_id'], fn($query, $campaignId) => 
                $query->where('campaign_id', $campaignId)
            )
            ->when($this->filters['type'], fn($query, $type) => 
                $query->where('type', $type)
            )
            ->when($this->filters['dateRange'], function($query, $dateRange) {
                [$start, $end] = explode(' - ', $dateRange);
                return $query->whereBetween('date', [$start, $end]);
            })
            ->with('campaign')
            ->orderBy('date', 'desc')
            ->paginate(10);

        $metrics = [
            'total_budget' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->sum('budget'),
            'total_spent' => DB::table('budget_logs')
                ->where('team_id', $this->team->id)
                ->where('type', 'expense')
                ->sum('amount'),
            'remaining_budget' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->sum('budget') - DB::table('budget_logs')
                ->where('team_id', $this->team->id)
                ->where('type', 'expense')
                ->sum('amount'),
        ];

        $campaigns = Campaign::where('team_id', $this->team->id)
            ->where('status', '!=', 'completed')
            ->select('id', 'name')
            ->get();

        return view('livewire.marketing.budget-tracker', [
            'logs' => $logs,
            'metrics' => $metrics,
            'campaigns' => $campaigns,
        ]);
    }
}
