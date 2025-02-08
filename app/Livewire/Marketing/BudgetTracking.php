<?php

namespace App\Livewire\Marketing;

use Livewire\Component;
use App\Models\Campaign;
use App\Models\Budget;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class BudgetTracking extends Component
{
    use WithPagination;

    public $showFilters = false;
    public $timeRange = 'current_month';
    public $selectedCategories = [];
    public $customStartDate;
    public $customEndDate;
    public $showBudgetModal = false;
    public $showExpenseModal = false;
    public $categories;
    
    // Form properties
    public $budgetId;
    public $category;
    public $amount;
    public $startDate;
    public $endDate;
    public $description;
    public $expenseDate;
    public $vendor;
    public $receipt;
    
    protected $queryString = [
        'timeRange' => ['except' => 'current_month'],
        'selectedCategories' => ['except' => []],
    ];

    protected $rules = [
        'category' => 'required|string',
        'amount' => 'required|numeric|min:0',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
        'description' => 'nullable|string|max:255',
        'expenseDate' => 'required|date',
        'vendor' => 'required|string|max:100',
    ];

    public function mount()
    {
        $this->categories = [
            'advertising' => 'Advertising',
            'content_creation' => 'Content Creation',
            'social_media' => 'Social Media',
            'email_marketing' => 'Email Marketing',
            'events' => 'Events',
            'software' => 'Software & Tools',
            'agency_fees' => 'Agency Fees',
            'other' => 'Other'
        ];
        
        $this->initializeDateRange();
    }

    public function initializeDateRange()
    {
        switch ($this->timeRange) {
            case 'current_month':
                $this->startDate = now()->startOfMonth();
                $this->endDate = now()->endOfMonth();
                break;
            case 'last_month':
                $this->startDate = now()->subMonth()->startOfMonth();
                $this->endDate = now()->subMonth()->endOfMonth();
                break;
            case 'quarter':
                $this->startDate = now()->startOfQuarter();
                $this->endDate = now()->endOfQuarter();
                break;
            case 'year':
                $this->startDate = now()->startOfYear();
                $this->endDate = now()->endOfYear();
                break;
            case 'custom':
                if ($this->customStartDate && $this->customEndDate) {
                    $this->startDate = Carbon::parse($this->customStartDate);
                    $this->endDate = Carbon::parse($this->customEndDate)->endOfDay();
                }
                break;
        }
    }

    public function updatedTimeRange()
    {
        $this->initializeDateRange();
    }

    public function getBudgetMetrics()
    {
        $query = Budget::query()
            ->when($this->selectedCategories, function ($q) {
                $q->whereIn('category', $this->selectedCategories);
            })
            ->whereBetween('start_date', [$this->startDate, $this->endDate])
            ->orWhereBetween('end_date', [$this->startDate, $this->endDate]);

        $budgets = $query->get();
        
        $expenses = Expense::query()
            ->when($this->selectedCategories, function ($q) {
                $q->whereIn('category', $this->selectedCategories);
            })
            ->whereBetween('expense_date', [$this->startDate, $this->endDate])
            ->get();

        return [
            'total_budget' => $budgets->sum('amount'),
            'total_spent' => $expenses->sum('amount'),
            'remaining_budget' => $budgets->sum('amount') - $expenses->sum('amount'),
            'budget_utilization' => $budgets->sum('amount') > 0 
                ? ($expenses->sum('amount') / $budgets->sum('amount') * 100) 
                : 0,
            'category_breakdown' => $this->getCategoryBreakdown($budgets, $expenses),
            'monthly_trend' => $this->getMonthlyTrend($expenses),
            'recent_expenses' => $expenses->sortByDesc('expense_date')->take(5),
        ];
    }

    protected function getCategoryBreakdown($budgets, $expenses)
    {
        $breakdown = [];
        foreach ($this->categories as $key => $name) {
            $categoryBudget = $budgets->where('category', $key)->sum('amount');
            $categorySpent = $expenses->where('category', $key)->sum('amount');
            
            $breakdown[$key] = [
                'name' => $name,
                'budget' => $categoryBudget,
                'spent' => $categorySpent,
                'remaining' => $categoryBudget - $categorySpent,
                'utilization' => $categoryBudget > 0 ? ($categorySpent / $categoryBudget * 100) : 0
            ];
        }
        return $breakdown;
    }

    protected function getMonthlyTrend($expenses)
    {
        return $expenses
            ->groupBy(function ($expense) {
                return Carbon::parse($expense->expense_date)->format('Y-m');
            })
            ->map(function ($group) {
                return [
                    'amount' => $group->sum('amount'),
                    'count' => $group->count()
                ];
            });
    }

    public function createBudget()
    {
        $this->validate([
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
            'description' => 'nullable|string|max:255'
        ]);

        Budget::create([
            'category' => $this->category,
            'amount' => $this->amount,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'description' => $this->description
        ]);

        $this->reset(['category', 'amount', 'description']);
        $this->showBudgetModal = false;
        $this->dispatch('notify', 'Budget created successfully');
    }

    public function createExpense()
    {
        $this->validate([
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expenseDate' => 'required|date',
            'vendor' => 'required|string|max:100',
            'description' => 'nullable|string|max:255'
        ]);

        Expense::create([
            'category' => $this->category,
            'amount' => $this->amount,
            'expense_date' => $this->expenseDate,
            'vendor' => $this->vendor,
            'description' => $this->description
        ]);

        $this->reset(['category', 'amount', 'vendor', 'description']);
        $this->showExpenseModal = false;
        $this->dispatch('notify', 'Expense recorded successfully');
    }

    public function editBudget($id)
    {
        $budget = Budget::findOrFail($id);
        $this->budgetId = $budget->id;
        $this->category = $budget->category;
        $this->amount = $budget->amount;
        $this->startDate = $budget->start_date;
        $this->endDate = $budget->end_date;
        $this->description = $budget->description;
        
        $this->showBudgetModal = true;
    }

    public function updateBudget()
    {
        $this->validate();
        
        $budget = Budget::findOrFail($this->budgetId);
        $budget->update([
            'category' => $this->category,
            'amount' => $this->amount,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'description' => $this->description
        ]);

        $this->reset(['budgetId', 'category', 'amount', 'description']);
        $this->showBudgetModal = false;
        $this->dispatch('notify', 'Budget updated successfully');
    }

    public function deleteBudget($id)
    {
        Budget::findOrFail($id)->delete();
        $this->dispatch('notify', 'Budget deleted successfully');
    }

    public function deleteExpense($id)
    {
        Expense::findOrFail($id)->delete();
        $this->dispatch('notify', 'Expense deleted successfully');
    }

    public function exportBudgetReport()
    {
        return response()->streamDownload(function () {
            $metrics = $this->getBudgetMetrics();
            $csv = fopen('php://output', 'w');
            
            // Headers
            fputcsv($csv, ['Category', 'Budget', 'Spent', 'Remaining', 'Utilization (%)']);
            
            // Data
            foreach ($metrics['category_breakdown'] as $category) {
                fputcsv($csv, [
                    $category['name'],
                    $category['budget'],
                    $category['spent'],
                    $category['remaining'],
                    number_format($category['utilization'], 2)
                ]);
            }
            
            fclose($csv);
        }, 'budget_report_' . now()->format('Y-m-d') . '.csv');
    }

    public function render()
    {
        $metrics = $this->getBudgetMetrics();
        
        return view('livewire.marketing.budget-tracking', [
            'metrics' => $metrics,
            'budgets' => Budget::when($this->selectedCategories, function ($query) {
                    $query->whereIn('category', $this->selectedCategories);
                })
                ->whereBetween('start_date', [$this->startDate, $this->endDate])
                ->orWhereBetween('end_date', [$this->startDate, $this->endDate])
                ->paginate(10),
        ]);
    }
}
