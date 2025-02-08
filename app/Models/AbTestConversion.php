<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbTestConversion extends Model
{
    protected $fillable = [
        'variant_id',
        'conversion_type',
        'value',
        'revenue',
        'metadata'
    ];

    protected $casts = [
        'value' => 'float',
        'revenue' => 'decimal:2',
        'metadata' => 'array'
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(AbTestVariant::class, 'variant_id');
    }
}
