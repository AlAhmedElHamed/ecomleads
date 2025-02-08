<?php

namespace App\Livewire\Auth;

use App\Services\RoleRedirectService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TwoFactorVerify extends Component
{
    public $code = '';
    public $recovery = false;

    protected $rules = [
        'code' => 'required|string|size:6',
    ];

    protected $messages = [
        'code.required' => 'The verification code is required.',
        'code.size' => 'The verification code must be 6 digits.',
    ];

    public function verify()
    {
        if ($this->recovery) {
            $this->rules['code'] = 'required|string|size:8';
            $this->messages['code.size'] = 'Recovery codes are 8 characters long.';
        }

        $this->validate();

        $user = Auth::user();

        if ($this->recovery) {
            if (!$user->recoveryCodes()->where('code', $this->code)->exists()) {
                $this->addError('code', 'Invalid recovery code.');
                return;
            }

            $user->recoveryCodes()->where('code', $this->code)->delete();
        } else {
            if (!$user->validateTwoFactorCode($this->code)) {
                $this->addError('code', 'Invalid verification code.');
                return;
            }
        }

        session(['auth.2fa.verified' => true]);

        $redirectService = app(RoleRedirectService::class);
        return redirect()->intended($redirectService->getRedirectRoute());
    }

    public function useRecoveryCode()
    {
        $this->recovery = true;
        $this->code = '';
        $this->resetValidation();
    }

    public function useAuthenticator()
    {
        $this->recovery = false;
        $this->code = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.auth.two-factor-verify')->layout('layouts.guest');
    }
}
