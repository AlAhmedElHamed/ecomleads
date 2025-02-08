<?php

namespace App\Console\Commands;

use App\Jobs\ProcessAbTestCompletion;
use App\Models\AbTest;
use Illuminate\Console\Command;

class CheckAbTestCompletion extends Command
{
    protected $signature = 'ab-tests:check-completion';
    protected $description = 'Check for completed A/B tests and process their completion';

    public function handle()
    {
        $completedTests = AbTest::query()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->where('end_date', '<=', now())
                    ->orWhereHas('variants', function ($query) {
                        $query->selectRaw('COUNT(DISTINCT id) as variant_count')
                            ->havingRaw('SUM(conversions_count) >= ?', [1000]);
                    });
            })
            ->get();

        $count = 0;
        foreach ($completedTests as $test) {
            ProcessAbTestCompletion::dispatch($test);
            $count++;
        }

        $this->info("Dispatched completion processing for {$count} A/B tests.");
    }
}
