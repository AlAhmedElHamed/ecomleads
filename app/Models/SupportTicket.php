<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'user_id',
        'assigned_to',
        'title',
        'description',
        'status',
        'priority',
        'category',
        'due_date',
        'resolution',
        'resolution_time',
        'metadata',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'resolution_time' => 'datetime',
        'metadata' => 'array',
    ];

    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_PENDING = 'pending';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !in_array($this->status, [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }

    public function isEscalated(): bool
    {
        return isset($this->metadata['escalated']) && $this->metadata['escalated'] === true;
    }

    public function escalate(): void
    {
        $this->update([
            'priority' => self::PRIORITY_URGENT,
            'metadata' => array_merge($this->metadata ?? [], [
                'escalated' => true,
                'escalated_at' => now(),
                'previous_priority' => $this->priority,
            ]),
        ]);
    }

    public function deescalate(): void
    {
        $previousPriority = $this->metadata['previous_priority'] ?? self::PRIORITY_MEDIUM;
        
        $this->update([
            'priority' => $previousPriority,
            'metadata' => array_merge($this->metadata ?? [], [
                'escalated' => false,
                'deescalated_at' => now(),
            ]),
        ]);
    }

    public function getResolutionTime(): ?int
    {
        if (!$this->resolution_time) {
            return null;
        }

        return $this->created_at->diffInMinutes($this->resolution_time);
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('status', [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->whereNotIn('status', [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }

    public function scopeUnassigned($query)
    {
        return $query->whereNull('assigned_to');
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByTeam($query, int $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeByAssignee($query, int $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
