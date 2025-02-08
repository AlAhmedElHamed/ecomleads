<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NotificationDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_id',
        'user_id',
        'team_id',
        'type',
        'channel',
        'status',
        'title',
        'body',
        'data',
        'scheduled_for',
        'sent_at',
        'read_at',
        'interacted_at',
        'error',
    ];

    protected $casts = [
        'data' => 'array',
        'scheduled_for' => 'datetime',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'interacted_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($notification) {
            if (!$notification->notification_id) {
                $notification->notification_id = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function batch()
    {
        return $this->belongsTo(NotificationBatch::class);
    }

    public function markAsRead()
    {
        if (!$this->read_at) {
            $this->read_at = now();
            $this->save();
        }
    }

    public function markAsInteracted()
    {
        if (!$this->interacted_at) {
            $this->interacted_at = now();
            $this->save();
        }
    }

    public function markAsSent()
    {
        $this->status = 'sent';
        $this->sent_at = now();
        $this->save();
    }

    public function markAsFailed(string $error)
    {
        $this->status = 'failed';
        $this->error = $error;
        $this->save();
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function isInteracted(): bool
    {
        return $this->interacted_at !== null;
    }

    public function isSent(): bool
    {
        return $this->sent_at !== null;
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isScheduled(): bool
    {
        return $this->scheduled_for !== null && $this->scheduled_for->isFuture();
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeScheduledForDelivery($query)
    {
        return $query->where('status', 'pending')
            ->whereNotNull('scheduled_for')
            ->where('scheduled_for', '<=', now());
    }

    public function getDataValue(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
}
