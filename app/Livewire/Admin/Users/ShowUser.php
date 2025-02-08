<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class ShowUser extends Component
{
    public User $user;

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function render()
    {
        return view('livewire.admin.users.show-user', [
            'user' => $this->user,
            'roles' => $this->user->roles,
        ]);
    }
}
