<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BrandAssetVersion extends Model
{
    protected $fillable = [
        'asset_id',
        'version',
        'path',
        'thumbnails',
        'metadata',
        'notes'
    ];

    protected $casts = [
        'thumbnails' => 'array',
        'metadata' => 'array',
        'version' => 'integer'
    ];

    protected $attributes = [
        'metadata' => '{}',
        'notes' => null
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(BrandAsset::class, 'asset_id');
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('assets')->url($this->path);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return isset($this->thumbnails['medium'])
            ? Storage::disk('assets')->url($this->thumbnails['medium'])
            : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($version) {
            // Clean up files when deleting version
            Storage::disk('assets')->delete($version->path);
            foreach ($version->thumbnails as $thumbnail) {
                Storage::disk('assets')->delete($thumbnail);
            }
        });
    }
}
