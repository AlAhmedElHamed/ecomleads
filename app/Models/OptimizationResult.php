<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptimizationResult extends Model
{
    protected $fillable = [
        'campaign_id',
        'team_id',
        'date',
        'type',
        'results',
        'metadata',
    ];

    protected $casts = [
        'date' => 'datetime',
        'results' => 'array',
        'metadata' => 'array',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
