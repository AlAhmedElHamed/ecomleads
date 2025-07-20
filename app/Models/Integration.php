<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Integration extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'name',
        'provider',
        'status',
        'credentials',
        'settings',
        'metadata'
    ];

    protected $casts = [
        'settings' => 'array',
        'metadata' => 'array'
    ];

    protected $hidden = [
        'credentials'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(IntegrationRequest::class);
    }

    public function lastSync(): HasOne
    {
        return $this->hasOne(IntegrationSync::class)->latestOfMany();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasError(): bool
    {
        return $this->status === 'error';
    }

    public function getErrorCount(): int
    {
        return $this->metadata['error_count'] ?? 0;
    }

    public function getLastError(): ?string
    {
        return $this->metadata['last_error'] ?? null;
    }

    public function getLastValidatedAt(): ?string
    {
        return $this->metadata['last_validated_at'] ?? null;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByProvider($query, string $provider)
    {
        return $query->where('provider', $provider);
    }

    public function scopeWithErrors($query)
    {
        return $query->where('status', 'error');
    }
}
