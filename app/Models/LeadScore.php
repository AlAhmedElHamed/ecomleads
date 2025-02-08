<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadScore extends Model
{
    protected $fillable = [
        'lead_id',
        'score',
        'details'
    ];

    protected $casts = [
        'details' => 'array'
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function getQualificationLevel(): string
    {
        return match(true) {
            $this->score >= 80 => 'hot',
            $this->score >= 50 => 'warm',
            default => 'cold',
        };
    }
}
