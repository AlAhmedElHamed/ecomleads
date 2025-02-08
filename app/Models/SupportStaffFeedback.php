<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SupportStaffFeedback extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'team_id',
        'ticket_id',
        'rating',
        'comment',
        'feedback_data',
    ];

    protected $casts = [
        'rating' => 'integer',
        'feedback_data' => 'array',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['rating', 'comment'])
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

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class);
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeHighRated($query)
    {
        return $query->where('rating', '>=', 4);
    }

    public function scopeLowRated($query)
    {
        return $query->where('rating', '<=', 2);
    }

    protected static function booted()
    {
        static::created(function ($feedback) {
            $performance = SupportStaffPerformance::firstOrCreate([
                'user_id' => $feedback->user_id,
                'team_id' => $feedback->team_id,
                'date' => now()->toDateString(),
            ]);

            $performance->updateMetrics();
        });

        static::updated(function ($feedback) {
            $performance = SupportStaffPerformance::firstOrCreate([
                'user_id' => $feedback->user_id,
                'team_id' => $feedback->team_id,
                'date' => $feedback->created_at->toDateString(),
            ]);

            $performance->updateMetrics();
        });
    }
}
