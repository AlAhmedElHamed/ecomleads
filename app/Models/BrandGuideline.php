<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrandGuideline extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'title',
        'description',
        'primary_color',
        'secondary_color',
        'accent_color',
        'font_primary',
        'font_secondary',
    ];

    protected $casts = [];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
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
