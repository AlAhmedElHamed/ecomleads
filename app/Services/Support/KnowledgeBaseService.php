<?php

namespace App\Services\Support;

use App\Models\KnowledgeBase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KnowledgeBaseService
{
    public function createArticle(array $data, User $user): KnowledgeBase
    {
        return DB::transaction(function () use ($data, $user) {
            $article = KnowledgeBase::create([
                'team_id' => $user->currentTeam->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'content' => $data['content'],
                'category' => $data['category'],
                'status' => $data['status'] ?? KnowledgeBase::STATUS_DRAFT,
                'metadata' => $data['metadata'] ?? null,
                'last_updated_by' => $user->id,
            ]);

            // Create initial revision
            $article->revisions()->create([
                'user_id' => $user->id,
                'title' => $article->title,
                'content' => $article->content,
                'metadata' => $article->metadata,
                'revision_number' => 1,
                'change_summary' => 'Initial version',
            ]);

            // Handle attachments
            if (isset($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    $this->addAttachment($article, $attachment);
                }
            }

            // Handle tags
            if (isset($data['tags'])) {
                foreach ($data['tags'] as $tag) {
                    $article->tags()->create(['name' => $tag]);
                }
            }

            // Handle related articles
            if (isset($data['related_articles'])) {
                foreach ($data['related_articles'] as $relatedArticle) {
                    $article->relatedArticles()->create([
                        'related_article_id' => $relatedArticle['id'],
                        'relation_type' => $relatedArticle['type'],
                    ]);
                }
            }

            return $article->fresh(['tags', 'attachments', 'relatedArticles']);
        });
    }

    public function updateArticle(KnowledgeBase $article, array $data, User $user): KnowledgeBase
    {
        return DB::transaction(function () use ($article, $data, $user) {
            $oldTitle = $article->title;
            $oldContent = $article->content;
            $oldMetadata = $article->metadata;

            $article->update([
                'title' => $data['title'] ?? $article->title,
                'content' => $data['content'] ?? $article->content,
                'category' => $data['category'] ?? $article->category,
                'status' => $data['status'] ?? $article->status,
                'metadata' => $data['metadata'] ?? $article->metadata,
                'last_updated_by' => $user->id,
            ]);

            // Create revision if content changed
            if ($oldTitle !== $article->title || $oldContent !== $article->content || $oldMetadata !== $article->metadata) {
                $article->revisions()->create([
                    'user_id' => $user->id,
                    'title' => $article->title,
                    'content' => $article->content,
                    'metadata' => $article->metadata,
                    'revision_number' => $article->revisions()->count() + 1,
                    'change_summary' => $data['change_summary'] ?? 'Updated article',
                ]);
            }

            // Handle attachments
            if (isset($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    $this->addAttachment($article, $attachment);
                }
            }

            // Update tags
            if (isset($data['tags'])) {
                $article->tags()->delete();
                foreach ($data['tags'] as $tag) {
                    $article->tags()->create(['name' => $tag]);
                }
            }

            // Update related articles
            if (isset($data['related_articles'])) {
                $article->relatedArticles()->delete();
                foreach ($data['related_articles'] as $relatedArticle) {
                    $article->relatedArticles()->create([
                        'related_article_id' => $relatedArticle['id'],
                        'relation_type' => $relatedArticle['type'],
                    ]);
                }
            }

            return $article->fresh(['tags', 'attachments', 'relatedArticles']);
        });
    }

    public function publishArticle(KnowledgeBase $article, User $user): void
    {
        DB::transaction(function () use ($article, $user) {
            $article->update([
                'status' => KnowledgeBase::STATUS_PUBLISHED,
                'last_updated_by' => $user->id,
            ]);

            $article->revisions()->create([
                'user_id' => $user->id,
                'title' => $article->title,
                'content' => $article->content,
                'metadata' => $article->metadata,
                'revision_number' => $article->revisions()->count() + 1,
                'change_summary' => 'Published article',
            ]);
        });
    }

    public function archiveArticle(KnowledgeBase $article, User $user): void
    {
        DB::transaction(function () use ($article, $user) {
            $article->update([
                'status' => KnowledgeBase::STATUS_ARCHIVED,
                'last_updated_by' => $user->id,
            ]);

            $article->revisions()->create([
                'user_id' => $user->id,
                'title' => $article->title,
                'content' => $article->content,
                'metadata' => $article->metadata,
                'revision_number' => $article->revisions()->count() + 1,
                'change_summary' => 'Archived article',
            ]);
        });
    }

    public function restoreRevision(KnowledgeBase $article, int $revisionId, User $user): void
    {
        DB::transaction(function () use ($article, $revisionId, $user) {
            $revision = $article->revisions()->findOrFail($revisionId);

            $article->update([
                'title' => $revision->title,
                'content' => $revision->content,
                'metadata' => $revision->metadata,
                'last_updated_by' => $user->id,
            ]);

            $article->revisions()->create([
                'user_id' => $user->id,
                'title' => $revision->title,
                'content' => $revision->content,
                'metadata' => $revision->metadata,
                'revision_number' => $article->revisions()->count() + 1,
                'change_summary' => "Restored from revision #{$revision->revision_number}",
            ]);
        });
    }

    protected function addAttachment(KnowledgeBase $article, UploadedFile $file): void
    {
        $path = $file->store("teams/{$article->team_id}/knowledge-base/{$article->id}/attachments");

        $article->attachments()->create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);
    }
}
