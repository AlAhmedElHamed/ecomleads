<?php

namespace App\Console\Commands;

use App\Models\Team;
use App\Services\Payment\AutoRechargeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessAutoRecharges extends Command
{
    protected $signature = 'auto-recharge:process';
    protected $description = 'Process auto-recharges for teams with low balances';

    public function __construct(
        protected AutoRechargeService $autoRechargeService
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $teams = Team::where('auto_recharge', true)->get();
        $processed = 0;
        $failed = 0;

        foreach ($teams as $team) {
            try {
                $payment = $this->autoRechargeService->checkAndRecharge($team);
                if ($payment) {
                    $processed++;
                }
            } catch (\Exception $e) {
                $failed++;
                Log::error('Auto-recharge processing failed', [
                    'team_id' => $team->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info("Auto-recharge processing completed:");
        $this->info("- Processed: {$processed}");
        $this->info("- Failed: {$failed}");
        $this->info("- Total teams checked: {$teams->count()}");
    }
}
