<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbTestResult extends Model
{
    protected $fillable = [
        'ab_test_id',
        'variant_id',
        'metric',
        'value',
        'improvement',
        'confidence',
        'is_winner',
        'metadata'
    ];

    protected $casts = [
        'value' => 'float',
        'improvement' => 'float',
        'confidence' => 'float',
        'is_winner' => 'boolean',
        'metadata' => 'array'
    ];

    public function abTest(): BelongsTo
    {
        return $this->belongsTo(AbTest::class, 'ab_test_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(AbTestVariant::class, 'variant_id');
    }

    public function getImprovementPercentage(): float
    {
        return $this->improvement * 100;
    }

    public function getConfidencePercentage(): float
    {
        return $this->confidence * 100;
    }
}
