<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Team;

class AgentPerformanceMetric extends Model
{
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

    public function scopeForTeam($query, Team $team)
    {
        return $query->where('team_id', $team->id);
    }

    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function getResponseTimeFormatted(): string
    {
        return gmdate('H:i:s', $this->average_response_time);
    }

    public function getResolutionTimeFormatted(): string
    {
        return gmdate('H:i:s', $this->average_resolution_time);
    }
}
