<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CRMLeadMapping extends Model
{
    protected $fillable = [
        'lead_id',
        'crm_connection_id',
        'crm_lead_id',
        'status',
        'last_synced_at',
        'sync_history',
        'metadata',
    ];

    protected $casts = [
        'sync_history' => 'array',
        'metadata' => 'array',
        'last_synced_at' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function crmConnection(): BelongsTo
    {
        return $this->belongsTo(CRMConnection::class);
    }

    public function addToSyncHistory(string $action, string $status, ?string $message = null): void
    {
        $history = $this->sync_history ?? [];
        $history[] = [
            'action' => $action,
            'status' => $status,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ];
        
        $this->update([
            'sync_history' => array_slice($history, -50), // Keep last 50 entries
            'last_synced_at' => now(),
        ]);
    }
}
