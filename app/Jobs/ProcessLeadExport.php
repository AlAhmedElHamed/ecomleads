<?php

namespace App\Jobs;

use App\Models\Team;
use App\Models\User;
use App\Services\Export\ExportService;
use App\Notifications\ExportCompletedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessLeadExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Team $team;
    protected User $user;
    protected string $format;
    protected ?array $filters;
    protected ?array $fields;
    protected ?string $dateRange;

    public function __construct(
        Team $team,
        User $user,
        string $format,
        ?array $filters = null,
        ?array $fields = null,
        ?string $dateRange = null
    ) {
        $this->team = $team;
        $this->user = $user;
        $this->format = $format;
        $this->filters = $filters;
        $this->fields = $fields;
        $this->dateRange = $dateRange;
    }

    public function handle(ExportService $exportService): void
    {
        try {
            $filename = $exportService->exportLeads(
                $this->team,
                $this->format,
                $this->filters,
                $this->fields,
                $this->dateRange
            );

            // Notify user
            $this->user->notify(new ExportCompletedNotification($filename));

            Log::info('Lead export completed successfully', [
                'team_id' => $this->team->id,
                'user_id' => $this->user->id,
                'filename' => $filename,
            ]);
        } catch (\Exception $e) {
            Log::error('Lead export failed', [
                'team_id' => $this->team->id,
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
            ]);

            $this->fail($e);
        }
    }
}
