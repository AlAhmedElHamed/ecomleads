<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeInstance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'template_id',
        'name',
        'description',
        'variables',
        'output',
        'created_by',
        'team_id',
    ];

    protected $casts = [
        'variables' => 'array',
        'output' => 'array',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(CreativeTemplate::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
