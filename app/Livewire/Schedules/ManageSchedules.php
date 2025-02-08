<?php

namespace App\Livewire\Schedules;

use App\Models\Schedule;
use App\Services\ScheduleService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageSchedules extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedSchedule = null;
    public $showDeleteModal = false;
    public $showStatusModal = false;
    public $newStatus = '';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public function mount()
    {
        $this->authorize('viewAny', Schedule::class);
    }

    public function confirmDelete(Schedule $schedule)
    {
        $this->authorize('delete', $schedule);
        $this->selectedSchedule = $schedule;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $this->authorize('delete', $this->selectedSchedule);
        $this->selectedSchedule->delete();
        
        session()->flash('success', 'Schedule deleted successfully.');
        $this->reset(['selectedSchedule', 'showDeleteModal']);
    }

    public function showStatusChangeModal(Schedule $schedule)
    {
        $this->authorize('update', $schedule);
        $this->selectedSchedule = $schedule;
        $this->newStatus = $schedule->status;
        $this->showStatusModal = true;
    }

    public function updateStatus()
    {
        $this->authorize('update', $this->selectedSchedule);
        
        $this->validate([
            'newStatus' => 'required|string|in:active,paused,completed'
        ]);

        $scheduleService = app(ScheduleService::class);
        
        try {
            $scheduleService->updateSchedule($this->selectedSchedule, [
                'status' => $this->newStatus
            ]);

            session()->flash('success', 'Schedule status updated successfully.');
            $this->reset(['selectedSchedule', 'showStatusModal', 'newStatus']);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $schedules = Schedule::query()
            ->where('user_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('schedulable', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })->orWhere('id', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['schedulable', 'scheduleLogs' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.schedules.manage-schedules', [
            'schedules' => $schedules
        ]);
    }
}
