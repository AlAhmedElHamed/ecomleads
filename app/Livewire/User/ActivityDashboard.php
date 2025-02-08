<?php

namespace App\Livewire\User;

use App\Models\User;
use App\Models\Lead;
use App\Models\Task;
use App\Models\Message;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class ActivityDashboard extends Component
{
    use WithPagination;

    public $timeframe = 'today';
    public $activityType = 'all';
    public $searchQuery = '';
    public $selectedDate = null;

    protected $queryString = [
        'timeframe' => ['except' => 'today'],
        'activityType' => ['except' => 'all'],
        'searchQuery' => ['except' => ''],
        'selectedDate' => ['except' => '']
    ];

    public function getMetricsProperty()
    {
        $user = auth()->user();
        $query = $this->getTimeframeQuery();

        return [
            'leads' => [
                'total' => Lead::where('assigned_to', $user->id)
                    ->where($query)
                    ->count(),
                'converted' => Lead::where('assigned_to', $user->id)
                    ->where('status', 'converted')
                    ->where($query)
                    ->count(),
                'pending' => Lead::where('assigned_to', $user->id)
                    ->where('status', 'pending')
                    ->where($query)
                    ->count()
            ],
            'tasks' => [
                'total' => Task::whereHas('members', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->where($query)->count(),
                'completed' => Task::whereHas('members', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->where('status', 'completed')
                    ->where($query)
                    ->count(),
                'pending' => Task::whereHas('members', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->where('status', 'pending')
                    ->where($query)
                    ->count()
            ],
            'messages' => [
                'total' => Message::where('user_id', $user->id)
                    ->where($query)
                    ->count(),
                'unread_responses' => Message::whereHas('responses', function ($q) use ($user) {
                    $q->whereNotIn('id', function ($sq) use ($user) {
                        $sq->select('message_id')
                            ->from('message_reads')
                            ->where('user_id', $user->id);
                    });
                })->where($query)->count()
            ],
            'response_time' => $this->getAverageResponseTime($user, $query)
        ];
    }

    public function getActivitiesProperty()
    {
        $user = auth()->user();
        $query = $this->getTimeframeQuery();

        $activities = collect();

        if (in_array($this->activityType, ['all', 'leads'])) {
            $leads = Lead::where('assigned_to', $user->id)
                ->where($query)
                ->when($this->searchQuery, function ($q) {
                    $q->where(function ($sq) {
                        $sq->where('name', 'like', "%{$this->searchQuery}%")
                            ->orWhere('email', 'like', "%{$this->searchQuery}%")
                            ->orWhere('company', 'like', "%{$this->searchQuery}%");
                    });
                })
                ->get()
                ->map(function ($lead) {
                    return [
                        'type' => 'lead',
                        'id' => $lead->id,
                        'title' => $lead->name,
                        'description' => "Lead from {$lead->company}",
                        'status' => $lead->status,
                        'created_at' => $lead->created_at,
                        'model' => $lead
                    ];
                });
            $activities = $activities->concat($leads);
        }

        if (in_array($this->activityType, ['all', 'tasks'])) {
            $tasks = Task::whereHas('members', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
                ->where($query)
                ->when($this->searchQuery, function ($q) {
                    $q->where(function ($sq) {
                        $sq->where('title', 'like', "%{$this->searchQuery}%")
                            ->orWhere('description', 'like', "%{$this->searchQuery}%");
                    });
                })
                ->get()
                ->map(function ($task) {
                    return [
                        'type' => 'task',
                        'id' => $task->id,
                        'title' => $task->title,
                        'description' => $task->description,
                        'status' => $task->status,
                        'created_at' => $task->created_at,
                        'model' => $task
                    ];
                });
            $activities = $activities->concat($tasks);
        }

        if (in_array($this->activityType, ['all', 'messages'])) {
            $messages = Message::where('user_id', $user->id)
                ->where($query)
                ->when($this->searchQuery, function ($q) {
                    $q->where('content', 'like', "%{$this->searchQuery}%");
                })
                ->get()
                ->map(function ($message) {
                    return [
                        'type' => 'message',
                        'id' => $message->id,
                        'title' => 'Message in ' . $message->channel->name,
                        'description' => $message->content,
                        'status' => $message->read_by_count > 0 ? 'read' : 'unread',
                        'created_at' => $message->created_at,
                        'model' => $message
                    ];
                });
            $activities = $activities->concat($messages);
        }

        return $activities->sortByDesc('created_at');
    }

    public function getTimeframeQuery()
    {
        if ($this->selectedDate) {
            return [
                ['created_at', '>=', $this->selectedDate . ' 00:00:00'],
                ['created_at', '<=', $this->selectedDate . ' 23:59:59']
            ];
        }

        $now = now();
        switch ($this->timeframe) {
            case 'today':
                return [
                    ['created_at', '>=', $now->startOfDay()],
                    ['created_at', '<=', $now->endOfDay()]
                ];
            case 'this_week':
                return [
                    ['created_at', '>=', $now->startOfWeek()],
                    ['created_at', '<=', $now->endOfWeek()]
                ];
            case 'this_month':
                return [
                    ['created_at', '>=', $now->startOfMonth()],
                    ['created_at', '<=', $now->endOfMonth()]
                ];
            default:
                return [];
        }
    }

    protected function getAverageResponseTime($user, $query)
    {
        $messages = Message::where('user_id', $user->id)
            ->where($query)
            ->whereHas('responses')
            ->with('responses')
            ->get();

        if ($messages->isEmpty()) {
            return 0;
        }

        $totalResponseTime = 0;
        $responseCount = 0;

        foreach ($messages as $message) {
            $firstResponse = $message->responses->sortBy('created_at')->first();
            if ($firstResponse) {
                $totalResponseTime += $firstResponse->created_at->diffInMinutes($message->created_at);
                $responseCount++;
            }
        }

        return $responseCount > 0 ? round($totalResponseTime / $responseCount) : 0;
    }

    public function render()
    {
        return view('livewire.user.activity-dashboard');
    }
}
