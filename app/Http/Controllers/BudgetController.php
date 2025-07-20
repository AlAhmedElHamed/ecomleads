<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Budget\StoreBudgetRequest;
use App\Http\Requests\Budget\UpdateBudgetRequest;
use App\Models\Budget;
use App\Services\Billing\BillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    private BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $budgets = $this->billingService->getBudgetAllocation($team);

        return response()->json([
            'budgets' => $budgets,
            'total_allocated' => $budgets->sum('amount'),
            'total_remaining' => $budgets->sum('remaining_budget')
        ]);
    }

    public function store(StoreBudgetRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $budget = $this->billingService->createBudget($team, $request->validated());

        return response()->json($budget, 201);
    }

    public function show(Budget $budget): JsonResponse
    {
        $this->authorize('view', $budget);

        return response()->json([
            'budget' => $budget->load(['category', 'allocations']),
            'spending_history' => $budget->spendingHistory()
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('category')
        ]);
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): JsonResponse
    {
        $this->authorize('update', $budget);
        
        $budget = $this->billingService->updateBudget($budget, $request->validated());

        return response()->json($budget);
    }

    public function destroy(Budget $budget): JsonResponse
    {
        $this->authorize('delete', $budget);

        $budget->delete();

        return response()->json(null, 204);
    }

    public function analytics(Budget $budget): JsonResponse
    {
        $this->authorize('view', $budget);

        return response()->json([
            'daily_spending' => $budget->dailySpending(),
            'category_distribution' => $budget->categoryDistribution(),
            'spending_trends' => $budget->spendingTrends(),
            'projected_spending' => $budget->projectedSpending(),
            'budget_alerts' => $budget->budgetAlerts()
        ]);
    }

    public function allocations(Budget $budget): JsonResponse
    {
        $this->authorize('view', $budget);

        return response()->json([
            'allocations' => $budget->allocations()
                ->with('category')
                ->get()
                ->groupBy('category.name'),
            'total_allocated' => $budget->allocations()->sum('amount'),
            'unallocated_amount' => $budget->amount - $budget->allocations()->sum('amount')
        ]);
    }
}
