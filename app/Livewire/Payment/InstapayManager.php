<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\InstapayTransaction;
use Illuminate\Support\Facades\Auth;

class InstapayManager extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $dateRange = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'dateRange' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = InstapayTransaction::query()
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

        return view('livewire.payment.instapay-manager', [
            'transactions' => $transactions,
            'statuses' => [
                'pending' => 'Pending',
                'processing' => 'Processing',
                'completed' => 'Completed',
                'failed' => 'Failed',
            ],
        ]);
    }
}
