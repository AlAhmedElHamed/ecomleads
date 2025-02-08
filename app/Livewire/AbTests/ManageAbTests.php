<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use App\Services\AbTestingService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageAbTests extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedTest = null;
    public $showDeleteModal = false;
    public $showStatusModal = false;
    public $newStatus = '';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public function mount()
    {
        $this->authorize('viewAny', AbTest::class);
    }

    public function confirmDelete(AbTest $test)
    {
        $this->authorize('delete', $test);
        $this->selectedTest = $test;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $this->authorize('delete', $this->selectedTest);
        $this->selectedTest->delete();
        
        session()->flash('success', 'A/B test deleted successfully.');
        $this->reset(['selectedTest', 'showDeleteModal']);
    }

    public function showStatusChangeModal(AbTest $test)
    {
        $this->authorize('update', $test);
        $this->selectedTest = $test;
        $this->newStatus = $test->status;
        $this->showStatusModal = true;
    }

    public function updateStatus()
    {
        $this->authorize('update', $this->selectedTest);
        
        $this->validate([
            'newStatus' => 'required|string|in:draft,active,paused,completed'
        ]);

        try {
            if ($this->newStatus === 'active' && $this->selectedTest->status === 'draft') {
                app(AbTestingService::class)->startTest($this->selectedTest);
            } else {
                $this->selectedTest->update(['status' => $this->newStatus]);
            }

            session()->flash('success', 'A/B test status updated successfully.');
            $this->reset(['selectedTest', 'showStatusModal', 'newStatus']);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $tests = AbTest::query()
            ->where('user_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('id', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['variants' => function ($query) {
                $query->withCount('conversions');
            }])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.ab-tests.manage-ab-tests', [
            'tests' => $tests
        ]);
    }
}
