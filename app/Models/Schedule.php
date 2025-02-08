<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'schedulable_type',
        'schedulable_id',
        'status',
        'start_time',
        'end_time',
        'time_zone',
        'days_of_week', // JSON array of days (0-6, 0 = Sunday)
        'blackout_periods', // JSON array of date ranges
        'pause_periods', // JSON array of date ranges
        'metadata'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'days_of_week' => 'array',
        'blackout_periods' => 'array',
        'pause_periods' => 'array',
        'metadata' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedulable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        // Check if within overall schedule period
        if ($this->start_time && $now->lt($this->start_time)) {
            return false;
        }
        if ($this->end_time && $now->gt($this->end_time)) {
            return false;
        }

        // Check if current day is allowed
        if (!empty($this->days_of_week) && !in_array($now->dayOfWeek, $this->days_of_week)) {
            return false;
        }

        // Check blackout periods
        if (!empty($this->blackout_periods)) {
            foreach ($this->blackout_periods as $period) {
                $start = \Carbon\Carbon::parse($period['start']);
                $end = \Carbon\Carbon::parse($period['end']);
                if ($now->between($start, $end)) {
                    return false;
                }
            }
        }

        // Check pause periods
        if (!empty($this->pause_periods)) {
            foreach ($this->pause_periods as $period) {
                $start = \Carbon\Carbon::parse($period['start']);
                $end = \Carbon\Carbon::parse($period['end']);
                if ($now->between($start, $end)) {
                    return false;
                }
            }
        }

        return true;
    }

    public function getNextActiveTime(): ?\Carbon\Carbon
    {
        if ($this->status !== 'active') {
            return null;
        }

        $now = now();
        $nextActive = clone $now;

        // If before start time, return start time
        if ($this->start_time && $now->lt($this->start_time)) {
            return $this->start_time;
        }

        // If after end time, no next active time
        if ($this->end_time && $now->gt($this->end_time)) {
            return null;
        }

        // Check pause periods
        if (!empty($this->pause_periods)) {
            foreach ($this->pause_periods as $period) {
                $pauseEnd = \Carbon\Carbon::parse($period['end']);
                if ($now->lt($pauseEnd)) {
                    $nextActive = max($nextActive, $pauseEnd);
                }
            }
        }

        // Check blackout periods
        if (!empty($this->blackout_periods)) {
            foreach ($this->blackout_periods as $period) {
                $blackoutEnd = \Carbon\Carbon::parse($period['end']);
                if ($now->lt($blackoutEnd)) {
                    $nextActive = max($nextActive, $blackoutEnd);
                }
            }
        }

        // If specific days are set, find next allowed day
        if (!empty($this->days_of_week)) {
            while (!in_array($nextActive->dayOfWeek, $this->days_of_week)) {
                $nextActive->addDay();
            }
        }

        return $nextActive;
    }
}
