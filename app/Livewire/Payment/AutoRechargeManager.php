<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use App\Models\AutoRecharge;
use Illuminate\Support\Facades\Auth;

class AutoRechargeManager extends Component
{
    public $enabled = false;
    public $threshold = 100;
    public $rechargeAmount = 500;
    public $paymentMethod = null;

    public function mount()
    {
        $autoRecharge = Auth::user()->currentTeam->autoRecharge;
        
        if ($autoRecharge) {
            $this->enabled = true;
            $this->threshold = $autoRecharge->threshold;
            $this->rechargeAmount = $autoRecharge->recharge_amount;
            $this->paymentMethod = $autoRecharge->payment_method;
        }
    }

    public function save()
    {
        if ($this->enabled) {
            $this->validate([
                'threshold' => 'required|numeric|min:10',
                'rechargeAmount' => 'required|numeric|min:100',
                'paymentMethod' => 'required|string',
            ]);

            Auth::user()->currentTeam->autoRecharge()->updateOrCreate(
                [],
                [
                    'threshold' => $this->threshold,
                    'recharge_amount' => $this->rechargeAmount,
                    'payment_method' => $this->paymentMethod,
                    'enabled' => true,
                ]
            );

            session()->flash('message', 'Auto-recharge settings saved successfully.');
        } else {
            Auth::user()->currentTeam->autoRecharge()->update(['enabled' => false]);
            session()->flash('message', 'Auto-recharge disabled successfully.');
        }
    }

    public function render()
    {
        return view('livewire.payment.auto-recharge-manager', [
            'paymentMethods' => Auth::user()->currentTeam->paymentMethods()->get(),
        ]);
    }
}
