<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\Task;
use App\Models\TaskList;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;

class TaskBoard extends Component
{
    use WithFileUploads;

    public Team $team;
    public $lists = [];
    public $newTaskTitle = '';
    public $newListName = '';
    public $editingTask = null;
    public $editingList = null;
    public $selectedMembers = [];
    public $taskDescription = '';
    public $dueDate = null;
    public $attachment = null;
    public $searchQuery = '';
    public $filterStatus = '';
    public $filterMember = '';
    public $filterPriority = '';

    protected $rules = [
        'newTaskTitle' => 'required|min:3',
        'newListName' => 'required|min:3',
        'taskDescription' => 'nullable|string',
        'dueDate' => 'nullable|date',
        'attachment' => 'nullable|file|max:10240',
        'selectedMembers' => 'array'
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadLists();
    }

    public function loadLists()
    {
        $this->lists = TaskList::where('team_id', $this->team->id)
            ->with(['tasks' => function ($query) {
                $query->when($this->searchQuery, function ($q) {
                    $q->where('title', 'like', "%{$this->searchQuery}%")
                        ->orWhere('description', 'like', "%{$this->searchQuery}%");
                })
                ->when($this->filterStatus, function ($q) {
                    $q->where('status', $this->filterStatus);
                })
                ->when($this->filterMember, function ($q) {
                    $q->whereHas('members', function ($mq) {
                        $mq->where('user_id', $this->filterMember);
                    });
                })
                ->when($this->filterPriority, function ($q) {
                    $q->where('priority', $this->filterPriority);
                })
                ->orderBy('position');
            }])
            ->orderBy('position')
            ->get();
    }

    public function createList()
    {
        $this->validate(['newListName' => 'required|min:3']);

        TaskList::create([
            'team_id' => $this->team->id,
            'name' => $this->newListName,
            'position' => TaskList::where('team_id', $this->team->id)->max('position') + 1
        ]);

        $this->newListName = '';
        $this->loadLists();
    }

    public function createTask($listId)
    {
        $this->validate(['newTaskTitle' => 'required|min:3']);

        $task = Task::create([
            'list_id' => $listId,
            'title' => $this->newTaskTitle,
            'description' => $this->taskDescription,
            'due_date' => $this->dueDate,
            'status' => 'pending',
            'priority' => 'medium',
            'position' => Task::where('list_id', $listId)->max('position') + 1
        ]);

        if ($this->attachment) {
            $path = $this->attachment->store('task-attachments', 'public');
            $task->update(['attachment_path' => $path]);
        }

        if (!empty($this->selectedMembers)) {
            $task->members()->sync($this->selectedMembers);
        }

        $this->reset(['newTaskTitle', 'taskDescription', 'dueDate', 'attachment', 'selectedMembers']);
        $this->loadLists();
    }

    public function updateTaskPosition($taskId, $newListId, $newPosition)
    {
        DB::transaction(function () use ($taskId, $newListId, $newPosition) {
            $task = Task::findOrFail($taskId);
            $oldPosition = $task->position;
            $oldListId = $task->list_id;

            // Update positions in old list
            if ($oldListId === $newListId) {
                if ($oldPosition < $newPosition) {
                    Task::where('list_id', $oldListId)
                        ->whereBetween('position', [$oldPosition + 1, $newPosition])
                        ->decrement('position');
                } else {
                    Task::where('list_id', $oldListId)
                        ->whereBetween('position', [$newPosition, $oldPosition - 1])
                        ->increment('position');
                }
            } else {
                // Update positions in old list
                Task::where('list_id', $oldListId)
                    ->where('position', '>', $oldPosition)
                    ->decrement('position');

                // Update positions in new list
                Task::where('list_id', $newListId)
                    ->where('position', '>=', $newPosition)
                    ->increment('position');
            }

            $task->update([
                'list_id' => $newListId,
                'position' => $newPosition
            ]);
        });

        $this->loadLists();
    }

    public function updateListPosition($listId, $newPosition)
    {
        DB::transaction(function () use ($listId, $newPosition) {
            $list = TaskList::findOrFail($listId);
            $oldPosition = $list->position;

            if ($oldPosition < $newPosition) {
                TaskList::where('team_id', $this->team->id)
                    ->whereBetween('position', [$oldPosition + 1, $newPosition])
                    ->decrement('position');
            } else {
                TaskList::where('team_id', $this->team->id)
                    ->whereBetween('position', [$newPosition, $oldPosition - 1])
                    ->increment('position');
            }

            $list->update(['position' => $newPosition]);
        });

        $this->loadLists();
    }

    public function deleteTask(Task $task)
    {
        $task->delete();
        $this->loadLists();
    }

    public function deleteList(TaskList $list)
    {
        $list->delete();
        $this->loadLists();
    }

    public function updateTask(Task $task)
    {
        $this->validate([
            'editingTask.title' => 'required|min:3',
            'editingTask.description' => 'nullable|string',
            'editingTask.due_date' => 'nullable|date',
            'editingTask.status' => 'required|in:pending,in_progress,completed',
            'editingTask.priority' => 'required|in:low,medium,high'
        ]);

        $task->update([
            'title' => $this->editingTask['title'],
            'description' => $this->editingTask['description'],
            'due_date' => $this->editingTask['due_date'],
            'status' => $this->editingTask['status'],
            'priority' => $this->editingTask['priority']
        ]);

        if ($this->attachment) {
            $path = $this->attachment->store('task-attachments', 'public');
            $task->update(['attachment_path' => $path]);
        }

        $task->members()->sync($this->selectedMembers);

        $this->editingTask = null;
        $this->loadLists();
    }

    public function updateList(TaskList $list)
    {
        $this->validate([
            'editingList.name' => 'required|min:3'
        ]);

        $list->update([
            'name' => $this->editingList['name']
        ]);

        $this->editingList = null;
        $this->loadLists();
    }

    public function startEditingTask(Task $task)
    {
        $this->editingTask = $task->toArray();
        $this->selectedMembers = $task->members->pluck('id')->toArray();
    }

    public function startEditingList(TaskList $list)
    {
        $this->editingList = $list->toArray();
    }

    public function cancelEditing()
    {
        $this->editingTask = null;
        $this->editingList = null;
        $this->reset(['selectedMembers', 'attachment']);
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()->orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.team.task-board');
    }
}
