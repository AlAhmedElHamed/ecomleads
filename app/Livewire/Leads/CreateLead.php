<?php

namespace App\Livewire\Leads;

use Livewire\Component;
use App\Models\Lead;

class CreateLead extends Component
{
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $company;
    public $source;
    public $status = 'new';

    protected $rules = [
        'first_name' => 'required|min:2',
        'last_name' => 'required|min:2',
        'email' => 'required|email|unique:leads',
        'phone' => 'nullable|string',
        'company' => 'nullable|string',
        'source' => 'required|string',
        'status' => 'required|string'
    ];

    public function save()
    {
        $this->validate();

        Lead::create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'source' => $this->source,
            'status' => $this->status
        ]);

        session()->flash('message', 'Lead successfully created.');
        return redirect()->route('leads.index');
    }

    public function render()
    {
        return view('livewire.leads.create-lead');
    }
}
