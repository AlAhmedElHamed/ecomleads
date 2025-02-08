<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            if (!Schema::hasColumn('teams', 'owner_id')) {
                $table->foreignId('owner_id')->after('description')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('teams', 'settings')) {
                $table->json('settings')->after('owner_id')->nullable();
            }
            if (!Schema::hasColumn('teams', 'status')) {
                $table->enum('status', ['active', 'inactive'])->after('settings')->default('active');
            }
            if (!Schema::hasColumn('teams', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        if (!Schema::hasTable('team_members')) {
            Schema::create('team_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('team_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('role')->default('member');
                $table->json('permissions')->nullable();
                $table->timestamps();

                $table->unique(['team_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn(['owner_id', 'settings', 'status', 'deleted_at']);
        });

        Schema::dropIfExists('team_members');
    }
};
