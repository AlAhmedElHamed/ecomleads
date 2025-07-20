<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamCalendarEvent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'user_id',
        'title',
        'description',
        'type',
        'start_date',
        'end_date',
        'location',
        'participants',
        'metadata',
        'status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'participants' => 'array',
        'metadata' => 'array'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isUpcoming(): bool
    {
        return $this->start_date->isFuture();
    }

    public function isOngoing(): bool
    {
        return now()->between($this->start_date, $this->end_date);
    }

    public function isPast(): bool
    {
        return $this->end_date->isPast();
    }

    public function getDurationInMinutes(): int
    {
        return $this->start_date->diffInMinutes($this->end_date);
    }

    public function getParticipantUsers()
    {
        return User::whereIn('id', $this->participants)->get();
    }

    public function canBeEditedBy(User $user): bool
    {
        return $user->id === $this->user_id || 
               $user->hasTeamRole($this->team, 'admin') ||
               $user->hasTeamPermission($this->team, 'manage_calendar');
    }

    public function getConferenceDetails(): ?array
    {
        if (!isset($this->metadata['conference_type'])) {
            return null;
        }

        return [
            'type' => $this->metadata['conference_type'],
            'link' => $this->metadata['conference_link'] ?? null,
            'id' => $this->metadata['conference_id'] ?? null,
            'password' => $this->metadata['conference_password'] ?? null
        ];
    }

    public function getReminders(): array
    {
        return $this->metadata['reminders'] ?? [];
    }

    public function getPriority(): string
    {
        return $this->metadata['priority'] ?? 'medium';
    }

    public function getColor(): string
    {
        return $this->metadata['color'] ?? '#4f46e5';
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id)
                    ->orWhereJsonContains('participants', $user->id);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate]);
    }
}
