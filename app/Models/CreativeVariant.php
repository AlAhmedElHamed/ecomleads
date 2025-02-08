<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'status',
        'variant_type',
        'content',
        'variables',
        'conditions',
        'metadata',
        'creative_optimization_id',
        'asset_id',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'content' => 'array',
        'variables' => 'array',
        'conditions' => 'array',
        'metadata' => 'array',
    ];

    public function optimization(): BelongsTo
    {
        return $this->belongsTo(CreativeOptimization::class, 'creative_optimization_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(VariantMetric::class);
    }
}
