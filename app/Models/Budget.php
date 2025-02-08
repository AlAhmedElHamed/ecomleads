<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Budget extends Model
{
    protected $fillable = [
        'user_id',
        'budgetable_type',
        'budgetable_id',
        'amount',
        'currency',
        'period', // daily, lifetime
        'start_date',
        'end_date',
        'status',
        'spend_cap',
        'remaining_budget',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'spend_cap' => 'decimal:2',
        'remaining_budget' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'metadata' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function budgetable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getRemainingPercentageAttribute(): float
    {
        if ($this->amount <= 0) {
            return 0;
        }
        return ($this->remaining_budget / $this->amount) * 100;
    }

    public function getDailySpendAttribute(): float
    {
        if (!$this->start_date || !$this->end_date) {
            return $this->amount;
        }

        $days = $this->start_date->diffInDays($this->end_date) + 1;
        return $this->amount / $days;
    }
}
