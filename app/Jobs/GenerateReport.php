<?php

namespace App\Jobs;

use App\Models\ReportExport;
use App\Services\ReportingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 180, 300];
    public $timeout = 3600;

    protected ReportExport $export;

    public function __construct(ReportExport $export)
    {
        $this->export = $export;
    }

    public function handle(ReportingService $reportingService)
    {
        $reportingService->processReport($this->export);
    }

    public function failed(\Throwable $exception)
    {
        $this->export->markAsFailed($exception->getMessage());

        if ($this->export->schedule) {
            $this->export->schedule->updateNextRunDate();
        }
    }
}
