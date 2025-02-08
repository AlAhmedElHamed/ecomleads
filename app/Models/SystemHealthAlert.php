<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemHealthAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'metric_type',
        'condition',
        'threshold',
        'notification_channels',
        'cooldown_minutes',
        'enabled',
        'last_triggered_at',
    ];

    protected $casts = [
        'notification_channels' => 'array',
        'enabled' => 'boolean',
        'last_triggered_at' => 'datetime',
    ];

    public function shouldTrigger($value)
    {
        if (!$this->enabled) {
            return false;
        }

        // Check cooldown period
        if ($this->last_triggered_at && now()->diffInMinutes($this->last_triggered_at) < $this->cooldown_minutes) {
            return false;
        }

        return match ($this->condition) {
            '>' => $value > $this->threshold,
            '<' => $value < $this->threshold,
            '>=' => $value >= $this->threshold,
            '<=' => $value <= $this->threshold,
            '=' => $value == $this->threshold,
            default => false,
        };
    }
}
