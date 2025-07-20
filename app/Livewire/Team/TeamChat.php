<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\Message;
use App\Models\Channel;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Events\NewTeamMessage;

class TeamChat extends Component
{
    use WithFileUploads;

    public Team $team;
    public ?Channel $currentChannel = null;
    public string $messageText = '';
    public $attachment = null;
    public $searchQuery = '';
    public array $mentions = [];
    public $messages = [];

    protected $listeners = [
        'echo-private:team.{team_id},NewTeamMessage' => 'prependMessage',
        'messageRead' => 'markMessageAsRead',
        'echo:team-chat,NewChatMessage' => 'prependMessage'
    ];

    protected $rules = [
        'messageText' => 'required|min:1',
        'attachment' => 'nullable|file|max:10240'
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->currentChannel = $team->channels()->where('is_default', true)->first();
        $this->loadMessages();
    }

    public function loadMessages()
    {
        $this->messages = Message::where('team_id', $this->team->id)
            ->with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values()
            ->toArray();
    }

    public function sendMessage()
    {
        $this->validate();

        $attachmentPath = null;
        if ($this->attachment) {
            $attachmentPath = $this->attachment->store('chat-attachments', 'public');
        }

        $message = Message::create([
            'team_id' => $this->team->id,
            'channel_id' => $this->currentChannel->id,
            'user_id' => auth()->id(),
            'content' => $this->messageText,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $this->attachment ? $this->attachment->getClientOriginalName() : null,
            'mentioned_users' => $this->mentions
        ]);

        broadcast(new NewTeamMessage($message))->toOthers();

        // Notify mentioned users
        foreach ($this->mentions as $userId) {
            $user = User::find($userId);
            if ($user) {
                $user->notify(new \App\Notifications\MentionedInChat($message));
            }
        }

        $this->prependMessage($message);
        $this->reset(['messageText', 'attachment', 'mentions']);
    }

    public function switchChannel(Channel $channel)
    {
        if ($channel->team_id !== $this->team->id) {
            return;
        }

        $this->currentChannel = $channel;
    }

    public function createChannel(string $name, string $description = '', bool $isPrivate = false)
    {
        $channel = $this->team->channels()->create([
            'name' => $name,
            'description' => $description,
            'is_private' => $isPrivate
        ]);

        $this->currentChannel = $channel;
    }

    public function deleteMessage(Message $message)
    {
        if ($message->user_id !== auth()->id() && !auth()->user()->hasTeamRole($this->team, 'admin')) {
            return;
        }

        if ($message->attachment_path) {
            Storage::disk('public')->delete($message->attachment_path);
        }

        $message->delete();
    }

    public function markMessageAsRead(int $messageId)
    {
        $message = Message::find($messageId);
        if (!$message || $message->team_id !== $this->team->id) {
            return;
        }

        $message->markAsRead(auth()->user());
    }

    public function prependMessage($message)
    {
        array_push($this->messages, $message);

        // Keep only last 50 messages
        if (count($this->messages) > 50) {
            array_shift($this->messages);
        }
    }

    public function getChannelsProperty()
    {
        return $this->team->channels()
            ->when(!auth()->user()->hasTeamRole($this->team, 'admin'), function ($query) {
                $query->where('is_private', false)
                    ->orWhereHas('members', function ($q) {
                        $q->where('user_id', auth()->id());
                    });
            })
            ->withCount('unreadMessages')
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();
    }

    public function getMessagesProperty()
    {
        return $this->currentChannel->messages()
            ->with(['user', 'readBy'])
            ->when($this->searchQuery, function ($query) {
                $query->where('content', 'like', "%{$this->searchQuery}%");
            })
            ->latest()
            ->paginate(50);
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        return view('livewire.team.team-chat');
    }
}
