<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivityMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'date',
        'total_activities',
        'total_duration',
        'session_count',
        'activity_breakdown',
        'section_durations',
        'hourly_activity',
    ];

    protected $casts = [
        'date' => 'date',
        'activity_breakdown' => 'array',
        'section_durations' => 'array',
        'hourly_activity' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function getAverageSessionDurationAttribute()
    {
        return $this->session_count > 0 ? $this->total_duration / $this->session_count : 0;
    }

    public function getMostActiveHourAttribute()
    {
        if (!$this->hourly_activity) {
            return null;
        }

        $maxActivity = max($this->hourly_activity);
        return array_search($maxActivity, $this->hourly_activity);
    }

    public function getMostActiveTimeRangeAttribute()
    {
        if (!$this->hourly_activity) {
            return null;
        }

        $hours = array_keys($this->hourly_activity);
        $values = array_values($this->hourly_activity);
        
        $maxSum = 0;
        $maxStart = 0;
        
        for ($i = 0; $i < 24 - 3; $i++) {
            $sum = $values[$i] + $values[$i + 1] + $values[$i + 2] + $values[$i + 3];
            if ($sum > $maxSum) {
                $maxSum = $sum;
                $maxStart = $i;
            }
        }

        return [
            'start' => $maxStart,
            'end' => $maxStart + 4,
            'activity' => $maxSum,
        ];
    }

    public function getTopActivitiesAttribute()
    {
        if (!$this->activity_breakdown) {
            return [];
        }

        arsort($this->activity_breakdown);
        return array_slice($this->activity_breakdown, 0, 5, true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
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
