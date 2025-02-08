<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KnowledgeBase extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'title',
        'slug',
        'content',
        'category',
        'status',
        'metadata',
        'views_count',
        'helpful_count',
        'not_helpful_count',
        'last_updated_by',
    ];

    protected $casts = [
        'metadata' => 'array',
        'views_count' => 'integer',
        'helpful_count' => 'integer',
        'not_helpful_count' => 'integer',
    ];

    const STATUS_DRAFT = 'draft';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function lastUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(KnowledgeBaseAttachment::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(KnowledgeBaseRevision::class);
    }

    public function relatedArticles(): HasMany
    {
        return $this->hasMany(KnowledgeBaseRelation::class, 'article_id');
    }

    public function tags(): HasMany
    {
        return $this->hasMany(KnowledgeBaseTag::class);
    }

    public function incrementViewCount(): void
    {
        $this->increment('views_count');
    }

    public function markHelpful(): void
    {
        $this->increment('helpful_count');
    }

    public function markNotHelpful(): void
    {
        $this->increment('not_helpful_count');
    }

    public function getHelpfulPercentage(): float
    {
        $total = $this->helpful_count + $this->not_helpful_count;
        return $total > 0 ? ($this->helpful_count / $total) * 100 : 0;
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeArchived($query)
    {
        return $query->where('status', self::STATUS_ARCHIVED);
    }

    public function scopeByTeam($query, int $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopePopular($query)
    {
        return $query->orderByDesc('views_count');
    }

    public function scopeHelpful($query)
    {
        return $query->orderByRaw('(helpful_count / (helpful_count + not_helpful_count)) DESC')
            ->having('helpful_count', '>', 0);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        });
    }
}
