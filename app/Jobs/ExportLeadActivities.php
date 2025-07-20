<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;

class ExportLeadActivities implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $job_id;
    private Team $team;

    public function __construct(Team $team)
    {
        $this->team = $team;
        $this->job_id = uniqid('export_', true);
    }

    public function handle(): void
    {
        // Create CSV writer
        $csv = Writer::createFromString('');
        
        // Add headers
        $csv->insertOne([
            'Lead ID',
            'Lead Email',
            'Activity Type',
            'Activity Data',
            'Source',
            'Created At'
        ]);

        // Fetch activities in chunks to handle large datasets
        DB::table('lead_activities')
            ->join('leads', 'lead_activities.lead_id', '=', 'leads.id')
            ->where('leads.team_id', $this->team->id)
            ->orderBy('lead_activities.created_at', 'desc')
            ->chunk(1000, function ($activities) use ($csv) {
                $rows = [];
                foreach ($activities as $activity) {
                    $rows[] = [
                        $activity->lead_id,
                        $activity->email,
                        $activity->type,
                        json_encode($activity->data),
                        $activity->source,
                        $activity->created_at
                    ];
                }
                $csv->insertAll($rows);
            });

        // Generate filename
        $filename = sprintf(
            'activities_export_%s_%s.csv',
            $this->team->id,
            Carbon::now()->format('Y-m-d_H-i-s')
        );

        // Store the CSV file
        Storage::disk('exports')->put(
            "team_{$this->team->id}/{$filename}",
            $csv->getContent()
        );

        // Update job status in cache or database
        cache()->put(
            "export_job_{$this->job_id}",
            [
                'status' => 'completed',
                'filename' => $filename,
                'completed_at' => Carbon::now()
            ],
            now()->addDays(1)
        );
    }

    public function failed(\Throwable $exception): void
    {
        // Update job status with error
        cache()->put(
            "export_job_{$this->job_id}",
            [
                'status' => 'failed',
                'error' => $exception->getMessage(),
                'failed_at' => Carbon::now()
            ],
            now()->addDays(1)
        );
    }
}
