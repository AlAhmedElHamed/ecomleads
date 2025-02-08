<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class ProcessNotifications extends Command
{
    protected $signature = 'notifications:process';
    protected $description = 'Process pending notifications and deliver them through configured channels';

    public function handle(NotificationService $notificationService)
    {
        $this->info('Starting notification processing...');

        try {
            $notificationService->deliverPendingNotifications();
            $this->info('Successfully processed pending notifications.');
        } catch (\Exception $e) {
            $this->error("Error processing notifications: {$e->getMessage()}");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
