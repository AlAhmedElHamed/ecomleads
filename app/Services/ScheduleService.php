<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleLog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ScheduleService
{
    public function createSchedule(Model $schedulable, array $data): Schedule
    {
        $schedule = new Schedule([
            'user_id' => auth()->id(),
            'status' => 'active',
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'time_zone' => $data['time_zone'] ?? config('app.timezone'),
            'days_of_week' => $data['days_of_week'] ?? null,
            'blackout_periods' => $data['blackout_periods'] ?? null,
            'pause_periods' => $data['pause_periods'] ?? null,
            'metadata' => $data['metadata'] ?? null
        ]);

        $schedulable->schedule()->save($schedule);

        $this->logScheduleEvent($schedule, 'create', 'system', 'Schedule created');

        return $schedule;
    }

    public function updateSchedule(Schedule $schedule, array $data): Schedule
    {
        $schedule->update(array_filter([
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'time_zone' => $data['time_zone'] ?? null,
            'days_of_week' => $data['days_of_week'] ?? null,
            'blackout_periods' => $data['blackout_periods'] ?? null,
            'pause_periods' => $data['pause_periods'] ?? null,
            'metadata' => $data['metadata'] ?? null
        ]));

        $this->logScheduleEvent($schedule, 'update', 'system', 'Schedule updated');

        return $schedule;
    }

    public function pauseSchedule(Schedule $schedule, ?string $until = null, ?string $reason = null): void
    {
        if ($until) {
            $pausePeriods = $schedule->pause_periods ?? [];
            $pausePeriods[] = [
                'start' => now()->toDateTimeString(),
                'end' => Carbon::parse($until)->toDateTimeString()
            ];
            $schedule->update(['pause_periods' => $pausePeriods]);
        }

        $schedule->update(['status' => 'paused']);

        $this->logScheduleEvent(
            $schedule,
            'pause',
            'system',
            $reason ?? 'Schedule paused' . ($until ? " until $until" : '')
        );
    }

    public function resumeSchedule(Schedule $schedule, ?string $reason = null): void
    {
        $schedule->update(['status' => 'active']);

        $this->logScheduleEvent(
            $schedule,
            'resume',
            'system',
            $reason ?? 'Schedule resumed'
        );
    }

    public function addBlackoutPeriod(Schedule $schedule, string $start, string $end, ?string $reason = null): void
    {
        $blackoutPeriods = $schedule->blackout_periods ?? [];
        $blackoutPeriods[] = [
            'start' => Carbon::parse($start)->toDateTimeString(),
            'end' => Carbon::parse($end)->toDateTimeString()
        ];

        $schedule->update(['blackout_periods' => $blackoutPeriods]);

        $this->logScheduleEvent(
            $schedule,
            'blackout_added',
            'system',
            $reason ?? "Blackout period added from $start to $end"
        );
    }

    public function removeBlackoutPeriod(Schedule $schedule, int $index, ?string $reason = null): void
    {
        $blackoutPeriods = $schedule->blackout_periods ?? [];
        
        if (isset($blackoutPeriods[$index])) {
            $period = $blackoutPeriods[$index];
            unset($blackoutPeriods[$index]);
            $schedule->update(['blackout_periods' => array_values($blackoutPeriods)]);

            $this->logScheduleEvent(
                $schedule,
                'blackout_removed',
                'system',
                $reason ?? "Blackout period removed from {$period['start']} to {$period['end']}"
            );
        }
    }

    public function checkScheduleAvailability(Schedule $schedule): bool
    {
        return $schedule->isActive();
    }

    public function getNextActiveTime(Schedule $schedule): ?Carbon
    {
        return $schedule->getNextActiveTime();
    }

    protected function logScheduleEvent(Schedule $schedule, string $eventType, string $triggerType, string $description, ?array $metadata = null): void
    {
        ScheduleLog::create([
            'schedule_id' => $schedule->id,
            'event_type' => $eventType,
            'trigger_type' => $triggerType,
            'description' => $description,
            'metadata' => $metadata
        ]);
    }
}
