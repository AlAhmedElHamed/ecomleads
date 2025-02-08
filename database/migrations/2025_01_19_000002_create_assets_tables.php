<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('asset_folders')) {
            Schema::create('asset_folders', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->foreignId('parent_id')->nullable()->constrained('asset_folders')->nullOnDelete();
                $table->foreignId('team_id')->constrained();
                $table->foreignId('created_by')->constrained('users');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('assets')) {
            Schema::create('assets', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type');
                $table->string('mime_type');
                $table->unsignedBigInteger('size');
                $table->string('path');
                $table->string('disk');
                $table->json('metadata')->nullable();
                $table->nullableMorphs('assetable', 'assets_assetable_type_assetable_id_index');
                $table->foreignId('team_id')->constrained();
                $table->foreignId('created_by')->constrained('users');
                $table->foreignId('folder_id')->nullable()->constrained('asset_folders')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->index('type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
        Schema::dropIfExists('asset_folders');
    }
};
