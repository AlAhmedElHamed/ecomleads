<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id',
        'subscription_id',
        'amount',
        'currency',
        'status',
        'invoice_number',
        'billing_date',
        'due_date',
        'paid_at'
    ];

    protected $casts = [
        'billing_date' => 'datetime',
        'due_date' => 'datetime',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isOverdue()
    {
        return !$this->isPaid() && $this->due_date->isPast();
    }
}
