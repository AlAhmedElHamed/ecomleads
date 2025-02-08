<?php

namespace App\Console\Commands;

use App\Models\ReportSchedule;
use App\Services\ReportingService;
use Illuminate\Console\Command;

class ProcessScheduledReports extends Command
{
    protected $signature = 'reports:process-scheduled';
    protected $description = 'Process all scheduled reports that are due';

    public function handle(ReportingService $reportingService)
    {
        $this->info('Processing scheduled reports...');

        $schedules = ReportSchedule::query()
            ->active()
            ->due()
            ->get();

        $this->info(sprintf('Found %d reports to process', $schedules->count()));

        foreach ($schedules as $schedule) {
            try {
                $reportingService->generateReport(
                    $schedule->template,
                    $schedule->filter_values,
                    $schedule->delivery_config['format'] ?? 'csv',
                    $schedule
                );

                $schedule->markAsRun();
                
                $this->info(sprintf('Successfully processed report schedule: %s', $schedule->name));
            } catch (\Exception $e) {
                $this->error(sprintf(
                    'Error processing report schedule %s: %s',
                    $schedule->name,
                    $e->getMessage()
                ));
            }
        }

        return Command::SUCCESS;
    }
}
