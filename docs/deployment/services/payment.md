# Payment Gateway Integration Guide

## Environment Setup
```php
// .env configuration
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
FAWRY_MERCHANT_CODE=your_merchant_code
FAWRY_SECURITY_KEY=your_security_key
VODAFONE_MERCHANT_ID=your_merchant_id
ORANGE_MERCHANT_ID=your_merchant_id
ETISALAT_MERCHANT_ID=your_merchant_id
MEEZA_MERCHANT_ID=your_merchant_id
INSTAPAY_API_KEY=your_api_key

// config/services.php
return [
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],
    'fawry' => [
        'merchant_code' => env('FAWRY_MERCHANT_CODE'),
        'security_key' => env('FAWRY_SECURITY_KEY'),
        'environment' => env('FAWRY_ENVIRONMENT', 'production'),
    ],
    'vodafone_cash' => [
        'merchant_id' => env('VODAFONE_MERCHANT_ID'),
        'environment' => env('VODAFONE_ENVIRONMENT', 'production'),
    ],
    'orange_money' => [
        'merchant_id' => env('ORANGE_MERCHANT_ID'),
        'environment' => env('ORANGE_ENVIRONMENT', 'production'),
    ],
    'etisalat_cash' => [
        'merchant_id' => env('ETISALAT_MERCHANT_ID'),
        'environment' => env('ETISALAT_ENVIRONMENT', 'production'),
    ],
    'meeza' => [
        'merchant_id' => env('MEEZA_MERCHANT_ID'),
        'environment' => env('MEEZA_ENVIRONMENT', 'production'),
    ],
    'instapay' => [
        'api_key' => env('INSTAPAY_API_KEY'),
        'environment' => env('INSTAPAY_ENVIRONMENT', 'production'),
    ],
];
```

## Webhook Configuration
```php
// routes/web.php
Route::post('webhooks/stripe', [WebhookController::class, 'handleStripe']);
Route::post('webhooks/fawry', [WebhookController::class, 'handleFawry']);
Route::post('webhooks/vodafone', [WebhookController::class, 'handleVodafone']);
Route::post('webhooks/orange', [WebhookController::class, 'handleOrange']);
Route::post('webhooks/etisalat', [WebhookController::class, 'handleEtisalat']);
Route::post('webhooks/meeza', [WebhookController::class, 'handleMeeza']);
Route::post('webhooks/instapay', [WebhookController::class, 'handleInstapay']);
```

## Transaction Verification
```php
// app/Services/Payment/TransactionVerificationService.php
public function verify(Transaction $transaction): bool
{
    return match($transaction->gateway) {
        'stripe' => $this->verifyStripe($transaction),
        'fawry' => $this->verifyFawry($transaction),
        'vodafone' => $this->verifyVodafone($transaction),
        'orange' => $this->verifyOrange($transaction),
        'etisalat' => $this->verifyEtisalat($transaction),
        'meeza' => $this->verifyMeeza($transaction),
        'instapay' => $this->verifyInstapay($transaction),
        default => throw new UnsupportedGatewayException(),
    };
}
```

## Fawry Integration

### 1. Account Setup
```bash
1. Register at https://developer.fawry.com
2. Create merchant account
3. Get API credentials from dashboard
```

### 2. Configuration
```php
// .env configuration
FAWRY_MERCHANT_CODE=your_merchant_code
FAWRY_SECURITY_KEY=your_security_key
FAWRY_ENVIRONMENT=production # or staging

// config/services.php
'fawry' => [
    'merchant_code' => env('FAWRY_MERCHANT_CODE'),
    'security_key' => env('FAWRY_SECURITY_KEY'),
    'environment' => env('FAWRY_ENVIRONMENT', 'production'),
    'endpoints' => [
        'production' => 'https://www.atfawry.com',
        'staging' => 'https://atfawry.fawrystaging.com'
    ]
]
```

### 3. Implementation
```php
// app/Services/Payment/FawryService.php
class FawryService
{
    public function createCharge(Order $order): array
    {
        $data = [
            'merchantCode' => config('services.fawry.merchant_code'),
            'merchantRefNum' => $order->reference,
            'customerProfileId' => $order->user_id,
            'customerMobile' => $order->phone,
            'customerEmail' => $order->email,
            'amount' => $order->amount,
            'currencyCode' => 'EGP',
            'language' => app()->getLocale(),
            'chargeItems' => $this->formatItems($order->items),
        ];

        $data['signature'] = $this->generateSignature($data);
        
        return Http::post($this->getEndpoint('/charge'), $data)->json();
    }

    protected function generateSignature(array $data): string
    {
        $signatureString = implode('', [
            $data['merchantCode'],
            $data['merchantRefNum'],
            $data['customerProfileId'],
            $data['amount'],
            config('services.fawry.security_key')
        ]);

        return hash('sha256', $signatureString);
    }
}
```

## Vodafone Cash Integration

### 1. Account Setup
```bash
1. Register for Vodafone Cash Business Account
2. Complete business verification
3. Obtain API credentials
```

