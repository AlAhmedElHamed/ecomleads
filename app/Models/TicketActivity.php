<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketActivity extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'activity_type',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    const TYPE_CREATED = 'created';
    const TYPE_UPDATED = 'updated';
    const TYPE_STATUS_CHANGED = 'status_changed';
    const TYPE_PRIORITY_CHANGED = 'priority_changed';
    const TYPE_ASSIGNED = 'assigned';
    const TYPE_UNASSIGNED = 'unassigned';
    const TYPE_REPLIED = 'replied';
    const TYPE_INTERNAL_NOTE = 'internal_note';
    const TYPE_ATTACHMENT_ADDED = 'attachment_added';
    const TYPE_ESCALATED = 'escalated';
    const TYPE_DEESCALATED = 'deescalated';
    const TYPE_REOPENED = 'reopened';
    const TYPE_CLOSED = 'closed';
    const TYPE_MERGED = 'merged';
    const TYPE_SPLIT = 'split';
    const TYPE_LINKED = 'linked';
    const TYPE_UNLINKED = 'unlinked';

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActivityIcon(): string
    {
        return match($this->activity_type) {
            self::TYPE_CREATED => '📝',
            self::TYPE_UPDATED => '✏️',
            self::TYPE_STATUS_CHANGED => '🔄',
            self::TYPE_PRIORITY_CHANGED => '⚡',
            self::TYPE_ASSIGNED => '👤',
            self::TYPE_UNASSIGNED => '🚫',
            self::TYPE_REPLIED => '💬',
            self::TYPE_INTERNAL_NOTE => '📌',
            self::TYPE_ATTACHMENT_ADDED => '📎',
            self::TYPE_ESCALATED => '⚠️',
            self::TYPE_DEESCALATED => '✅',
            self::TYPE_REOPENED => '🔓',
            self::TYPE_CLOSED => '🔒',
            self::TYPE_MERGED => '🔗',
            self::TYPE_SPLIT => '✂️',
            self::TYPE_LINKED => '🔗',
            self::TYPE_UNLINKED => '❌',
            default => '📋',
        };
    }

    public function scopeByTicket($query, int $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('activity_type', $type);
    }

    public function scopeByTypes($query, array $types)
    {
        return $query->whereIn('activity_type', $types);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }
}
