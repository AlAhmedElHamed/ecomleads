<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Modal extends Component
{
    public function __construct(
        public ?string $id = null,
        public ?string $maxWidth = null,
        public bool $show = false
    ) {}

    public function render()
    {
        return view('components.modal');
    }
}
