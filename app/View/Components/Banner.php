<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Banner extends Component
{
    public $style = '';
    public $message = '';

    public function __construct($style = 'success', $message = '')
    {
        $this->style = $style;
        $this->message = $message;
    }

    public function render()
    {
        return view('components.banner');
    }
}
