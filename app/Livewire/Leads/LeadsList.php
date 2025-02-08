<?php

namespace App\Livewire\Leads;

use Livewire\Component;
use App\Models\Lead;
use Livewire\WithPagination;

class LeadsList extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.leads.leads-list', [
            'leads' => Lead::latest()->paginate(10)
        ]);
    }
}
