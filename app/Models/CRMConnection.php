<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class CRMConnection extends Model
{
    protected $fillable = [
        'team_id',
        'provider',
        'name',
        'credentials',
        'field_mapping',
        'is_active',
        'last_sync_at',
        'metadata',
    ];

    protected $casts = [
        'credentials' => 'encrypted:array',
        'field_mapping' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
        'last_sync_at' => 'datetime',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function leadMappings(): HasMany
    {
        return $this->hasMany(CRMLeadMapping::class);
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(CRMSyncLog::class);
    }

    public function getCredentialsAttribute($value): array
    {
        return json_decode(Crypt::decryptString($value), true);
    }

    public function setCredentialsAttribute($value): void
    {
        $this->attributes['credentials'] = Crypt::encryptString(json_encode($value));
    }
}
