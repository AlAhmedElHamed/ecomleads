<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class RefundManager extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $dateRange = '';
    public $transactionId = null;
    public $refundAmount = 0;
    public $refundReason = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'dateRange' => ['except' => ''],
    ];

    public function mount($transactionId = null)
    {
        $this->transactionId = $transactionId;
        if ($transactionId) {
            $transaction = Transaction::findOrFail($transactionId);
            $this->refundAmount = $transaction->amount;
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function processRefund()
    {
        $this->validate([
            'refundAmount' => 'required|numeric|min:0',
            'refundReason' => 'required|string|min:10',
        ]);

        $transaction = Transaction::findOrFail($this->transactionId);

        // Here you would integrate with your payment provider to process the refund
        // This is just a placeholder implementation
        try {
            $transaction->update([
                'refunded_amount' => $this->refundAmount,
                'refund_reason' => $this->refundReason,
                'refunded_at' => now(),
                'status' => 'refunded',
            ]);

            session()->flash('message', 'Refund processed successfully.');
            return redirect()->route('payment.refunds');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to process refund: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $query = Transaction::query()
            ->where('team_id', Auth::user()->currentTeam->id)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('transaction_id', 'like', '%'.$this->search.'%')
                        ->orWhere('customer_email', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->dateRange, function ($query) {
                // Parse date range and add where clauses
                // This is just a placeholder - implement according to your date range format
            });

        $transactions = $query->latest()->paginate(10);

        return view('livewire.payment.refund-manager', [
            'transactions' => $transactions,
            'transaction' => $this->transactionId ? Transaction::find($this->transactionId) : null,
            'statuses' => [
                'completed' => 'Completed',
                'pending' => 'Pending',
                'failed' => 'Failed',
                'refunded' => 'Refunded',
            ],
        ]);
    }
}