### 2. Configuration
```php
// .env configuration
VODAFONE_MERCHANT_ID=your_merchant_id
VODAFONE_API_KEY=your_api_key
VODAFONE_ENVIRONMENT=production

// config/services.php
'vodafone' => [
    'merchant_id' => env('VODAFONE_MERCHANT_ID'),
    'api_key' => env('VODAFONE_API_KEY'),
    'environment' => env('VODAFONE_ENVIRONMENT', 'production'),
    'endpoints' => [
        'production' => 'https://api.vodafone.com.eg',
        'staging' => 'https://api-staging.vodafone.com.eg'
    ]
]
```

### 3. Implementation
```php
// app/Services/Payment/VodafoneService.php
class VodafoneService
{
    public function initiatePayment(Order $order): array
    {
        $data = [
            'merchantId' => config('services.vodafone.merchant_id'),
            'orderId' => $order->reference,
            'amount' => $order->amount,
            'msisdn' => $order->phone,
            'callbackUrl' => route('payment.vodafone.callback'),
            'description' => "Payment for order #{$order->reference}",
        ];

        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken(),
        ])->post($this->getEndpoint('/payment/initiate'), $data)->json();
    }

    protected function generateToken(): string
    {
        $timestamp = now()->timestamp;
        return hash_hmac('sha256', 
            config('services.vodafone.merchant_id') . $timestamp,
            config('services.vodafone.api_key')
        );
    }
}
```

## Bank Transfer Integration

### 1. Configuration
```php
// config/payment.php
'bank_transfer' => [
    'accounts' => [
        'egp' => [
            'bank_name' => 'CIB Egypt',
            'account_name' => 'Your Company Name',
            'account_number' => 'your_account_number',
            'swift_code' => 'CIBEEGCX',
            'iban' => 'EG380010xxxxxxxxxxxxxx',
        ],
    ],
    'verification_required' => true,
    'auto_verification' => false,
]
```

### 2. Implementation
```php
// app/Services/Payment/BankTransferService.php
class BankTransferService
{
    public function generateTransferInstructions(Order $order): array
    {
        $account = config("payment.bank_transfer.accounts.{$order->currency}");
        
        return [
            'reference' => $this->generateReference($order),
            'amount' => $order->amount,
            'currency' => $order->currency,
            'bank_details' => $account,
            'instructions' => $this->formatInstructions($order, $account),
        ];
    }

    public function verifyTransfer(Order $order, array $receipt): bool
    {
        // Store receipt
        $order->receipt()->create([
            'file_path' => $this->storeReceipt($receipt['file']),
            'bank_name' => $receipt['bank_name'],
            'transfer_date' => $receipt['transfer_date'],
            'amount' => $receipt['amount'],
            'reference' => $receipt['reference'],
        ]);

        // Notify admin for verification
        if (!config('payment.bank_transfer.auto_verification')) {
            Notification::route('mail', config('admin.email'))
                ->notify(new BankTransferVerificationNotification($order));
        }

        return true;
    }
}
```

## Wallet System

### 1. Configuration
```php
// config/wallet.php
return [
    'features' => [
        'auto_recharge' => true,
        'multi_currency' => true,
        'low_balance_alerts' => true,
    ],
    'security' => [
        'require_2fa' => [
            'enabled' => true,
            'threshold' => 1000, // Amount that triggers 2FA
        ],
        'transaction_limits' => [
            'daily' => 5000,
            'single' => 2000,
        ],
    ],
    'notifications' => [
        'low_balance_threshold' => 100,
        'channels' => ['mail', 'sms'],
    ],
];
```

### 2. Implementation
```php
// app/Services/Payment/WalletService.php
class WalletService
{
    public function processTransaction(User $user, float $amount, string $currency)
    {
        DB::transaction(function () use ($user, $amount, $currency) {
            // Check balance
            if (!$this->hasEnoughBalance($user, $amount, $currency)) {
                throw new InsufficientBalanceException();
            }

            // Check security
            if ($this->requires2FA($amount)) {
                $this->verify2FA($user);
            }

            // Process transaction
            $transaction = $user->wallet->transactions()->create([
                'amount' => $amount,
                'currency' => $currency,
                'type' => 'debit',
                'status' => 'pending',
            ]);

            try {
                // Execute payment
                $result = $this->executePayment($transaction);
                
                // Update balance
                $user->wallet->update([
                    'balance' => $user->wallet->balance - $amount,
                ]);

                $transaction->update(['status' => 'completed']);

                // Check low balance
                $this->checkLowBalance($user->wallet);
            } catch (Exception $e) {
                $transaction->update(['status' => 'failed']);
                throw $e;
            }
        });
    }

    protected function checkLowBalance(Wallet $wallet)
    {
        $threshold = config('wallet.notifications.low_balance_threshold');
        
        if ($wallet->balance < $threshold) {
            $channels = config('wallet.notifications.channels');
            
            Notification::send(
                $wallet->user,
                new LowBalanceNotification($wallet->balance, $threshold),
                $channels
            );
        }
    }
}
```

