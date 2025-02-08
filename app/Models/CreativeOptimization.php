<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeOptimization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'status',
        'optimization_type',
        'target_metrics',
        'rules',
        'schedule',
        'metadata',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'target_metrics' => 'array',
        'rules' => 'array',
        'schedule' => 'array',
        'metadata' => 'array',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(CreativeVariant::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(OptimizationResult::class);
    }
}
