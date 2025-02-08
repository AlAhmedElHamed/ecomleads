<?php

namespace App\Jobs;

use App\Models\AbTest;
use App\Notifications\AbTestCompleted;
use App\Services\AbTestingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAbTestCompletion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $abTest;

    public function __construct(AbTest $abTest)
    {
        $this->abTest = $abTest;
    }

    public function handle(AbTestingService $abTestingService)
    {
        // Ensure test is actually complete
        if (!$this->abTest->isComplete()) {
            return;
        }

        // Calculate final results
        $abTestingService->calculateResults($this->abTest);

        // Update test status
        $this->abTest->update(['status' => 'completed']);

        // Archive test data if needed
        if ($this->abTest->shouldArchive()) {
            $this->abTest->archive();
        }

        // Send notifications
        $this->sendNotifications();
    }

    protected function sendNotifications()
    {
        // Notify test owner
        $this->abTest->user->notify(new AbTestCompleted($this->abTest));

        // Notify additional stakeholders
        $stakeholders = $this->abTest->stakeholders;
        foreach ($stakeholders as $stakeholder) {
            $stakeholder->notify(new AbTestCompleted($this->abTest));
        }
    }

    public function tags()
    {
        return ['ab-test', 'completion', "test:{$this->abTest->id}"];
    }

    public function retryUntil()
    {
        return now()->addHours(24);
    }
}
