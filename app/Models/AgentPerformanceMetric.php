<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentPerformanceMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'date',
        'tickets_resolved',
        'average_response_time',
        'average_resolution_time',
        'customer_satisfaction_score',
        'first_response_time',
        'quality_score',
    ];

    protected $casts = [
        'date' => 'date',
        'tickets_resolved' => 'integer',
        'average_response_time' => 'integer',
        'average_resolution_time' => 'integer',
        'customer_satisfaction_score' => 'float',
        'first_response_time' => 'integer',
        'quality_score' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
