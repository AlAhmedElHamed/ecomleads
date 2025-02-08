<?php

namespace App\Console\Commands;

use App\Models\Team;
use App\Models\User;
use App\Services\SupportPerformanceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CalculateSupportPerformance extends Command
{
    protected $signature = 'support:calculate-performance 
                          {--date= : The date to calculate performance for (format: Y-m-d)}
                          {--team= : Calculate for specific team ID}
                          {--user= : Calculate for specific user ID}';

    protected $description = 'Calculate daily performance metrics for support staff';

    public function handle(SupportPerformanceService $performanceService)
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : now()->subDay();
        
        $teamsQuery = Team::query();
        if ($teamId = $this->option('team')) {
            $teamsQuery->where('id', $teamId);
        }

        $teams = $teamsQuery->get();

        foreach ($teams as $team) {
            $this->info("Processing team: {$team->name}");

            $usersQuery = $team->members()->whereHas('roles', function ($query) {
                $query->where('name', 'support');
            });

            if ($userId = $this->option('user')) {
                $usersQuery->where('users.id', $userId);
            }

            $users = $usersQuery->get();

            $bar = $this->output->createProgressBar(count($users));
            $bar->start();

            foreach ($users as $user) {
                try {
                    $performanceService->calculateDailyMetrics($user, $team, $date);
                    $bar->advance();
                } catch (\Exception $e) {
                    $this->error("Error processing user {$user->id}: {$e->getMessage()}");
                }
            }

            $bar->finish();
            $this->newLine();
        }

        $this->info('Performance metrics calculation completed!');

        return Command::SUCCESS;
    }
}
