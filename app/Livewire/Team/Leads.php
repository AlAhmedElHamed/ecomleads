<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Leads extends Component
{
    use WithPagination;

    #[Title('Lead Management')]
    public function render()
    {
        return view('livewire.team.leads')
            ->layout('layouts.app');
    }
}
