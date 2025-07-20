<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SocialAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'platform',
        'platform_id',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'name',
        'email',
        'avatar',
        'status',
        'metadata'
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'metadata' => 'array',
        'status' => 'string'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    protected $hidden = [
        'access_token',
        'refresh_token'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adAccounts(): HasMany
    {
        return $this->hasMany(AdAccount::class);
    }

    public function isTokenExpired(): bool
    {
        return $this->token_expires_at->isPast();
    }

    public function needsTokenRefresh(): bool
    {
        return $this->token_expires_at->subDays(1)->isPast();
    }
}
