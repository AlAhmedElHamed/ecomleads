<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetLocalization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_id',
        'localized_asset_id',
        'language',
        'locale',
        'status',
        'metadata',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function localizedAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'localized_asset_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(AssetVersion::class, 'localization_id');
    }

    public function latestVersion(): HasOne
    {
        return $this->hasOne(AssetVersion::class, 'localization_id')
            ->orderByDesc('version_number')
            ->where('status', 'active');
    }
}
