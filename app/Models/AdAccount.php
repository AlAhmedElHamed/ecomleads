<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'social_account_id',
        'platform_account_id',
        'name',
        'currency',
        'timezone',
        'status',
        'balance',
        'spend_cap',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'status' => 'boolean',
        'balance' => 'decimal:2',
        'spend_cap' => 'decimal:2'
    ];

    public function socialAccount(): BelongsTo
    {
        return $this->belongsTo(SocialAccount::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
