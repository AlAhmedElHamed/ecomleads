<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id',
        'plan_id',
        'status',
        'trial_ends_at',
        'ends_at',
        'next_billing_date',
        'billing_cycle',
        'amount',
        'currency'
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'ends_at' => 'datetime',
        'next_billing_date' => 'datetime',
        'amount' => 'decimal:2'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isOnTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function isCancelled()
    {
        return $this->ends_at !== null;
    }

    public function hasExpired()
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    public function cancelled()
    {
        return !is_null($this->ends_at) && $this->ends_at->isFuture();
    }

    public function onGracePeriod()
    {
        return $this->cancelled() && $this->ends_at->isFuture();
    }

    public function recurring()
    {
        return !$this->cancelled();
    }

    public function ended()
    {
        return $this->cancelled() && !$this->onGracePeriod();
    }
}
