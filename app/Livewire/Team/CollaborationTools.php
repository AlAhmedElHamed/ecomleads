<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\Task;
use App\Models\Note;
use App\Models\Comment;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CollaborationTools extends Component
{
    use WithPagination, WithFileUploads;

    public Team $team;
    public ?Task $editingTask = null;
    public ?Note $editingNote = null;
    public $attachments = [];
    public $newComment = '';
    public $newTask = [
        'title' => '',
        'description' => '',
        'due_date' => '',
        'assigned_to' => '',
        'priority' => 'medium'
    ];
    public $newNote = [
        'title' => '',
        'content' => '',
        'visibility' => 'team'
    ];

    protected $rules = [
        'newTask.title' => 'required|min:3',
        'newTask.description' => 'required',
        'newTask.due_date' => 'required|date',
        'newTask.assigned_to' => 'required|exists:users,id',
        'newTask.priority' => 'required|in:low,medium,high',
        'newNote.title' => 'required|min:3',
        'newNote.content' => 'required',
        'newNote.visibility' => 'required|in:team,private',
        'newComment' => 'required|min:3',
        'attachments.*' => 'file|max:10240'
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function createTask()
    {
        $this->validate([
            'newTask.title' => 'required|min:3',
            'newTask.description' => 'required',
            'newTask.due_date' => 'required|date',
            'newTask.assigned_to' => 'required|exists:users,id',
            'newTask.priority' => 'required|in:low,medium,high'
        ]);

        $task = Task::create([
            'team_id' => $this->team->id,
            'creator_id' => auth()->id(),
            'title' => $this->newTask['title'],
            'description' => $this->newTask['description'],
            'due_date' => $this->newTask['due_date'],
            'assigned_to' => $this->newTask['assigned_to'],
            'priority' => $this->newTask['priority'],
            'status' => 'pending'
        ]);

        $this->reset('newTask');
        $this->dispatch('task-created', $task->id);
    }

    public function createNote()
    {
        $this->validate([
            'newNote.title' => 'required|min:3',
            'newNote.content' => 'required',
            'newNote.visibility' => 'required|in:team,private'
        ]);

        $note = Note::create([
            'team_id' => $this->team->id,
            'user_id' => auth()->id(),
            'title' => $this->newNote['title'],
            'content' => $this->newNote['content'],
            'visibility' => $this->newNote['visibility']
        ]);

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('attachments', 'public');
            $note->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'size' => $attachment->getSize()
            ]);
        }

        $this->reset(['newNote', 'attachments']);
        $this->dispatch('note-created', $note->id);
    }

    public function addComment($modelType, $modelId)
    {
        $this->validate(['newComment' => 'required|min:3']);

        $model = $modelType === 'task' ? Task::find($modelId) : Note::find($modelId);
        
        if (!$model || $model->team_id !== $this->team->id) {
            return;
        }

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'commentable_type' => get_class($model),
            'commentable_id' => $model->id,
            'content' => $this->newComment
        ]);

        $this->reset('newComment');
        $this->dispatch('comment-added', $comment->id);
    }

    public function toggleTaskStatus(Task $task)
    {
        if ($task->team_id !== $this->team->id) {
            return;
        }

        $task->update([
            'status' => $task->status === 'completed' ? 'pending' : 'completed'
        ]);
    }

    public function deleteTask(Task $task)
    {
        if ($task->team_id !== $this->team->id) {
            return;
        }

        $task->delete();
    }

    public function deleteNote(Note $note)
    {
        if ($note->team_id !== $this->team->id) {
            return;
        }

        foreach ($note->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $note->delete();
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()
            ->orderBy('name')
            ->get();
    }

    public function getTasksProperty()
    {
        return Task::where('team_id', $this->team->id)
            ->with(['creator', 'assignee', 'comments.user'])
            ->latest()
            ->paginate(5);
    }

    public function getNotesProperty()
    {
        return Note::where('team_id', $this->team->id)
            ->where(function ($query) {
                $query->where('visibility', 'team')
                    ->orWhere('user_id', auth()->id());
            })
            ->with(['user', 'attachments', 'comments.user'])
            ->latest()
            ->paginate(5);
    }

    public function render()
    {
        return view('livewire.team.collaboration-tools');
    }
}
