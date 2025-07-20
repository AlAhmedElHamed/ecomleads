<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Get admin role
        $role = Role::where('name', Role::ADMIN)->first();

        // Get first user and assign admin role
        $user = User::first();
        if ($user && $role) {
            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
