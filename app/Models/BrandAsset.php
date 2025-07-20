<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BrandAsset extends Model
{
    protected $fillable = [
        'team_id',
        'brand_guideline_id',
        'title',
        'description',
        'type',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function guideline(): BelongsTo
    {
        return $this->belongsTo(BrandGuideline::class, 'brand_guideline_id');
    }



    public function getHumanFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($asset) {
            if ($asset->isForceDeleting()) {
                // Clean up files when force deleting
                Storage::disk('assets')->delete($asset->path);
                foreach ($asset->thumbnails as $thumbnail) {
                    Storage::disk('assets')->delete($thumbnail);
                }
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(BrandAssetVersion::class, 'asset_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'brand_asset_tags')
            ->withTimestamps();
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class, 'campaign_assets')
            ->withTimestamps();
    }

    public function socialPosts(): BelongsToMany
    {
        return $this->belongsToMany(SocialPost::class, 'social_post_assets')
            ->withTimestamps();
    }

    public function emailTemplates(): BelongsToMany
    {
        return $this->belongsToMany(EmailTemplate::class, 'email_template_assets')
            ->withTimestamps();
    }

    public function brandGuideline(): BelongsTo
    {
        return $this->belongsTo(BrandGuideline::class);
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

    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->type, 'image/');
    }

    public function getFormattedSizeAttribute(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }
}
