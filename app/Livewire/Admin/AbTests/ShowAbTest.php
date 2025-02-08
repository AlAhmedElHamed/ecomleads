<?php

namespace App\Livewire\Admin\AbTests;

use Livewire\Component;
use App\Models\AbTest;

class ShowAbTest extends Component
{
    public AbTest $abTest;

    public function mount(AbTest $abTest)
    {
        $this->abTest = $abTest;
    }

    public function render()
    {
        return view('livewire.admin.ab-tests.show-ab-test');
    }
}
