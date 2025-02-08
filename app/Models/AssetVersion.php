<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetVersion extends Model
{
    protected $fillable = [
        'asset_id',
        'localization_id',
        'version_number',
        'file_path',
        'metadata',
        'created_by',
        'status',
        'changes',
    ];

    protected $casts = [
        'metadata' => 'array',
        'changes' => 'array',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function localization(): BelongsTo
    {
        return $this->belongsTo(AssetLocalization::class, 'localization_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getUrlAttribute(): string
    {
        return \Storage::url($this->file_path);
    }
}
