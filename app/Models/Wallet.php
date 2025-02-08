<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'balance',
        'currency',
        'is_active',
        'auto_recharge',
        'auto_recharge_threshold',
        'auto_recharge_amount',
        'spending_limit',
        'spending_period',
        'metadata',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'is_active' => 'boolean',
        'auto_recharge' => 'boolean',
        'auto_recharge_threshold' => 'decimal:2',
        'auto_recharge_amount' => 'decimal:2',
        'spending_limit' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function credit(float $amount, array $metadata = []): Transaction
    {
        return $this->createTransaction('credit', $amount, $metadata);
    }

    public function debit(float $amount, array $metadata = []): Transaction
    {
        if (!$this->canDebit($amount)) {
            throw new \Exception('Insufficient funds or spending limit reached');
        }

        return $this->createTransaction('debit', $amount, $metadata);
    }

    public function canDebit(float $amount): bool
    {
        if ($amount > $this->balance) {
            return false;
        }

        if ($this->spending_limit && $this->spending_period) {
            $periodSpending = $this->getPeriodSpending();
            if (($periodSpending + $amount) > $this->spending_limit) {
                return false;
            }
        }

        return true;
    }

    public function shouldAutoRecharge(): bool
    {
        if (!$this->auto_recharge || !$this->auto_recharge_threshold || !$this->auto_recharge_amount) {
            return false;
        }

        return $this->balance <= $this->auto_recharge_threshold;
    }

    public function getPeriodSpending(): float
    {
        $startDate = match($this->spending_period) {
            'daily' => now()->startOfDay(),
            'weekly' => now()->startOfWeek(),
            'monthly' => now()->startOfMonth(),
            'yearly' => now()->startOfYear(),
            default => null,
        };

        if (!$startDate) {
            return 0;
        }

        return $this->transactions()
            ->where('type', 'debit')
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->sum('amount');
    }

    protected function createTransaction(string $type, float $amount, array $metadata = []): Transaction
    {
        return $this->transactions()->create([
            'type' => $type,
            'amount' => $amount,
            'currency' => $this->currency,
            'status' => 'pending',
            'metadata' => $metadata,
            'team_id' => $this->team_id,
            'created_by' => $this->created_by,
        ]);
    }

    public function updateBalance(): bool
    {
        $balance = $this->transactions()
            ->where('status', 'completed')
            ->selectRaw('SUM(CASE WHEN type = "credit" THEN amount ELSE -amount END) as balance')
            ->value('balance') ?? 0;

        return $this->update(['balance' => $balance]);
    }
}
