<?php

namespace App\Models\Support;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportStaffPerformance extends Model
{
    protected $table = 'support_staff_performance';

    protected $fillable = [
        'user_id',
        'team_id',
        'tickets_resolved',
        'tickets_assigned',
        'avg_response_time',
        'avg_resolution_time',
        'satisfaction_score',
        'quality_score',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
        'avg_response_time' => 'float',
        'avg_resolution_time' => 'float',
        'satisfaction_score' => 'float',
        'quality_score' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public static function recordPerformance(User $user, Team $team, array $metrics): self
    {
        return self::updateOrCreate(
            [
                'user_id' => $user->id,
                'team_id' => $team->id,
                'date' => now()->toDateString(),
            ],
            $metrics
        );
    }

    public static function getPerformanceStats(User $user, Team $team, $startDate = null, $endDate = null): array
    {
        $query = self::where('user_id', $user->id)
            ->where('team_id', $team->id);

        if ($startDate) {
            $query->where('date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('date', '<=', $endDate);
        }

        $records = $query->get();

        return [
            'total_tickets_resolved' => $records->sum('tickets_resolved'),
            'total_tickets_assigned' => $records->sum('tickets_assigned'),
            'avg_response_time' => $records->avg('avg_response_time'),
            'avg_resolution_time' => $records->avg('avg_resolution_time'),
            'avg_satisfaction_score' => $records->avg('satisfaction_score'),
            'avg_quality_score' => $records->avg('quality_score'),
        ];
    }
}
