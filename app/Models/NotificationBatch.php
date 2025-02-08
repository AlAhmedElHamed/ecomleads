<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'status',
        'total_count',
        'sent_count',
        'error_count',
        'metadata',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function deliveries()
    {
        return $this->hasMany(NotificationDelivery::class);
    }

    public function incrementSentCount()
    {
        $this->increment('sent_count');
        $this->checkIfComplete();
    }

    public function incrementErrorCount()
    {
        $this->increment('error_count');
        $this->checkIfComplete();
    }

    protected function checkIfComplete()
    {
        if ($this->sent_count + $this->error_count >= $this->total_count) {
            $this->status = 'completed';
            $this->completed_at = now();
            $this->save();
        }
    }

    public function start()
    {
        if (!$this->started_at) {
            $this->status = 'processing';
            $this->started_at = now();
            $this->save();
        }
    }

    public function cancel()
    {
        $this->status = 'cancelled';
        $this->completed_at = now();
        $this->save();

        // Cancel all pending deliveries
        $this->deliveries()
            ->where('status', 'pending')
            ->update(['status' => 'cancelled']);
    }

    public function isComplete(): bool
    {
        return $this->status === 'completed';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function getProgress(): float
    {
        if ($this->total_count === 0) {
            return 0;
        }
        return ($this->sent_count + $this->error_count) / $this->total_count * 100;
    }

    public function getSuccessRate(): float
    {
        if ($this->sent_count + $this->error_count === 0) {
            return 0;
        }
        return $this->sent_count / ($this->sent_count + $this->error_count) * 100;
    }

    public function scopeIncomplete($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getMetadataValue(string $key, $default = null)
    {
        return $this->metadata[$key] ?? $default;
    }
}
