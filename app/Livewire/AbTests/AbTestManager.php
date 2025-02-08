<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use App\Services\AbTestingService;
use Livewire\Component;
use Livewire\WithPagination;

class AbTestManager extends Component
{
    use WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $selectedTest = null;
    
    public $filters = [
        'status' => '',
        'type' => '',
        'search' => '',
    ];

    // Form data
    public $form = [
        'name' => '',
        'type' => '',
        'config' => [],
        'metrics' => [],
        'control_content' => [],
        'variant_content' => [],
        'segments' => [],
    ];

    protected $rules = [
        'form.name' => 'required|string|max:255',
        'form.type' => 'required|string|in:campaign,landing_page,ad_creative',
        'form.config' => 'array',
        'form.metrics' => 'array',
        'form.control_content' => 'required|array',
        'form.variant_content' => 'required|array',
        'form.segments' => 'array',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function render()
    {
        $tests = AbTest::query()
            ->when($this->filters['status'], fn($q) => $q->where('status', $this->filters['status']))
            ->when($this->filters['type'], fn($q) => $q->where('type', $this->filters['type']))
            ->when($this->filters['search'], fn($q) => $q->where('name', 'like', '%' . $this->filters['search'] . '%'))
            ->with(['variants', 'segments'])
            ->latest()
            ->paginate(10);

        return view('livewire.ab-tests.manager', [
            'tests' => $tests
        ]);
    }

    public function create()
    {
        $this->validate();

        $service = app(AbTestingService::class);
        $test = $service->createTest([
            'team_id' => auth()->user()->current_team_id,
            ...$this->form
        ]);

        $this->showCreateModal = false;
        $this->resetForm();
        $this->dispatch('test-created', $test->id);
    }

    public function edit(AbTest $test)
    {
        $this->selectedTest = $test;
        $this->form = [
            'name' => $test->name,
            'type' => $test->type,
            'config' => $test->config,
            'metrics' => $test->metrics,
            'control_content' => $test->variants->firstWhere('name', 'A')->content,
            'variant_content' => $test->variants->firstWhere('name', 'B')->content,
            'segments' => $test->segments->map(fn($s) => [
                'name' => $s->name,
                'rules' => $s->rules
            ])->toArray(),
        ];
        $this->showEditModal = true;
    }

    public function update()
    {
        $this->validate();

        $this->selectedTest->update([
            'name' => $this->form['name'],
            'type' => $this->form['type'],
            'config' => $this->form['config'],
            'metrics' => $this->form['metrics'],
        ]);

        // Update variants
        $this->selectedTest->variants->firstWhere('name', 'A')->update([
            'content' => $this->form['control_content']
        ]);
        $this->selectedTest->variants->firstWhere('name', 'B')->update([
            'content' => $this->form['variant_content']
        ]);

        // Update segments
        $this->selectedTest->segments()->delete();
        foreach ($this->form['segments'] as $segment) {
            $this->selectedTest->segments()->create($segment);
        }

        $this->showEditModal = false;
        $this->resetForm();
        $this->dispatch('test-updated', $this->selectedTest->id);
    }

    public function confirmDelete(AbTest $test)
    {
        $this->selectedTest = $test;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $this->selectedTest->delete();
        $this->showDeleteModal = false;
        $this->selectedTest = null;
        $this->dispatch('test-deleted');
    }

    public function start(AbTest $test)
    {
        if ($test->isDraft()) {
            $test->start();
            $this->dispatch('test-started', $test->id);
        }
    }

    public function stop(AbTest $test)
    {
        if ($test->isActive()) {
            $test->stop();
            $this->dispatch('test-stopped', $test->id);
        }
    }

    public function pause(AbTest $test)
    {
        if ($test->isActive()) {
            $test->pause();
            $this->dispatch('test-paused', $test->id);
        }
    }

    public function resume(AbTest $test)
    {
        if ($test->isPaused()) {
            $test->resume();
            $this->dispatch('test-resumed', $test->id);
        }
    }

    public function resetForm()
    {
        $this->form = [
            'name' => '',
            'type' => '',
            'config' => [],
            'metrics' => [],
            'control_content' => [],
            'variant_content' => [],
            'segments' => [],
        ];
    }
}
