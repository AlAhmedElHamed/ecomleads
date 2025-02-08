# Webhook Integration Guide

## Webhook Setup

### Webhook Model
```php
// app/Models/Webhook.php
class Webhook extends Model
{
    protected $fillable = [
        'url',
        'events',
        'is_active',
        'secret',
    ];

    protected $casts = [
        'events' => 'array',
        'is_active' => 'boolean',
    ];
}
```

### Webhook Event Handling
```php
// app/Events/WebhookEvent.php
class WebhookEvent
{
    public $payload;
    public $event;

    public function __construct($event, $payload)
    {
        $this->event = $event;
        $this->payload = $payload;
    }
}

// app/Listeners/SendWebhookNotification.php
class SendWebhookNotification
{
    public function handle(WebhookEvent $event)
    {
        $webhooks = Webhook::where('is_active', true)
            ->whereJsonContains('events', $event->event)
            ->get();

        foreach ($webhooks as $webhook) {
            dispatch(new SendWebhookJob($webhook, $event));
        }
    }
}
```

### Webhook Job
```php
// app/Jobs/SendWebhookJob.php
class SendWebhookJob implements ShouldQueue
{
    public $webhook;
    public $event;
    public $tries = 3;
    public $backoff = [10, 60, 180];

    public function handle()
    {
        $payload = [
            'event' => $this->event->event,
            'data' => $this->event->payload,
            'timestamp' => now()->timestamp,
        ];

        $signature = hash_hmac('sha256', json_encode($payload), $this->webhook->secret);

        try {
            Http::withHeaders([
                'X-Webhook-Signature' => $signature,
                'Content-Type' => 'application/json',
            ])->post($this->webhook->url, $payload);
        } catch (Exception $e) {
            Log::error('Webhook failed', [
                'webhook_id' => $this->webhook->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
```

## Webhook Events

### Available Events
```php
// config/webhook-events.php
return [
    'lead.created' => [
        'description' => 'When a new lead is created',
        'payload' => [
            'id' => 'Lead ID',
            'email' => 'Lead email',
            'status' => 'Lead status',
            'created_at' => 'Creation timestamp',
        ],
    ],
    'campaign.started' => [
        'description' => 'When a campaign starts',
        'payload' => [
            'id' => 'Campaign ID',
            'name' => 'Campaign name',
            'budget' => 'Campaign budget',
            'start_date' => 'Start timestamp',
        ],
    ],
];
```

## Webhook Security

### Signature Verification
```php
// app/Http/Middleware/VerifyWebhookSignature.php
class VerifyWebhookSignature
{
    public function handle($request, Closure $next)
    {
        $signature = $request->header('X-Webhook-Signature');
        $payload = $request->getContent();
        
        $calculatedSignature = hash_hmac(
            'sha256',
            $payload,
            config('app.webhook_secret')
        );
        
        if (!hash_equals($signature, $calculatedSignature)) {
            abort(403, 'Invalid signature');
        }
        
        return $next($request);
    }
}
```

## Webhook Management

### Controller
```php
// app/Http/Controllers/WebhookController.php
class WebhookController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'events' => 'required|array',
            'events.*' => 'string|in:' . implode(',', config('webhook-events')),
        ]);

        $webhook = Webhook::create([
            'url' => $validated['url'],
            'events' => $validated['events'],
            'secret' => Str::random(32),
        ]);

        return response()->json($webhook, 201);
    }

    public function test(Webhook $webhook)
    {
        dispatch(new SendWebhookJob($webhook, new WebhookEvent(
            'test.event',
            ['message' => 'This is a test event']
        )));

        return response()->json(['message' => 'Test webhook sent']);
    }
}
```

## Error Handling

### Failed Job Handling
```php
// app/Jobs/HandleFailedWebhook.php
class HandleFailedWebhook
{
    public function handle(JobFailed $event)
    {
        if ($event->job instanceof SendWebhookJob) {
            Log::error('Webhook delivery permanently failed', [
                'webhook_id' => $event->job->webhook->id,
                'event' => $event->job->event->event,
                'attempts' => $event->job->attempts(),
            ]);

            Notification::route('mail', config('admin.email'))
                ->notify(new WebhookFailedNotification($event->job));
        }
    }
}
```
