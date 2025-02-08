<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EditUser extends Component
{
    public User $user;
    public $name;
    public $email;
    public $password;
    public $role;
    public $company_name;
    public $position;
    public $industry;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()?->name;
        $this->company_name = $user->profile['company_name'] ?? '';
        $this->position = $user->profile['position'] ?? '';
        $this->industry = $user->profile['industry'] ?? '';
    }

    public function getRules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|exists:roles,name',
            'company_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
        ];
    }

    public function save()
    {
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'profile' => [
                'company_name' => $this->company_name,
                'position' => $this->position,
                'industry' => $this->industry,
            ],
        ]);

        if ($this->password) {
            $this->user->update([
                'password' => Hash::make($this->password),
            ]);
        }

        // Update role if changed
        if ($this->role !== $this->user->roles->first()?->name) {
            $this->user->roles()->sync([Role::where('name', $this->role)->first()->id]);
        }

        session()->flash('message', 'User updated successfully.');
        return redirect()->route('admin.users.index');
    }

    public function getRolesProperty()
    {
        return Role::all();
    }

    public function render()
    {
        return view('livewire.admin.users.edit-user', [
            'roles' => $this->roles,
        ]);
    }
}
