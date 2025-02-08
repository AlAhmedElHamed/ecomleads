<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'notification_type',
        'channels',
        'schedule',
        'is_enabled',
    ];

    protected $casts = [
        'channels' => 'array',
        'schedule' => 'array',
        'is_enabled' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function isChannelEnabled(string $channel): bool
    {
        return $this->is_enabled && in_array($channel, $this->channels);
    }

    public function canSendNow(): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        if (!$this->schedule) {
            return true;
        }

        $now = now();
        $dayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i');

        if (!isset($this->schedule[$dayOfWeek])) {
            return false;
        }

        foreach ($this->schedule[$dayOfWeek] as $timeRange) {
            [$start, $end] = explode('-', $timeRange);
            if ($currentTime >= $start && $currentTime <= $end) {
                return true;
            }
        }

        return false;
    }

    public function getNextAvailableTime(): ?Carbon
    {
        if (!$this->is_enabled || !$this->schedule) {
            return null;
        }

        $now = now();
        $currentDayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i');

        // Check current day first
        if (isset($this->schedule[$currentDayOfWeek])) {
            foreach ($this->schedule[$currentDayOfWeek] as $timeRange) {
                [$start, $end] = explode('-', $timeRange);
                if ($currentTime < $start) {
                    return Carbon::createFromFormat('Y-m-d H:i', $now->format('Y-m-d') . ' ' . $start);
                }
            }
        }

        // Check next 7 days
        for ($i = 1; $i <= 7; $i++) {
            $nextDay = $now->copy()->addDays($i);
            $dayOfWeek = strtolower($nextDay->format('l'));
            
            if (isset($this->schedule[$dayOfWeek]) && !empty($this->schedule[$dayOfWeek])) {
                $firstTimeRange = $this->schedule[$dayOfWeek][0];
                $startTime = explode('-', $firstTimeRange)[0];
                return Carbon::createFromFormat('Y-m-d H:i', $nextDay->format('Y-m-d') . ' ' . $startTime);
            }
        }

        return null;
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    public function scopeForType($query, $type)
    {
        return $query->where('notification_type', $type);
    }
}
