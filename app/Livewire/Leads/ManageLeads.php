<?php

namespace App\Livewire\Leads;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Lead;

class ManageLeads extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.leads.manage-leads', [
            'leads' => Lead::latest()->paginate(10)
        ]);
    }
}
