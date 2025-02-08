<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdCreative extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'headline',
        'description',
        'call_to_action',
        'image_url',
        'is_base',
        'is_variant',
        'base_creative_id',
        'segment_data',
        'brand_guidelines',
        'platform_data',
        'performance_metrics',
    ];

    protected $casts = [
        'is_base' => 'boolean',
        'is_variant' => 'boolean',
        'segment_data' => 'array',
        'brand_guidelines' => 'array',
        'platform_data' => 'array',
        'performance_metrics' => 'array',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function baseCreative(): BelongsTo
    {
        return $this->belongsTo(AdCreative::class, 'base_creative_id');
    }

    public function getMetrics(): array
    {
        return $this->performance_metrics ?? [
            'impressions' => 0,
            'clicks' => 0,
            'conversions' => 0,
            'ctr' => 0,
            'conversion_rate' => 0,
            'engagement_rate' => 0,
        ];
    }

    public function updateMetrics(array $metrics): void
    {
        $currentMetrics = $this->getMetrics();
        $this->performance_metrics = array_merge($currentMetrics, $metrics);
        $this->save();
    }

    public function isOptimizedForPlatform(string $platform): bool
    {
        return isset($this->platform_data[$platform]);
    }

    public function getOptimizedVersion(string $platform): ?array
    {
        return $this->platform_data[$platform] ?? null;
    }

    public function setOptimizedVersion(string $platform, array $data): void
    {
        $platformData = $this->platform_data ?? [];
        $platformData[$platform] = $data;
        $this->platform_data = $platformData;
        $this->save();
    }
}
