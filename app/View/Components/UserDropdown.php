<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserDropdown extends Component
{
    public function __construct()
    {
        //
    }

    public function render()
    {
        return view('components.user-dropdown', [
            'user' => auth()->user()
        ]);
    }
}
