<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Heroicon extends Component
{
    public $name;
    public $variant;
    public $class;

    public function __construct($name, $variant = 'outline', $class = '')
    {
        $this->name = $name;
        $this->variant = $variant;
        $this->class = $class;
    }

    public function render()
    {
        $prefix = $this->variant === 'solid' ? 's' : 'o';
        return view("vendor.blade-heroicons.{$prefix}-{$this->name}");
    }
}
