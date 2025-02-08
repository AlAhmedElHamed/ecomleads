<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KnowledgeBaseRevision extends Model
{
    protected $fillable = [
        'knowledge_base_id',
        'user_id',
        'title',
        'content',
        'metadata',
        'revision_number',
        'change_summary',
    ];

    protected $casts = [
        'metadata' => 'array',
        'revision_number' => 'integer',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBase::class, 'knowledge_base_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByArticle($query, int $articleId)
    {
        return $query->where('knowledge_base_id', $articleId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('revision_number');
    }
}
