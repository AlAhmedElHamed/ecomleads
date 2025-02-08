<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use App\Services\BudgetService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageBudgets extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedBudget = null;
    public $showDeleteModal = false;
    public $showAdjustModal = false;
    public $adjustmentAmount = 0;
    public $adjustmentReason = '';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public function mount()
    {
        $this->authorize('viewAny', Budget::class);
    }

    public function confirmDelete(Budget $budget)
    {
        $this->authorize('delete', $budget);
        $this->selectedBudget = $budget;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $this->authorize('delete', $this->selectedBudget);
        $this->selectedBudget->delete();
        
        session()->flash('success', 'Budget deleted successfully.');
        $this->reset(['selectedBudget', 'showDeleteModal']);
    }

    public function showAdjustmentModal(Budget $budget)
    {
        $this->authorize('update', $budget);
        $this->selectedBudget = $budget;
        $this->showAdjustModal = true;
    }

    public function adjustBudget()
    {
        $this->authorize('update', $this->selectedBudget);
        
        $this->validate([
            'adjustmentAmount' => 'required|numeric|not_in:0',
            'adjustmentReason' => 'required|string|max:255'
        ]);

        $budgetService = app(BudgetService::class);
        
        try {
            if ($this->adjustmentAmount > 0) {
                $budgetService->updateBudget($this->selectedBudget, [
                    'amount' => $this->selectedBudget->amount + $this->adjustmentAmount
                ]);
            } else {
                $budgetService->recordSpend(
                    $this->selectedBudget,
                    abs($this->adjustmentAmount),
                    $this->adjustmentReason
                );
            }

            session()->flash('success', 'Budget adjusted successfully.');
            $this->reset(['selectedBudget', 'showAdjustModal', 'adjustmentAmount', 'adjustmentReason']);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $budgets = Budget::query()
            ->where('user_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('budgetable', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })->orWhere('id', 'like', '%' . $this->search . '%');
                });
            })
            ->with('budgetable')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.budgets.manage-budgets', [
            'budgets' => $budgets
        ]);
    }
}
