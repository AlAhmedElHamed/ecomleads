<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VariantMetric extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'creative_variant_id',
        'metric_type',
        'value',
        'start_date',
        'end_date',
        'source',
        'metadata',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'value' => 'float',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'metadata' => 'array',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(CreativeVariant::class, 'creative_variant_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
