<?php

namespace App\Livewire\Admin\Teams;

use App\Models\Team;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EditTeam extends Component
{
    use AuthorizesRequests;

    public Team $team;
    public $name;
    public $description;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:teams,name,' . $this->team->id,
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function mount(Team $team)
    {
        $this->authorize('update', $team);
        
        $this->team = $team;
        $this->name = $team->name;
        $this->description = $team->description;
    }

    public function save()
    {
        $this->validate();

        $this->team->update([
            'name' => $this->name,
            'description' => $this->description,
            'slug' => Str::slug($this->name),
        ]);

        session()->flash('success', 'Team updated successfully.');

        return redirect()->route('admin.teams.show', $this->team);
    }

    public function render()
    {
        return view('livewire.admin.teams.edit-team');
    }
}
