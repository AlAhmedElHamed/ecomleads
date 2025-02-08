<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ReportSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_template_id',
        'user_id',
        'team_id',
        'name',
        'frequency',
        'schedule_config',
        'delivery_config',
        'filter_values',
        'last_run_at',
        'next_run_at',
        'is_active',
    ];

    protected $casts = [
        'schedule_config' => 'array',
        'delivery_config' => 'array',
        'filter_values' => 'array',
        'last_run_at' => 'datetime',
        'next_run_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(ReportTemplate::class, 'report_template_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function exports()
    {
        return $this->hasMany(ReportExport::class);
    }

    public function calculateNextRunDate(): Carbon
    {
        $now = now();
        
        return match($this->frequency) {
            'hourly' => $now->addHour(),
            'daily' => $this->getNextDailyRun($now),
            'weekly' => $this->getNextWeeklyRun($now),
            'monthly' => $this->getNextMonthlyRun($now),
            'custom' => $this->getNextCustomRun($now),
            default => $now->addDay(),
        };
    }

    protected function getNextDailyRun(Carbon $now): Carbon
    {
        $time = $this->schedule_config['time'] ?? '00:00';
        $next = $now->copy()->startOfDay()->add(Carbon::createFromTimeString($time)->diffInSeconds($now->copy()->startOfDay()));
        return $next->isFuture() ? $next : $next->addDay();
    }

    protected function getNextWeeklyRun(Carbon $now): Carbon
    {
        $day = $this->schedule_config['day'] ?? 1;
        $time = $this->schedule_config['time'] ?? '00:00';
        $next = $now->copy()->startOfWeek()->addDays($day - 1)->add(Carbon::createFromTimeString($time)->diffInSeconds($now->copy()->startOfDay()));
        return $next->isFuture() ? $next : $next->addWeek();
    }

    protected function getNextMonthlyRun(Carbon $now): Carbon
    {
        $day = min($this->schedule_config['day'] ?? 1, $now->daysInMonth);
        $time = $this->schedule_config['time'] ?? '00:00';
        $next = $now->copy()->startOfMonth()->addDays($day - 1)->add(Carbon::createFromTimeString($time)->diffInSeconds($now->copy()->startOfDay()));
        return $next->isFuture() ? $next : $next->addMonth();
    }

    protected function getNextCustomRun(Carbon $now): Carbon
    {
        if (empty($this->schedule_config['dates'])) {
            return $now->addDay();
        }

        $dates = collect($this->schedule_config['dates'])
            ->map(fn($date) => Carbon::parse($date))
            ->filter(fn($date) => $date->isFuture())
            ->sort();

        return $dates->first() ?? $now->addDay();
    }

    public function updateNextRunDate()
    {
        $this->next_run_at = $this->calculateNextRunDate();
        $this->save();
    }

    public function shouldRun(): bool
    {
        return $this->is_active && 
               $this->next_run_at && 
               $this->next_run_at->isPast() &&
               (!$this->last_run_at || $this->last_run_at->diffInMinutes() >= 5);
    }

    public function markAsRun()
    {
        $this->last_run_at = now();
        $this->updateNextRunDate();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDue($query)
    {
        return $query->where('next_run_at', '<=', now());
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }
}
