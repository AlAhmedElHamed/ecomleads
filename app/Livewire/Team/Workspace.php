<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Workspace extends Component
{
    use WithPagination;

    #[Title('Team Workspace')]
    public function render()
    {
        return view('livewire.team.workspace')
            ->layout('layouts.app');
    }
}
