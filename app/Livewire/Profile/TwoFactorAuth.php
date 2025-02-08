<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use App\Services\TwoFactorAuthService;
use Illuminate\Validation\ValidationException;

class TwoFactorAuth extends Component
{
    public $showingQrCode = false;
    public $showingRecoveryCodes = false;
    public $showingConfirmation = false;
    public $showingDisableForm = false;
    public $code = '';
    public $qrCode;
    public $secret;
    public $recoveryCodes;

    protected $rules = [
        'code' => ['required', 'string', 'size:6'],
    ];

    public function mount(TwoFactorAuthService $twoFactorAuth)
    {
        if ($twoFactorAuth->isEnabled(auth()->user())) {
            $this->showingQrCode = false;
            $this->showingRecoveryCodes = false;
        }
    }

    public function enableTwoFactorAuth(TwoFactorAuthService $twoFactorAuth)
    {
        $data = $twoFactorAuth->enable(auth()->user());
        
        $this->secret = $data['secret'];
        $this->qrCode = $data['qr_code'];
        $this->recoveryCodes = $data['recovery_codes'];
        
        $this->showingQrCode = true;
        $this->showingRecoveryCodes = true;
    }

    public function confirmTwoFactorAuth(TwoFactorAuthService $twoFactorAuth)
    {
        try {
            $this->validate();

            if (!$twoFactorAuth->verify(auth()->user(), $this->code)) {
                throw ValidationException::withMessages([
                    'code' => __('The provided two factor authentication code was invalid.'),
                ]);
            }

            $twoFactorAuth->confirm(auth()->user());

            $this->showingQrCode = false;
            $this->showingRecoveryCodes = false;
            $this->code = '';

            $this->dispatch('two-factor-auth-enabled');
        } catch (ValidationException $e) {
            $this->addError('code', $e->getMessage());
        }
    }

    public function disableTwoFactorAuth(TwoFactorAuthService $twoFactorAuth)
    {
        try {
            $this->validate();

            if (!$twoFactorAuth->verify(auth()->user(), $this->code)) {
                throw ValidationException::withMessages([
                    'code' => __('The provided two factor authentication code was invalid.'),
                ]);
            }

            $twoFactorAuth->disable(auth()->user());

            $this->showingDisableForm = false;
            $this->code = '';

            $this->dispatch('two-factor-auth-disabled');
        } catch (ValidationException $e) {
            $this->addError('code', $e->getMessage());
        }
    }

    public function regenerateRecoveryCodes(TwoFactorAuthService $twoFactorAuth)
    {
        try {
            $this->validate();

            if (!$twoFactorAuth->verify(auth()->user(), $this->code)) {
                throw ValidationException::withMessages([
                    'code' => __('The provided two factor authentication code was invalid.'),
                ]);
            }

            $this->recoveryCodes = $twoFactorAuth->generateRecoveryCodes(auth()->user());
            $this->showingRecoveryCodes = true;
            $this->code = '';

            $this->dispatch('recovery-codes-regenerated');
        } catch (ValidationException $e) {
            $this->addError('code', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.profile.two-factor-auth', [
            'enabled' => auth()->user()->has2FAEnabled(),
        ]);
    }
}
