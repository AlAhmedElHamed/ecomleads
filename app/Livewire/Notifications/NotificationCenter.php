<?php

namespace App\Livewire\Notifications;

use App\Models\NotificationDelivery;
use App\Models\NotificationPreference;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;

class NotificationCenter extends Component
{
    use WithPagination;

    public $showPreferences = false;
    public $preferences = [];
    public $selectedType = 'all';
    public $unreadOnly = false;
    public $dateRange = 'all';
    public $customStartDate = null;
    public $customEndDate = null;

    protected $queryString = [
        'selectedType' => ['except' => 'all'],
        'unreadOnly' => ['except' => false],
        'dateRange' => ['except' => 'all'],
    ];

    public function mount()
    {
        $this->loadPreferences();
    }

    public function loadPreferences()
    {
        $this->preferences = NotificationPreference::query()
            ->forUser(auth()->id())
            ->forTeam(auth()->user()->currentTeam?->id)
            ->get()
            ->mapWithKeys(function ($pref) {
                return [$pref->notification_type => [
                    'enabled' => $pref->is_enabled,
                    'channels' => $pref->channels,
                    'schedule' => $pref->schedule,
                ]];
            })
            ->toArray();
    }

    public function savePreferences()
    {
        app(NotificationService::class)->updatePreferences(
            auth()->user(),
            auth()->user()->currentTeam,
            $this->preferences
        );

        $this->showPreferences = false;
        $this->dispatch('preferences-updated');
    }

    public function getNotificationsProperty()
    {
        $query = NotificationDelivery::query()
            ->forUser(auth()->id())
            ->when($this->selectedType !== 'all', fn($q) => $q->ofType($this->selectedType))
            ->when($this->unreadOnly, fn($q) => $q->unread());

        if ($this->dateRange !== 'all') {
            [$start, $end] = $this->getDateRange();
            $query->whereBetween('created_at', [$start, $end]);
        }

        return $query->latest()->paginate(10);
    }

    protected function getDateRange()
    {
        return match($this->dateRange) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->subWeek(), now()],
            'month' => [now()->subMonth(), now()],
            'custom' => [
                $this->customStartDate ? now()->parse($this->customStartDate) : now()->subYear(),
                $this->customEndDate ? now()->parse($this->customEndDate) : now(),
            ],
            default => [now()->subYear(), now()],
        };
    }

    public function markAsRead($notificationId)
    {
        NotificationDelivery::find($notificationId)?->markAsRead();
    }

    public function markAllAsRead()
    {
        NotificationDelivery::query()
            ->forUser(auth()->id())
            ->unread()
            ->when($this->selectedType !== 'all', fn($q) => $q->ofType($this->selectedType))
            ->update(['read_at' => now()]);
    }

    public function render()
    {
        return view('livewire.notifications.notification-center', [
            'notifications' => $this->notifications,
        ]);
    }
}
