<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Activity;
use Illuminate\Support\Facades\Cache;
use App\Traits\WithErrorBoundary;

class ActivityTimeline extends Component
{
    use WithErrorBoundary;

    public $limit = 10;

    #[Computed]
    public function activities()
    {
        return Cache::remember('dashboard.activities', 60, function () {
            return Activity::with(['causer', 'subject'])
                ->latest()
                ->limit($this->limit)
                ->get()
                ->map(function ($activity) {
                    return [
                        'id' => $activity->id,
                        'description' => $activity->description,
                        'causer' => $activity->causer ? [
                            'name' => $activity->causer->name,
                            'avatar' => $activity->causer->profile_photo_url,
                        ] : null,
                        'subject_type' => class_basename($activity->subject_type),
                        'created_at' => $activity->created_at->diffForHumans(),
                        'icon' => $this->getActivityIcon($activity->description),
                        'color' => $this->getActivityColor($activity->description),
                    ];
                });
        });
    }

    private function getActivityIcon(string $description): string
    {
        return match(true) {
            str_contains($description, 'created') => 'plus-circle',
            str_contains($description, 'updated') => 'pencil',
            str_contains($description, 'deleted') => 'trash',
            str_contains($description, 'restored') => 'arrow-path',
            str_contains($description, 'assigned') => 'user-plus',
            str_contains($description, 'completed') => 'check-circle',
            default => 'bell'
        };
    }

    private function getActivityColor(string $description): string
    {
        return match(true) {
            str_contains($description, 'created') => 'text-green-500',
            str_contains($description, 'updated') => 'text-blue-500',
            str_contains($description, 'deleted') => 'text-red-500',
            str_contains($description, 'restored') => 'text-yellow-500',
            str_contains($description, 'assigned') => 'text-purple-500',
            str_contains($description, 'completed') => 'text-green-500',
            default => 'text-gray-500'
        };
    }

    public function loadMore()
    {
        $this->limit += 10;
    }

    public function render()
    {
        return view('livewire.admin.dashboard.activity-timeline');
    }
}
