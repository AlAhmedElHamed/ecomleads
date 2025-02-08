<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, migrate any existing role data to the roles relationship
        $users = User::whereNotNull('role')->get();
        foreach ($users as $user) {
            $roleSlug = strtolower($user->role);
            $role = Role::where('slug', $roleSlug)->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }
        }

        // Then remove the role column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable()->after('remember_token');
        });

        // Restore the role data from the roles relationship
        $users = User::with('roles')->get();
        foreach ($users as $user) {
            $role = $user->roles->first();
            if ($role) {
                $user->update(['role' => $role->slug]);
            }
        }
    }
};
