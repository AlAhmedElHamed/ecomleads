<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{
    public function __construct(
        public bool $disabled = false
    ) {}

    public function render()
    {
        return view('components.input');
    }
}
