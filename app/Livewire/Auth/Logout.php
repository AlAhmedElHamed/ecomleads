<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Logout extends Component
{
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function render()
    {
        return <<<'blade'
            <div class="mt-3">
                <button wire:click="logout" class="w-full rounded-md bg-gray-700 px-3 py-2 text-sm font-medium text-white hover:bg-gray-600">
                    {{ __('Logout') }}
                </button>
            </div>
        blade;
    }
}
