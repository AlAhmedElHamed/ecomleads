<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use App\Models\Campaign;
use App\Models\AdSet;
use App\Services\BudgetService;
use Livewire\Component;

class CreateBudget extends Component
{
    public $budgetableType = '';
    public $budgetableId = '';
    public $amount = '';
    public $currency = 'USD';
    public $period = 'daily';
    public $startDate = '';
    public $endDate = '';
    public $status = 'active';

    public function mount()
    {
        $this->authorize('create', Budget::class);
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addMonth()->format('Y-m-d');
    }

    public function getBudgetableTypesProperty()
    {
        return [
            Campaign::class => 'Campaign',
            AdSet::class => 'Ad Set'
        ];
    }

    public function getAvailableBudgetablesProperty()
    {
        if (!$this->budgetableType) {
            return collect();
        }

        return $this->budgetableType::query()
            ->where('user_id', auth()->id())
            ->whereDoesntHave('budget')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name
                ];
            });
    }

    public function save()
    {
        $this->validate([
            'budgetableType' => 'required|string|in:' . implode(',', array_keys($this->budgetableTypes)),
            'budgetableId' => 'required|exists:' . $this->budgetableType . ',id',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'period' => 'required|string|in:daily,weekly,monthly,lifetime',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
            'status' => 'required|string|in:active,paused'
        ]);

        $budgetable = $this->budgetableType::findOrFail($this->budgetableId);
        $this->authorize('update', $budgetable);

        try {
            $budgetService = app(BudgetService::class);
            $budget = $budgetService->createBudget($budgetable, [
                'amount' => $this->amount,
                'currency' => $this->currency,
                'period' => $this->period,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'status' => $this->status
            ]);

            session()->flash('success', 'Budget created successfully.');
            return redirect()->route('budgets.index');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.budgets.create-budget');
    }
}
