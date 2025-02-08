<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class AdSet extends Model
{
    protected $fillable = [
        'user_id',
        'campaign_id',
        'platform_adset_id',
        'name',
        'status',
        'targeting',
        'daily_budget',
        'lifetime_budget',
        'start_time',
        'end_time',
        'bid_amount',
        'bid_strategy',
        'billing_event',
        'optimization_goal'
    ];

    protected $casts = [
        'targeting' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'daily_budget' => 'decimal:2',
        'lifetime_budget' => 'decimal:2',
        'bid_amount' => 'decimal:2'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function budget(): MorphOne
    {
        return $this->morphOne(Budget::class, 'budgetable');
    }

    public function schedule(): MorphOne
    {
        return $this->morphOne(Schedule::class, 'schedulable');
    }
}
