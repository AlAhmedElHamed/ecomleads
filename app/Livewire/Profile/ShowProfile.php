<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ShowProfile extends Component
{
    public function render()
    {
        return view('livewire.profile.show-profile', [
            'user' => Auth::user()
        ]);
    }
}
