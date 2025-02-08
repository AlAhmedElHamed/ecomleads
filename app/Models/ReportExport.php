<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_template_id',
        'report_schedule_id',
        'user_id',
        'team_id',
        'status',
        'format',
        'filter_values',
        'metadata',
        'file_path',
        'row_count',
        'error',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'filter_values' => 'array',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(ReportTemplate::class, 'report_template_id');
    }

    public function schedule()
    {
        return $this->belongsTo(ReportSchedule::class, 'report_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function markAsStarted()
    {
        $this->status = 'processing';
        $this->started_at = now();
        $this->save();
    }

    public function markAsCompleted(string $filePath, int $rowCount)
    {
        $this->status = 'completed';
        $this->file_path = $filePath;
        $this->row_count = $rowCount;
        $this->completed_at = now();
        $this->save();
    }

    public function markAsFailed(string $error)
    {
        $this->status = 'failed';
        $this->error = $error;
        $this->completed_at = now();
        $this->save();
    }

    public function getDownloadUrl(): string
    {
        return route('reports.download', $this->id);
    }

    public function isComplete(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function getDuration(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }

        return $this->started_at->diffInSeconds($this->completed_at);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeForTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }
}
