<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class Billing extends Component
{
    public $team;
    public $subscription;
    public $showUpdateBillingForm = false;
    public $showCancelSubscriptionModal = false;
    public $showResumeSubscriptionModal = false;

    protected $listeners = [
        'billingUpdated' => '$refresh',
        'subscriptionCancelled' => '$refresh',
        'subscriptionResumed' => '$refresh'
    ];

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;
        $this->subscription = $this->team->subscription()->first();

        if (!Auth::user()->hasRole('team-owner') && !Auth::user()->hasPermissionTo('manage_billing')) {
            abort(403);
        }
    }

    public function updateBillingInfo()
    {
        if (!Auth::user()->hasRole('team-owner') && !Auth::user()->hasPermissionTo('manage_billing')) {
            abort(403);
        }

        $this->showUpdateBillingForm = true;
    }

    public function cancelSubscription()
    {
        if (!Auth::user()->hasRole('team-owner') && !Auth::user()->hasPermissionTo('manage_billing')) {
            abort(403);
        }

        if ($this->subscription) {
            $this->subscription->update(['ends_at' => now()->addDays(30)]);
            $this->dispatch('subscriptionCancelled');
        }

        $this->showCancelSubscriptionModal = false;
    }

    public function resumeSubscription()
    {
        if (!Auth::user()->hasRole('team-owner') && !Auth::user()->hasPermissionTo('manage_billing')) {
            abort(403);
        }

        if ($this->subscription) {
            $this->subscription->update(['ends_at' => null]);
            $this->dispatch('subscriptionResumed');
        }

        $this->showResumeSubscriptionModal = false;
    }

    public function render()
    {
        return view('livewire.team.billing', [
            'defaultPaymentMethod' => $this->team->defaultPaymentMethod(),
            'paymentMethods' => $this->team->paymentMethods,
            'invoices' => $this->team->invoices()->latest()->take(10)->get(),
        ])->layout('layouts.app');
    }
}
