<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BrandAsset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'type',
        'category',
        'usage_guidelines',
        'asset_id',
        'brand_guideline_id',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'usage_guidelines' => 'array',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function brandGuideline(): BelongsTo
    {
        return $this->belongsTo(BrandGuideline::class);
    }
}
