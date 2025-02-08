<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BrandGuideline extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'colors',
        'typography',
        'logo_usage',
        'voice_tone',
        'imagery_style',
        'spacing_rules',
        'team_id',
        'created_by',
        'is_default',
    ];

    protected $casts = [
        'colors' => 'array',
        'typography' => 'array',
        'logo_usage' => 'array',
        'voice_tone' => 'array',
        'imagery_style' => 'array',
        'spacing_rules' => 'array',
        'is_default' => 'boolean',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(BrandAsset::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(CreativeTemplate::class);
    }
}
