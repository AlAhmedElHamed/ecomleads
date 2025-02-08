<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbTestVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'ab_test_id',
        'name',
        'content',
        'is_control',
        'visitors',
        'conversions',
        'conversion_rate'
    ];

    protected $casts = [
        'is_control' => 'boolean',
        'visitors' => 'integer',
        'conversions' => 'integer',
        'conversion_rate' => 'decimal:2'
    ];

    public function abTest(): BelongsTo
    {
        return $this->belongsTo(ABTest::class);
    }

    public function recordVisit()
    {
        $this->increment('visitors');
        $this->updateConversionRate();
    }

    public function recordConversion()
    {
        $this->increment('conversions');
        $this->updateConversionRate();
    }

    protected function updateConversionRate()
    {
        if ($this->visitors > 0) {
            $this->conversion_rate = ($this->conversions / $this->visitors) * 100;
            $this->save();
        }
    }

    public function isWinningVariant(): bool
    {
        return $this->abTest->winning_variant_id === $this->id;
    }
}
