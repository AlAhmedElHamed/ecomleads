<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeTemplateVersion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'template_id',
        'version',
        'content',
        'changes',
        'created_by',
    ];

    protected $casts = [
        'content' => 'array',
        'changes' => 'array',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(CreativeTemplate::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
