<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('localization_id')->nullable()->constrained('asset_localizations')->onDelete('cascade');
            $table->integer('version_number');
            $table->string('file_path');
            $table->json('metadata')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->string('status')->default('active');
            $table->json('changes')->nullable();
            $table->timestamps();

            $table->unique(['asset_id', 'localization_id', 'version_number']);
            $table->index(['asset_id', 'localization_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_versions');
    }
};
