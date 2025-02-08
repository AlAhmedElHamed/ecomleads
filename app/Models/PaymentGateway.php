<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGateway extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'provider',
        'is_active',
        'config',
        'supported_currencies',
        'min_amount',
        'max_amount',
        'transaction_fee',
        'percentage_fee',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'encrypted:array',
        'supported_currencies' => 'array',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'transaction_fee' => 'decimal:2',
        'percentage_fee' => 'decimal:4',
        'metadata' => 'array',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getConfigValue(string $key)
    {
        return data_get($this->config, $key);
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->hasValidConfig();
    }

    public function hasValidConfig(): bool
    {
        $requiredConfig = $this->getRequiredConfig();
        
        foreach ($requiredConfig as $key) {
            if (empty($this->getConfigValue($key))) {
                return false;
            }
        }

        return true;
    }

    public function getRequiredConfig(): array
    {
        return match($this->provider) {
            'fawry' => [
                'merchant_code',
                'security_key',
                'sandbox_mode',
            ],
            'vodafone_cash' => [
                'merchant_id',
                'api_key',
                'wallet_number',
                'sandbox_mode',
            ],
            'orange_money' => [
                'merchant_id',
                'api_key',
                'wallet_number',
                'sandbox_mode',
            ],
            'etisalat_cash' => [
                'merchant_id',
                'api_key',
                'wallet_number',
                'sandbox_mode',
            ],
            'meeza' => [
                'terminal_id',
                'merchant_id',
                'secret_key',
                'sandbox_mode',
            ],
            'bank_transfer' => [
                'bank_name',
                'account_number',
                'swift_code',
                'iban',
            ],
            default => [],
        };
    }

    public function calculateFees(float $amount): array
    {
        $transactionFee = $this->transaction_fee;
        $percentageFee = ($amount * $this->percentage_fee) / 100;
        $totalFees = $transactionFee + $percentageFee;

        return [
            'transaction_fee' => $transactionFee,
            'percentage_fee' => $percentageFee,
            'total_fees' => $totalFees,
            'total_amount' => $amount + $totalFees,
        ];
    }

    public function supportsRefund(): bool
    {
        return in_array($this->provider, ['fawry', 'meeza']);
    }

    public function supportsPartialRefund(): bool
    {
        return in_array($this->provider, ['meeza']);
    }

    public function getWebhookUrl(): string
    {
        return route("webhooks.{$this->provider}");
    }
}
