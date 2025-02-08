<?php

namespace App\Livewire\Admin\Teams;

use App\Models\Team;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CreateTeam extends Component
{
    use AuthorizesRequests;

    public $name = '';
    public $description = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:teams',
        'description' => 'nullable|string|max:1000',
    ];

    public function save()
    {
        $this->validate();

        $team = Team::create([
            'name' => $this->name,
            'description' => $this->description,
            'owner_id' => auth()->id(),
            'slug' => Str::slug($this->name),
        ]);

        session()->flash('success', 'Team created successfully.');

        return redirect()->route('admin.teams.show', $team);
    }

    public function render()
    {
        return view('livewire.admin.teams.create-team');
    }
}
