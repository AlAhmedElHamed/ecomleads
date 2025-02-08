# Email Service Configuration Guide

## SMTP Configuration

### 1. Environment Setup
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Mail Configuration
```php
// config/mail.php
return [
    'default' => env('MAIL_MAILER', 'smtp'),
    
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'smtp.mailgun.org'),
            'port' => env('MAIL_PORT', 587),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],
        
        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],
    ],
    
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],
];
```

## Email Templates

### 1. Mailable Configuration
```php
// app/Mail/WelcomeEmail.php
class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user
    ) {}

    public function build()
    {
        return $this->subject('Welcome to ' . config('app.name'))
            ->view('emails.welcome')
            ->with([
                'name' => $this->user->name,
                'verificationUrl' => $this->verificationUrl(),
            ]);
    }

    protected function verificationUrl()
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $this->user->id,
                'hash' => sha1($this->user->email),
            ]
        );
    }
}
```

### 2. Email Queue Configuration
```php
// config/queue.php
'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => env('REDIS_QUEUE', 'default'),
        'retry_after' => 90,
        'block_for' => null,
    ],
],

// app/Providers/AppServiceProvider.php
public function boot()
{
    Queue::failing(function (JobFailed $event) {
        if ($event->job instanceof SendQueuedMailable) {
            Log::error('Email Failed', [
                'message' => $event->exception->getMessage(),
                'mailable' => get_class($event->job->getMailable()),
            ]);
        }
    });
}
```

## Email Service Providers

### 1. Mailgun Configuration
```php
// .env
MAILGUN_DOMAIN=your_domain
MAILGUN_SECRET=your_secret
MAILGUN_ENDPOINT=api.mailgun.net

// config/services.php
'mailgun' => [
    'domain' => env('MAILGUN_DOMAIN'),
    'secret' => env('MAILGUN_SECRET'),
    'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    'scheme' => 'https',
],
```

### 2. Amazon SES Configuration
```php
// .env
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
MAIL_MAILER=ses

// config/services.php
'ses' => [
    'key' => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
],
```

## Email Tracking

### 1. Email Events
```php
// app/Events/EmailEvents.php
class EmailSent
{
    public function __construct(
        public string $messageId,
        public string $recipient,
        public string $subject
    ) {}
}

class EmailBounced
{
    public function __construct(
        public string $messageId,
        public string $recipient,
        public string $reason
    ) {}
}
```

### 2. Email Tracking Service
```php
// app/Services/EmailTrackingService.php
class EmailTrackingService
{
    public function trackEmail($messageId, $metadata)
    {
        return EmailLog::create([
            'message_id' => $messageId,
            'recipient' => $metadata['to'],
            'subject' => $metadata['subject'],
            'status' => 'sent',
            'sent_at' => now(),
            'metadata' => $metadata,
        ]);
    }

    public function handleBounce($messageId, $reason)
    {
        $log = EmailLog::where('message_id', $messageId)->first();
        
        if ($log) {
            $log->update([
                'status' => 'bounced',
                'bounced_at' => now(),
                'bounce_reason' => $reason,
            ]);

            event(new EmailBounced($messageId, $log->recipient, $reason));
        }
    }
}
```

## Email Testing

### 1. Test Configuration
```php
// config/mail.php
'mailers' => [
    'array' => [
        'transport' => 'array',
    ],
],

// phpunit.xml
<php>
    <env name="MAIL_MAILER" value="array"/>
</php>
```

### 2. Email Tests
```php
// tests/Feature/Mail/WelcomeEmailTest.php
class WelcomeEmailTest extends TestCase
{
    public function test_welcome_email_contains_verification_url()
    {
        $user = User::factory()->create();
        
        $mailable = new WelcomeEmail($user);
        
        $mailable->assertSeeInHtml($user->name);
        $mailable->assertSeeInHtml('verify');
    }

    public function test_welcome_email_queued_after_registration()
    {
        Queue::fake();
        
        $user = User::factory()->create();
        
        Queue::assertPushed(function (SendQueuedMailable $job) use ($user) {
            return $job->mailable instanceof WelcomeEmail
                && $job->mailable->user->id === $user->id;
        });
    }
}
```

## Error Handling

### 1. Email Exception Handler
```php
// app/Exceptions/EmailException.php
class EmailException extends Exception
{
    public static function deliveryFailed($email, $reason): self
    {
        return new self("Failed to deliver email to {$email}: {$reason}");
    }

    public static function invalidConfiguration(): self
    {
        return new self('Invalid email configuration');
    }
}
```

### 2. Error Monitoring
```php
// app/Services/EmailMonitoringService.php
class EmailMonitoringService
{
    public function checkDeliveryRate(): array
    {
        $period = now()->subDay();
        
        $stats = EmailLog::where('created_at', '>=', $period)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = "bounced" THEN 1 ELSE 0 END) as bounced
            ')
            ->first();
        
        $deliveryRate = ($stats->delivered / $stats->total) * 100;
        
        if ($deliveryRate < 95) {
            Notification::route('slack', config('services.slack.webhook_url'))
                ->notify(new LowEmailDeliveryRate($deliveryRate));
        }
        
        return [
            'total' => $stats->total,
            'delivered' => $stats->delivered,
            'bounced' => $stats->bounced,
            'delivery_rate' => $deliveryRate,
        ];
    }
}
```
