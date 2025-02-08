<?php

namespace App\Livewire\Schedules;

use App\Models\Schedule;
use App\Models\Campaign;
use App\Models\AdSet;
use App\Services\ScheduleService;
use Livewire\Component;

class CreateSchedule extends Component
{
    public $schedulableType = '';
    public $schedulableId = '';
    public $type = 'recurring';
    public $frequency = 'daily';
    public $daysOfWeek = [];
    public $startTime = '';
    public $endTime = '';
    public $startDate = '';
    public $endDate = '';
    public $timezone = '';
    public $status = 'active';

    public function mount()
    {
        $this->authorize('create', Schedule::class);
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addMonth()->format('Y-m-d');
        $this->startTime = '09:00';
        $this->endTime = '17:00';
        $this->timezone = config('app.timezone');
    }

    public function getSchedulableTypesProperty()
    {
        return [
            Campaign::class => 'Campaign',
            AdSet::class => 'Ad Set'
        ];
    }

    public function getAvailableSchedulablesProperty()
    {
        if (!$this->schedulableType) {
            return collect();
        }

        return $this->schedulableType::query()
            ->where('user_id', auth()->id())
            ->whereDoesntHave('schedule')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name
                ];
            });
    }

    public function getDaysOfWeekOptionsProperty()
    {
        return [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday'
        ];
    }

    public function getTimezonesProperty()
    {
        return [
            'UTC' => 'UTC',
            'America/New_York' => 'Eastern Time',
            'America/Chicago' => 'Central Time',
            'America/Denver' => 'Mountain Time',
            'America/Los_Angeles' => 'Pacific Time',
            'Europe/London' => 'London',
            'Europe/Paris' => 'Paris',
            'Asia/Dubai' => 'Dubai',
            'Asia/Tokyo' => 'Tokyo'
        ];
    }

    public function save()
    {
        $this->validate([
            'schedulableType' => 'required|string|in:' . implode(',', array_keys($this->schedulableTypes)),
            'schedulableId' => 'required|exists:' . $this->schedulableType . ',id',
            'type' => 'required|string|in:recurring,one-time',
            'frequency' => 'required_if:type,recurring|string|in:daily,weekly,monthly',
            'daysOfWeek' => 'required_if:frequency,weekly|array',
            'startTime' => 'required|date_format:H:i',
            'endTime' => 'required|date_format:H:i|after:startTime',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
            'timezone' => 'required|string|timezone',
            'status' => 'required|string|in:active,paused'
        ]);

        $schedulable = $this->schedulableType::findOrFail($this->schedulableId);
        $this->authorize('update', $schedulable);

        try {
            $scheduleService = app(ScheduleService::class);
            $schedule = $scheduleService->createSchedule($schedulable, [
                'type' => $this->type,
                'frequency' => $this->frequency,
                'days_of_week' => $this->daysOfWeek,
                'start_time' => $this->startTime,
                'end_time' => $this->endTime,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'timezone' => $this->timezone,
                'status' => $this->status
            ]);

            session()->flash('success', 'Schedule created successfully.');
            return redirect()->route('schedules.index');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.schedules.create-schedule');
    }
}
