<?php

namespace App\Livewire\Marketing;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\Creative;
use App\Models\Schedule;
use Livewire\Component;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class ContentCalendar extends Component
{
    public Team $team;
    public ?Schedule $editingSchedule = null;
    public string $currentDate;
    public string $view = 'month';
    public array $filters = [
        'campaign_id' => '',
        'platform' => '',
    ];

    protected $rules = [
        'editingSchedule.campaign_id' => 'required|exists:campaigns,id',
        'editingSchedule.creative_id' => 'required|exists:creatives,id',
        'editingSchedule.scheduled_at' => 'required|date',
        'editingSchedule.platform' => 'required|string',
        'editingSchedule.status' => 'required|in:scheduled,published,failed',
        'editingSchedule.metadata' => 'nullable|array',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->currentDate = now()->format('Y-m-d');
    }

    public function createSchedule(?string $date = null)
    {
        $this->editingSchedule = new Schedule();
        $this->editingSchedule->team_id = $this->team->id;
        $this->editingSchedule->scheduled_at = $date ?? now()->format('Y-m-d H:i:s');
        $this->editingSchedule->status = 'scheduled';
        $this->editingSchedule->metadata = [];
        $this->dispatch('open-modal', 'schedule-form');
    }

    public function editSchedule(Schedule $schedule)
    {
        $this->editingSchedule = $schedule;
        $this->dispatch('open-modal', 'schedule-form');
    }

    public function saveSchedule()
    {
        $this->validate();
        $this->editingSchedule->team_id = $this->team->id;
        $this->editingSchedule->save();

        $this->dispatch('close-modal', 'schedule-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Schedule saved successfully'),
        ]);
    }

    public function deleteSchedule(Schedule $schedule)
    {
        $schedule->delete();
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Schedule deleted successfully'),
        ]);
    }

    public function previousPeriod()
    {
        $date = Carbon::parse($this->currentDate);
        $this->currentDate = $this->view === 'month' 
            ? $date->subMonth()->format('Y-m-d')
            : $date->subWeek()->format('Y-m-d');
    }

    public function nextPeriod()
    {
        $date = Carbon::parse($this->currentDate);
        $this->currentDate = $this->view === 'month' 
            ? $date->addMonth()->format('Y-m-d')
            : $date->addWeek()->format('Y-m-d');
    }

    public function today()
    {
        $this->currentDate = now()->format('Y-m-d');
    }

    protected function getCalendarDays(): Collection
    {
        $date = Carbon::parse($this->currentDate);
        
        if ($this->view === 'month') {
            $start = $date->copy()->startOfMonth()->startOfWeek();
            $end = $date->copy()->endOfMonth()->endOfWeek();
        } else {
            $start = $date->copy()->startOfWeek();
            $end = $date->copy()->endOfWeek();
        }

        $period = CarbonPeriod::create($start, $end);
        $days = collect();

        foreach ($period as $day) {
            $schedules = Schedule::query()
                ->where('team_id', $this->team->id)
                ->whereDate('scheduled_at', $day)
                ->when($this->filters['campaign_id'], fn($query, $campaignId) => 
                    $query->where('campaign_id', $campaignId)
                )
                ->when($this->filters['platform'], fn($query, $platform) => 
                    $query->where('platform', $platform)
                )
                ->with(['campaign', 'creative'])
                ->get();

            $days->push([
                'date' => $day->format('Y-m-d'),
                'isToday' => $day->isToday(),
                'isCurrentMonth' => $day->month === Carbon::parse($this->currentDate)->month,
                'schedules' => $schedules,
            ]);
        }

        return $days;
    }

    public function render()
    {
        $campaigns = Campaign::where('team_id', $this->team->id)
            ->where('status', '!=', 'completed')
            ->select('id', 'name')
            ->get();

        $creatives = Creative::where('team_id', $this->team->id)
            ->where('status', 'active')
            ->select('id', 'name', 'type')
            ->get();

        $metrics = [
            'total_scheduled' => Schedule::where('team_id', $this->team->id)
                ->where('status', 'scheduled')
                ->count(),
            'total_published' => Schedule::where('team_id', $this->team->id)
                ->where('status', 'published')
                ->count(),
            'total_failed' => Schedule::where('team_id', $this->team->id)
                ->where('status', 'failed')
                ->count(),
        ];

        return view('livewire.marketing.content-calendar', [
            'days' => $this->getCalendarDays(),
            'currentMonth' => Carbon::parse($this->currentDate)->format('F Y'),
            'campaigns' => $campaigns,
            'creatives' => $creatives,
            'metrics' => $metrics,
        ]);
    }
}
