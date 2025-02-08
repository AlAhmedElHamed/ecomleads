<?php

namespace App\Livewire;

use Livewire\Component;

class DialogModal extends Component
{
    public $show = false;
    public $maxWidth = null;

    protected $listeners = ['showModal' => 'show'];

    public function mount()
    {
        $this->show = false;
    }

    public function show()
    {
        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
        $this->dispatch('modalClosed');
    }

    public function render()
    {
        return view('components.dialog-modal');
    }
}
