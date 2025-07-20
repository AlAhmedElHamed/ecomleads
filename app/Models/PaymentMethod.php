<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id',
        'type',
        'provider',
        'last_four',
        'expiry_month',
        'expiry_year',
        'is_default',
        'card_type',
        'holder_name'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'expiry_month' => 'integer',
        'expiry_year' => 'integer'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function isExpired()
    {
        $expiryDate = now()->setYear($this->expiry_year)
                          ->setMonth($this->expiry_month)
                          ->endOfMonth();
        return $expiryDate->isPast();
    }
}
