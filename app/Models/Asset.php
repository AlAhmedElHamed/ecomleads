<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'mime_type',
        'size',
        'path',
        'disk',
        'metadata',
        'assetable_type',
        'assetable_id',
        'team_id',
        'created_by',
        'folder_id',
        'default_language',
        'category',
        'tags',
        'status',
    ];

    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
        'tags' => 'array',
    ];

    public function assetable(): MorphTo
    {
        return $this->morphTo();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(AssetFolder::class, 'folder_id');
    }

    public function brandAssets(): HasMany
    {
        return $this->hasMany(BrandAsset::class);
    }

    public function localizations(): HasMany
    {
        return $this->hasMany(AssetLocalization::class);
    }

    public function localizedVersions(): HasMany
    {
        return $this->hasMany(AssetLocalization::class, 'localized_asset_id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(AssetTranslation::class);
    }

    public function getTranslation(string $language)
    {
        return $this->translations()->where('language', $language)->first()
            ?? $this->translations()->where('language', $this->default_language)->first();
    }

    public function hasTranslation(string $language): bool
    {
        return $this->translations()->where('language', $language)->exists();
    }

    public function getAvailableLanguages(): array
    {
        return $this->translations()->pluck('language')->toArray();
    }

    public function getUrlAttribute(): string
    {
        return \Storage::disk($this->disk)->url($this->path);
    }

    public function getFullPathAttribute(): string
    {
        return \Storage::disk($this->disk)->path($this->path);
    }
}
