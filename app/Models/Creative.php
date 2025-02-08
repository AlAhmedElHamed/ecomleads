<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Creative extends Model
{
    protected $fillable = [
        'user_id',
        'ad_set_id',
        'platform_creative_id',
        'name',
        'type', // image, video, carousel
        'status',
        'headline',
        'description',
        'call_to_action',
        'media_url',
        'thumbnail_url',
        'destination_url',
        'tracking_url',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adSet(): BelongsTo
    {
        return $this->belongsTo(AdSet::class);
    }
}
