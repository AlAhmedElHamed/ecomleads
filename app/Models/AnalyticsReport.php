<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AnalyticsReport extends Model
{
    protected $fillable = [
        'type',
        'subject_type',
        'subject_id',
        'date',
        'metrics',
        'dimensions',
        'team_id',
    ];

    protected $casts = [
        'date' => 'datetime',
        'metrics' => 'array',
        'dimensions' => 'array',
    ];

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
