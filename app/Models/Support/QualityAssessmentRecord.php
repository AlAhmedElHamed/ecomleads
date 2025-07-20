<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Ticket;

class QualityAssessmentRecord extends Model
{
    protected $fillable = [
        'ticket_id',
        'agent_id',
        'assessor_id',
        'communication_score',
        'technical_score',
        'process_adherence_score',
        'resolution_score',
        'feedback',
        'assessment_details',
    ];

    protected $casts = [
        'communication_score' => 'float',
        'technical_score' => 'float',
        'process_adherence_score' => 'float',
        'resolution_score' => 'float',
        'assessment_details' => 'array',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }

    public function scopeForAgent($query, User $agent)
    {
        return $query->where('agent_id', $agent->id);
    }

    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function getOverallScore(): float
    {
        return round(($this->communication_score + 
                     $this->technical_score + 
                     $this->process_adherence_score + 
                     $this->resolution_score) / 4, 2);
    }

    public function getScoreColor(): string
    {
        $score = $this->getOverallScore();
        return match(true) {
            $score >= 90 => 'green',
            $score >= 75 => 'yellow',
            default => 'red',
        };
    }
}
