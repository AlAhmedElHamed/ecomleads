<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadForm extends Model
{
    protected $fillable = [
        'campaign_id',
        'user_id',
        'team_id',
        'name',
        'type',
        'status',
        'fields',
        'settings'
    ];

    protected $casts = [
        'fields' => 'array',
        'settings' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function creatives(): HasMany
    {
        return $this->hasMany(Creative::class);
    }
}
