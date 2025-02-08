<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'type',
        'platform',
        'ad_format',
        'thumbnail',
        'settings',
        'variables',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'settings' => 'array',
        'variables' => 'array',
    ];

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
        return $this->hasMany(CreativeTemplateVersion::class);
    }

    public function instances(): HasMany
    {
        return $this->hasMany(CreativeInstance::class);
    }
}
