<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class CreateUser extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $role = '';
    public $company_name = '';
    public $position = '';
    public $industry = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'role' => 'required|exists:roles,name',
        'company_name' => 'nullable|string|max:255',
        'position' => 'nullable|string|max:255',
        'industry' => 'nullable|string|max:255',
    ];

    public function save()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'profile' => [
                'company_name' => $this->company_name,
                'position' => $this->position,
                'industry' => $this->industry,
            ],
        ]);

        $user->assignRole($this->role);

        session()->flash('message', 'User created successfully.');
        return redirect()->route('admin.users.index');
    }

    public function getRolesProperty()
    {
        return Role::all();
    }

    public function render()
    {
        return view('livewire.admin.users.create-user', [
            'roles' => $this->roles,
        ]);
    }
}
