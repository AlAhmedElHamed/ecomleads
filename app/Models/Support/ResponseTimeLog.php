<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Ticket;

class ResponseTimeLog extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'first_response_at',
        'resolution_at',
        'total_response_time',
        'resolution_time',
    ];

    protected $casts = [
        'first_response_at' => 'datetime',
        'resolution_at' => 'datetime',
        'total_response_time' => 'integer',
        'resolution_time' => 'integer',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeForAgent($query, User $agent)
    {
        return $query->where('user_id', $agent->id);
    }

    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function getFirstResponseTimeFormatted(): string
    {
        if (!$this->first_response_at) {
            return 'N/A';
        }

        $seconds = $this->first_response_at->diffInSeconds($this->created_at);
        return gmdate('H:i:s', $seconds);
    }

    public function getResolutionTimeFormatted(): string
    {
        if (!$this->resolution_at) {
            return 'N/A';
        }

        return gmdate('H:i:s', $this->resolution_time);
    }

    public function getTotalResponseTimeFormatted(): string
    {
        if (!$this->total_response_time) {
            return 'N/A';
        }

        return gmdate('H:i:s', $this->total_response_time);
    }
}