## Transaction Management

### 1. Transaction Service
```php
// app/Services/Payment/TransactionService.php
class TransactionService
{
    public function processTransaction(array $data)
    {
        // Validate transaction
        $validator = $this->validateTransaction($data);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Check for fraud
        if ($this->fraudDetector->isSupicious($data)) {
            $this->flagForReview($data);
            throw new SuspiciousTransactionException();
        }

        // Process payment
        try {
            $result = $this->paymentProcessor->process($data);
            
            // Record transaction
            $transaction = Transaction::create([
                'reference' => Str::uuid(),
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'status' => $result['status'],
                'gateway' => $data['gateway'],
                'metadata' => $result,
            ]);

            // Send notifications
            event(new TransactionProcessed($transaction));

            return $transaction;
        } catch (Exception $e) {
            $this->handleError($e, $data);
            throw $e;
        }
    }

    protected function validateTransaction(array $data)
    {
        return Validator::make($data, [
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'gateway' => 'required|string|in:fawry,vodafone,bank_transfer',
            'customer_id' => 'required|exists:customers,id',
        ]);
    }

    protected function handleError(Exception $e, array $data)
    {
        Log::error('Transaction Failed', [
            'error' => $e->getMessage(),
            'data' => $data,
        ]);

        // Record failed attempt
        FailedTransaction::create([
            'error' => $e->getMessage(),
            'data' => $data,
            'attempt' => 1,
        ]);

        // Notify admin if critical
        if ($this->isCriticalError($e)) {
            Notification::route('slack', config('services.slack.webhook_url'))
                ->notify(new CriticalTransactionFailure($data, $e));
        }
    }
}
```

### 2. Monitoring Configuration
```php
// config/monitoring.php
return [
    'transactions' => [
        'metrics' => [
            'success_rate' => true,
            'average_time' => true,
            'error_rate' => true,
            'volume' => true,
        ],
        'alerts' => [
            'error_threshold' => 0.05, // 5% error rate
            'latency_threshold' => 2000, // 2 seconds
        ],
        'reporting' => [
            'daily_summary' => true,
            'weekly_analytics' => true,
            'monthly_statements' => true,
        ],
    ],
];
```

## Payment Webhook Handling

### 1. Webhook Security
```php
// app/Http/Middleware/VerifyPaymentWebhook.php
class VerifyPaymentWebhook
{
    public function handle($request, Closure $next, $gateway)
    {
        switch ($gateway) {
            case 'fawry':
                $this->verifyFawryWebhook($request);
                break;
            case 'vodafone':
                $this->verifyVodafoneWebhook($request);
                break;
        }

        return $next($request);
    }

    protected function verifyFawryWebhook(Request $request)
    {
        $signature = hash('sha256', 
            $request->merchantCode .
            $request->merchantRefNum .
            $request->paymentMethod .
            $request->amount .
            $request->paymentStatus .
            config('services.fawry.security_key')
        );

        if ($signature !== $request->signature) {
            abort(403, 'Invalid signature');
        }
    }
}
```

### 2. Payment Processing
```php
// app/Services/Payment/PaymentProcessor.php
class PaymentProcessor
{
    public function processPayment(Order $order, array $paymentData): void
    {
        DB::transaction(function () use ($order, $paymentData) {
            // Update order status
            $order->update([
                'payment_status' => $paymentData['status'],
                'paid_at' => $paymentData['status'] === 'paid' ? now() : null,
            ]);

            // Create payment record
            $order->payments()->create([
                'gateway' => $paymentData['gateway'],
                'amount' => $paymentData['amount'],
                'currency' => $paymentData['currency'],
                'transaction_id' => $paymentData['transaction_id'],
                'status' => $paymentData['status'],
                'payload' => $paymentData,
            ]);

            // Handle successful payment
            if ($paymentData['status'] === 'paid') {
                event(new PaymentSuccessful($order));
            }
        });
    }
}
```

## Error Handling

### 1. Payment Exceptions
```php
// app/Exceptions/PaymentException.php
class PaymentException extends Exception
{
    public static function gatewayError($message, $code = null): self
    {
        Log::error('Payment Gateway Error', [
            'message' => $message,
            'code' => $code,
        ]);

        return new self($message, $code ?? 0);
    }

    public static function invalidAmount($amount): self
    {
        return new self("Invalid payment amount: {$amount}");
    }
}
```

### 2. Error Logging
```php
// app/Services/Payment/ErrorLogger.php
class ErrorLogger
{
    public function logPaymentError($gateway, $error, $context = []): void
    {
        Log::error("Payment Error: {$gateway}", [
            'error' => $error->getMessage(),
            'code' => $error->getCode(),
            'context' => $context,
            'trace' => $error->getTraceAsString(),
        ]);

        if ($this->isCriticalError($error)) {
            Notification::route('mail', config('admin.email'))
                ->notify(new PaymentErrorNotification($gateway, $error, $context));
        }
    }
}
