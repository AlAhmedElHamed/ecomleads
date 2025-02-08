<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin role
        $role = Role::firstOrCreate(['name' => 'admin']);

        // Get first user and assign admin role
        $user = User::first();
        if ($user) {
            $user->assignRole('admin');
        }
    }
}
