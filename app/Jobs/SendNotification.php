<?php

namespace App\Jobs;

use App\Models\NotificationDelivery;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 600]; // Retry after 1 minute, 5 minutes, then 10 minutes

    protected NotificationDelivery $delivery;

    public function __construct(NotificationDelivery $delivery)
    {
        $this->delivery = $delivery;
    }

    public function handle(NotificationService $notificationService)
    {
        $notificationService->deliverNotification($this->delivery);
    }

    public function failed(\Throwable $exception)
    {
        $this->delivery->markAsFailed($exception->getMessage());

        if ($this->delivery->batch_id) {
            $this->delivery->batch->incrementErrorCount();
        }
    }

    public function retryUntil()
    {
        return now()->addHours(24);
    }
}
