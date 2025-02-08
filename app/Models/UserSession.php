<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'session_id',
        'started_at',
        'last_activity_at',
        'ended_at',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'location_data',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'ended_at' => 'datetime',
        'location_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function activities()
    {
        return $this->hasMany(UserActivity::class, 'user_id', 'user_id')
            ->whereBetween('started_at', [$this->started_at, $this->ended_at ?? now()]);
    }

    public function getDurationAttribute()
    {
        $endTime = $this->ended_at ?? now();
        return $this->started_at->diffInSeconds($endTime);
    }

    public function updateLastActivity()
    {
        $this->last_activity_at = now();
        $this->save();
    }

    public function end()
    {
        if (!$this->ended_at) {
            $this->ended_at = now();
            $this->save();
        }
    }

    public function isActive()
    {
        if ($this->ended_at) {
            return false;
        }

        return $this->last_activity_at->diffInMinutes(now()) < 30;
    }

    public function scopeActive($query)
    {
        return $query->whereNull('ended_at')
            ->where('last_activity_at', '>', now()->subMinutes(30));
    }

    public function scopeInactive($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('ended_at')
                ->orWhere('last_activity_at', '<=', now()->subMinutes(30));
        });
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeRecentFirst($query)
    {
        return $query->orderBy('started_at', 'desc');
    }
}
