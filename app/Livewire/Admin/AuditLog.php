<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog as AuditLogModel;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AuditLog extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public $search = '';
    public $dateRange = '';
    public $eventType = '';
    public $userId = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'dateRange' => ['except' => ''],
        'eventType' => ['except' => ''],
        'userId' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = AuditLogModel::with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('event', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($query) {
                            $query->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->dateRange, function ($query) {
                if ($this->dateRange === 'today') {
                    $query->whereDate('created_at', today());
                } elseif ($this->dateRange === 'week') {
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($this->dateRange === 'month') {
                    $query->whereMonth('created_at', now()->month);
                }
            })
            ->when($this->eventType, function ($query) {
                $query->where('event', $this->eventType);
            })
            ->when($this->userId, function ($query) {
                $query->where('user_id', $this->userId);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.audit-log', [
            'logs' => $query
        ]);
    }
}
