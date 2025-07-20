<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Reports extends Component
{
    use WithPagination;

    #[Title('Reporting Center')]
    public function render()
    {
        return view('livewire.team.reports')
            ->layout('layouts.app');
    }
}
