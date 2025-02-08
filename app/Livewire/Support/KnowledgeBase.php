<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\Article;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KnowledgeBase extends Component
{
    use WithPagination, WithFileUploads;

    public Team $team;
    public ?Article $editingArticle = null;
    public ?Category $editingCategory = null;
    public $attachments = [];
    public array $filters = [
        'category_id' => '',
        'status' => '',
        'search' => '',
    ];

    protected $rules = [
        'editingArticle.title' => 'required|string|max:255',
        'editingArticle.slug' => 'nullable|string|max:255',
        'editingArticle.content' => 'required|string',
        'editingArticle.category_id' => 'required|exists:categories,id',
        'editingArticle.status' => 'required|in:draft,published,archived',
        'editingArticle.is_featured' => 'boolean',
        'editingArticle.metadata' => 'nullable|array',
        'editingCategory.name' => 'required|string|max:255',
        'editingCategory.description' => 'nullable|string',
        'editingCategory.parent_id' => 'nullable|exists:categories,id',
        'attachments.*' => 'nullable|file|max:10240',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function createArticle()
    {
        $this->editingArticle = new Article();
        $this->editingArticle->team_id = $this->team->id;
        $this->editingArticle->status = 'draft';
        $this->editingArticle->is_featured = false;
        $this->editingArticle->metadata = [];
        $this->attachments = [];
        $this->dispatch('open-modal', 'article-form');
    }

    public function editArticle(Article $article)
    {
        $this->editingArticle = $article;
        $this->attachments = [];
        $this->dispatch('open-modal', 'article-form');
    }

    public function saveArticle()
    {
        $this->validate();

        if (!$this->editingArticle->exists) {
            $this->editingArticle->created_by = auth()->id();
        }

        if (empty($this->editingArticle->slug)) {
            $this->editingArticle->slug = Str::slug($this->editingArticle->title);
        }

        $this->editingArticle->team_id = $this->team->id;
        $this->editingArticle->save();

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('article-attachments', 'public');
            $this->editingArticle->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'mime_type' => $attachment->getMimeType(),
                'size' => $attachment->getSize(),
            ]);
        }

        $this->dispatch('close-modal', 'article-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Article saved successfully'),
        ]);
    }

    public function createCategory()
    {
        $this->editingCategory = new Category();
        $this->editingCategory->team_id = $this->team->id;
        $this->dispatch('open-modal', 'category-form');
    }

    public function editCategory(Category $category)
    {
        $this->editingCategory = $category;
        $this->dispatch('open-modal', 'category-form');
    }

    public function saveCategory()
    {
        $this->validate([
            'editingCategory.name' => 'required|string|max:255',
            'editingCategory.description' => 'nullable|string',
            'editingCategory.parent_id' => 'nullable|exists:categories,id',
        ]);

        if (!$this->editingCategory->exists) {
            $this->editingCategory->created_by = auth()->id();
        }

        $this->editingCategory->team_id = $this->team->id;
        $this->editingCategory->save();

        $this->dispatch('close-modal', 'category-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Category saved successfully'),
        ]);
    }

    public function toggleArticleStatus(Article $article)
    {
        $article->status = $article->status === 'published' ? 'draft' : 'published';
        $article->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Article status updated successfully'),
        ]);
    }

    public function toggleFeatured(Article $article)
    {
        $article->is_featured = !$article->is_featured;
        $article->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Article featured status updated successfully'),
        ]);
    }

    public function deleteArticle(Article $article)
    {
        $article->status = 'archived';
        $article->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Article archived successfully'),
        ]);
    }

    public function deleteCategory(Category $category)
    {
        // Move articles to uncategorized if exists
        $uncategorized = Category::firstOrCreate(
            ['team_id' => $this->team->id, 'name' => 'Uncategorized'],
            ['description' => 'Default category for uncategorized articles']
        );

        Article::where('category_id', $category->id)
            ->update(['category_id' => $uncategorized->id]);

        $category->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Category deleted successfully'),
        ]);
    }

    public function render()
    {
        $articles = Article::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['category_id'], fn($query, $categoryId) => 
                $query->where('category_id', $categoryId)
            )
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['search'], fn($query, $search) => 
                $query->where(fn($query) =>
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                )
            )
            ->with(['category', 'creator', 'attachments'])
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $categories = Category::where('team_id', $this->team->id)
            ->withCount('articles')
            ->orderBy('name')
            ->get();

        $metrics = [
            'total_articles' => Article::where('team_id', $this->team->id)->count(),
            'published_articles' => Article::where('team_id', $this->team->id)
                ->where('status', 'published')
                ->count(),
            'featured_articles' => Article::where('team_id', $this->team->id)
                ->where('is_featured', true)
                ->count(),
            'total_categories' => Category::where('team_id', $this->team->id)->count(),
        ];

        return view('livewire.support.knowledge-base', [
            'articles' => $articles,
            'categories' => $categories,
            'metrics' => $metrics,
        ]);
    }
}
