<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany as HasManyRelation;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AbTest extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'team_id',
        'campaign_id',
        'name',
        'description',
        'status',
        'start_date',
        'end_date',
        'confidence_level',
        'minimum_sample_size',
        'winning_variant_id',
        'improvement_percentage',
        'user_id',
        'type',
        'config',
        'metrics',
        'winner',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'confidence_level' => 'integer',
        'minimum_sample_size' => 'integer',
        'improvement_percentage' => 'decimal:2',
        'config' => 'array',
        'metrics' => 'array',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_RUNNING = 'running';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_COMPLETED = 'completed';

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function variants(): HasManyRelation
    {
        return $this->hasMany(AbTestVariant::class);
    }

    public function winningVariant(): BelongsTo
    {
        return $this->belongsTo(AbTestVariant::class, 'winning_variant_id');
    }

    public function getControlVariant()
    {
        return $this->variants()->where('is_control', true)->first();
    }

    public function getBestVariant()
    {
        return $this->variants()->orderByDesc('conversion_rate')->first();
    }

    public function isComplete(): bool
    {
        return $this->status === 'completed';
    }

    public function hasSignificantResult(): bool
    {
        return $this->winning_variant_id !== null;
    }

    public function getDaysRemaining(): int
    {
        return now()->diffInDays($this->end_date, false);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function segments(): HasMany
    {
        return $this->hasMany(AbTestSegment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(AbTestEvent::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'status', 'start_date', 'end_date'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function calculateResults(): void
    {
        $variantA = $this->variants()->where('name', $this->control_variant)->first();
        $variantB = $this->variants()->where('name', $this->test_variant)->first();

        if (!$variantA || !$variantB) {
            return;
        }

        $variantA->calculateMetrics();
        $variantB->calculateMetrics();

        // Calculate confidence level
        $confidence = $this->calculateConfidence(
            $variantA->impressions,
            $variantB->impressions,
            $variantA->conversions,
            $variantB->conversions
        );

        $this->confidence_level = $confidence;

        // Determine winner only if confidence level is high enough
        if ($confidence > 0.95) {
            $this->winner = $variantB->conversion_rate > $variantA->conversion_rate ? 'B' : 'A';
        } else {
            $this->winner = null;
        }

        $this->save();
    }

    public function calculateConfidence(int $controlImpressions, int $testImpressions, int $controlConversions, int $testConversions): float
    {
        if ($controlImpressions < 100 || $testImpressions < 100) {
            return 0;
        }

        $controlRate = $controlConversions / $controlImpressions;
        $testRate = $testConversions / $testImpressions;
        
        $standardError = sqrt(
            ($controlRate * (1 - $controlRate) / $controlImpressions) +
            ($testRate * (1 - $testRate) / $testImpressions)
        );
        
        if ($standardError === 0) {
            return 0;
        }

        $zScore = ($testRate - $controlRate) / $standardError;
        
        return 1 - (2 * $this->normalCDF(-abs($zScore)));
    }

    private function normalCDF($x): float
    {
        $b1 =  0.31938153;
        $b2 = -0.356563782;
        $b3 =  1.781477937;
        $b4 = -1.821255978;
        $b5 =  1.330274429;
        $p  =  0.2316419;
        $c  =  0.39894228;

        if($x >= 0.0) {
            $t = 1.0 / ( 1.0 + $p * $x );
            return (1.0 - $c * exp(-$x * $x / 2.0) * $t *
                ( $t *( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
        }
        
        $t = 1.0 / ( 1.0 - $p * $x );
        return ( $c * exp(-$x * $x / 2.0) * $t *
            ( $t *( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
    }

    public function start(): bool
    {
        if ($this->status !== self::STATUS_DRAFT && $this->status !== self::STATUS_PAUSED) {
            throw new \InvalidArgumentException('Test can only be started from draft or paused state');
        }
        
        $this->status = self::STATUS_RUNNING;
        $this->started_at = now();
        return $this->save();
    }

    public function pause(): bool
    {
        if ($this->status !== self::STATUS_RUNNING) {
            throw new \InvalidArgumentException('Only running tests can be paused');
        }
        
        $this->status = self::STATUS_PAUSED;
        return $this->save();
    }

    public function resume(): bool
    {
        if ($this->status !== self::STATUS_PAUSED) {
            throw new \InvalidArgumentException('Only paused tests can be resumed');
        }
        
        $this->status = self::STATUS_RUNNING;
        return $this->save();
    }

    public function stop(): bool
    {
        if ($this->status !== self::STATUS_RUNNING && $this->status !== self::STATUS_PAUSED) {
            throw new \InvalidArgumentException('Only running or paused tests can be stopped');
        }
        
        $this->status = self::STATUS_COMPLETED;
        $this->ended_at = now();
        return $this->save();
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_RUNNING;
    }

    public function isPaused(): bool
    {
        return $this->status === self::STATUS_PAUSED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }
}
