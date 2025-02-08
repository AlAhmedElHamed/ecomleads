<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference',
        'payment_gateway_id',
        'wallet_id',
        'amount',
        'currency',
        'fees',
        'status',
        'type',
        'provider_reference',
        'provider_response',
        'metadata',
        'team_id',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fees' => 'array',
        'provider_response' => 'array',
        'metadata' => 'array',
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Transaction::class, 'parent_transaction_id')
            ->where('type', 'refund');
    }

    public function parentTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'parent_transaction_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function isRefundable(): bool
    {
        if (!$this->isCompleted()) {
            return false;
        }

        if ($this->type !== 'payment') {
            return false;
        }

        if (!$this->paymentGateway->supportsRefund()) {
            return false;
        }

        $refundedAmount = $this->refunds()
            ->where('status', 'completed')
            ->sum('amount');

        return $refundedAmount < $this->amount;
    }

    public function getRefundableAmount(): float
    {
        if (!$this->isRefundable()) {
            return 0;
        }

        $refundedAmount = $this->refunds()
            ->where('status', 'completed')
            ->sum('amount');

        return $this->amount - $refundedAmount;
    }

    public function getTotalAmount(): float
    {
        return $this->amount + ($this->fees['total_fees'] ?? 0);
    }

    public function markAsCompleted(array $providerResponse = []): bool
    {
        return $this->update([
            'status' => 'completed',
            'provider_response' => array_merge(
                $this->provider_response ?? [],
                $providerResponse
            ),
        ]);
    }

    public function markAsFailed(array $providerResponse = []): bool
    {
        return $this->update([
            'status' => 'failed',
            'provider_response' => array_merge(
                $this->provider_response ?? [],
                $providerResponse
            ),
        ]);
    }

    public function markAsRefunded(array $providerResponse = []): bool
    {
        return $this->update([
            'status' => 'refunded',
            'provider_response' => array_merge(
                $this->provider_response ?? [],
                $providerResponse
            ),
        ]);
    }
}
