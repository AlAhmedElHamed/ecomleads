<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentVerification extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_id',
        'status',
        'verification_type',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'risk_score',
        'verification_data',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'verification_data' => 'encrypted:array',
        'metadata' => 'array',
        'risk_score' => 'float',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function requiresManualReview(): bool
    {
        return $this->risk_score >= 0.7; // High risk threshold
    }

    public function approve(User $user, array $data = []): bool
    {
        return $this->update([
            'status' => 'approved',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'verification_data' => array_merge($this->verification_data ?? [], $data),
        ]);
    }

    public function reject(User $user, string $reason, array $data = []): bool
    {
        return $this->update([
            'status' => 'rejected',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'rejection_reason' => $reason,
            'verification_data' => array_merge($this->verification_data ?? [], $data),
        ]);
    }

    public function calculateRiskScore(): float
    {
        $score = 0;
        $factors = [
            'amount' => 0.3,
            'history' => 0.2,
            'location' => 0.15,
            'frequency' => 0.2,
            'pattern' => 0.15,
        ];

        // Amount factor
        $amount = $this->transaction->amount;
        if ($amount > 50000) {
            $score += $factors['amount'];
        } elseif ($amount > 10000) {
            $score += $factors['amount'] * 0.7;
        } elseif ($amount > 5000) {
            $score += $factors['amount'] * 0.4;
        }

        // Transaction history factor
        $userTransactions = $this->transaction->wallet->transactions()
            ->where('status', 'completed')
            ->count();
        
        if ($userTransactions === 0) {
            $score += $factors['history'];
        } elseif ($userTransactions < 5) {
            $score += $factors['history'] * 0.7;
        } elseif ($userTransactions < 10) {
            $score += $factors['history'] * 0.4;
        }

        // Transaction frequency factor
        $recentTransactions = $this->transaction->wallet->transactions()
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($recentTransactions > 5) {
            $score += $factors['frequency'];
        } elseif ($recentTransactions > 3) {
            $score += $factors['frequency'] * 0.7;
        }

        // Unusual pattern factor
        $averageAmount = $this->transaction->wallet->transactions()
            ->where('status', 'completed')
            ->avg('amount') ?? 0;

        if ($amount > ($averageAmount * 3)) {
            $score += $factors['pattern'];
        } elseif ($amount > ($averageAmount * 2)) {
            $score += $factors['pattern'] * 0.7;
        }

        return round($score, 2);
    }
}
