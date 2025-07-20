<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Widget extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'type',
        'data_source',
        'refresh_interval',
        'size',
        'position',
        'settings',
        'cache',
        'last_refresh',
    ];

    protected $casts = [
        'settings' => 'array',
        'cache' => 'array',
        'last_refresh' => 'datetime',
        'position' => 'integer',
        'refresh_interval' => 'integer',
    ];

    /**
     * Get the team that owns the widget.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Check if the widget needs a refresh based on its interval.
     */
    public function needsRefresh(): bool
    {
        if (!$this->last_refresh) {
            return true;
        }

        return $this->last_refresh->addSeconds($this->refresh_interval)->isPast();
    }

    /**
     * Get the widget's data, either from cache or by refreshing.
     */
    public function getData(): array
    {
        return $this->cache ?? [];
    }

    /**
     * Update the widget's cached data.
     */
    public function updateCache(array $data): void
    {
        $this->update([
            'cache' => $data,
            'last_refresh' => now(),
        ]);
    }

    /**
     * Get the widget's size class for the grid system.
     */
    protected function sizeClass(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match($this->size) {
                    'small' => 'col-span-1',
                    'medium' => 'col-span-2',
                    'large' => 'col-span-2 row-span-2',
                    default => 'col-span-1',
                };
            }
        );
    }

    /**
     * Scope a query to order widgets by position.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    /**
     * Get the validation rules for widget settings based on type.
     */
    public static function getSettingsRules(string $type): array
    {
        return match($type) {
            'chart' => [
                'settings.chart_type' => 'required|string|in:line,bar,pie,doughnut',
                'settings.time_range' => 'required|string|in:today,this_week,this_month,this_year',
            ],
            'metric' => [
                'settings.show_trend' => 'boolean',
                'settings.format' => 'required|string|in:number,currency,percentage',
            ],
            'list' => [
                'settings.limit' => 'required|integer|min:1|max:10',
                'settings.order_by' => 'required|string|in:created_at,updated_at,name',
            ],
            'table' => [
                'settings.per_page' => 'required|integer|min:5|max:20',
                'settings.order_by' => 'required|string|in:created_at,updated_at,name',
            ],
            'status' => [
                'settings.status_field' => 'required|string',
            ],
            default => [],
        };
    }
}
