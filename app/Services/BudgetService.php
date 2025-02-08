<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\BudgetLog;
use Illuminate\Database\Eloquent\Model;

class BudgetService
{
    public function createBudget(Model $budgetable, array $data): Budget
    {
        $budget = new Budget([
            'user_id' => auth()->id(),
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'USD',
            'period' => $data['period'],
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => 'active',
            'spend_cap' => $data['spend_cap'] ?? null,
            'remaining_budget' => $data['amount'],
            'metadata' => $data['metadata'] ?? null
        ]);

        $budgetable->budget()->save($budget);
        return $budget;
    }

    public function updateBudget(Budget $budget, array $data): Budget
    {
        $oldAmount = $budget->amount;
        $newAmount = $data['amount'] ?? $oldAmount;

        if ($newAmount !== $oldAmount) {
            $adjustment = $newAmount - $oldAmount;
            $budget->remaining_budget += $adjustment;

            $this->logBudgetChange($budget, $adjustment, 'adjustment', 'Budget amount updated');
        }

        $budget->update(array_filter([
            'amount' => $newAmount,
            'currency' => $data['currency'] ?? null,
            'period' => $data['period'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'spend_cap' => $data['spend_cap'] ?? null,
            'metadata' => $data['metadata'] ?? null
        ]));

        return $budget;
    }

    public function recordSpend(Budget $budget, float $amount, string $description, ?array $reference = null): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Spend amount must be greater than zero');
        }

        if ($amount > $budget->remaining_budget) {
            throw new \RuntimeException('Insufficient budget');
        }

        $budget->remaining_budget -= $amount;
        $budget->save();

        $this->logBudgetChange($budget, -$amount, 'spend', $description, $reference);
    }

    public function recordRefund(Budget $budget, float $amount, string $description, ?array $reference = null): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Refund amount must be greater than zero');
        }

        $budget->remaining_budget += $amount;
        $budget->save();

        $this->logBudgetChange($budget, $amount, 'refund', $description, $reference);
    }

    public function checkBudgetAvailability(Budget $budget, float $amount): bool
    {
        return $budget->status === 'active' && $budget->remaining_budget >= $amount;
    }

    protected function logBudgetChange(Budget $budget, float $amount, string $type, string $description, ?array $reference = null): void
    {
        BudgetLog::create([
            'budget_id' => $budget->id,
            'amount' => $amount,
            'type' => $type,
            'description' => $description,
            'reference_type' => $reference['type'] ?? null,
            'reference_id' => $reference['id'] ?? null,
            'metadata' => $reference['metadata'] ?? null
        ]);
    }
}
