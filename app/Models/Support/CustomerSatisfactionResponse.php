<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Ticket;

class CustomerSatisfactionResponse extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'customer_id',
        'rating',
        'feedback',
        'survey_responses',
    ];

    protected $casts = [
        'rating' => 'integer',
        'survey_responses' => 'array',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function scopeForAgent($query, User $agent)
    {
        return $query->where('user_id', $agent->id);
    }

    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function getRatingText(): string
    {
        return match($this->rating) {
            1 => 'Very Dissatisfied',
            2 => 'Dissatisfied',
            3 => 'Neutral',
            4 => 'Satisfied',
            5 => 'Very Satisfied',
            default => 'Not Rated',
        };
    }
}
