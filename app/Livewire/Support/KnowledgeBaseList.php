<?php

namespace App\Livewire\Support;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Auth;

class KnowledgeBaseList extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $sortField = 'title';
    public $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'sortField' => ['except' => 'title'],
        'sortDirection' => ['except' => 'asc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $articles = KnowledgeBase::query()
            ->where('team_id', Auth::user()->currentTeam->id)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('content', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->category, fn ($query) => $query->where('category', $this->category))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.support.knowledge-base-list', [
            'articles' => $articles,
            'categories' => [
                'general' => 'General',
                'getting-started' => 'Getting Started',
                'troubleshooting' => 'Troubleshooting',
                'features' => 'Features',
                'integrations' => 'Integrations',
                'faq' => 'FAQ',
            ],
        ]);
    }
}
