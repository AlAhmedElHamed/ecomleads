<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Budget extends Component
{
    use WithPagination;

    #[Title('Budget & Billing')]
    public function render()
    {
        return view('livewire.team.budget')
            ->layout('layouts.app');
    }
}
