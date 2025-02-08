<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SupportStaffPerformance extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'support_staff_performance';

    protected $fillable = [
        'user_id',
        'team_id',
        'date',
        'tickets_handled',
        'tickets_resolved',
        'average_response_time',
        'average_resolution_time',
        'customer_satisfaction_score',
        'first_response_time',
        'resolution_rate',
        'response_times',
        'resolution_times',
        'satisfaction_scores',
    ];

    protected $casts = [
        'date' => 'date',
        'response_times' => 'array',
        'resolution_times' => 'array',
        'satisfaction_scores' => 'array',
        'resolution_rate' => 'float',
        'customer_satisfaction_score' => 'float',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['tickets_handled', 'tickets_resolved', 'customer_satisfaction_score'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function feedback()
    {
        return $this->hasMany(SupportStaffFeedback::class, 'user_id', 'user_id')
            ->where('team_id', $this->team_id)
            ->whereDate('created_at', $this->date);
    }

    public function updateMetrics()
    {
        $feedbackToday = $this->feedback;
        
        $this->customer_satisfaction_score = $feedbackToday->avg('rating') ?? 0;
        $this->satisfaction_scores = $feedbackToday->pluck('rating')->toArray();
        
        $tickets = SupportTicket::where('assigned_to', $this->user_id)
            ->where('team_id', $this->team_id)
            ->whereDate('created_at', $this->date)
            ->get();

        $this->tickets_handled = $tickets->count();
        $this->tickets_resolved = $tickets->where('status', 'resolved')->count();
        
        $responseTimes = $tickets->map(function ($ticket) {
            return $ticket->first_response_time;
        })->filter()->toArray();
        
        $resolutionTimes = $tickets->map(function ($ticket) {
            return $ticket->resolution_time;
        })->filter()->toArray();

        $this->response_times = $responseTimes;
        $this->resolution_times = $resolutionTimes;
        
        $this->average_response_time = count($responseTimes) > 0 ? array_sum($responseTimes) / count($responseTimes) : 0;
        $this->average_resolution_time = count($resolutionTimes) > 0 ? array_sum($resolutionTimes) / count($resolutionTimes) : 0;
        
        $this->resolution_rate = $this->tickets_handled > 0 
            ? ($this->tickets_resolved / $this->tickets_handled) * 100 
            : 0;

        $this->save();
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }
}
