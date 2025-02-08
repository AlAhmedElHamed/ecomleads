<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbTestEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ab_test_id',
        'variant_id',
        'event_type',
        'metadata',
        'value',
        'created_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'value' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    public function abTest(): BelongsTo
    {
        return $this->belongsTo(AbTest::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(AbTestVariant::class);
    }
}
