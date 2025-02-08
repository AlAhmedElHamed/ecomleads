<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_localizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('localized_asset_id')->constrained('assets')->cascadeOnDelete();
            $table->string('language', 2);
            $table->string('locale', 2);
            $table->string('status')->default('active');
            $table->json('metadata')->nullable();
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['asset_id', 'language', 'locale']);
            $table->index(['language', 'locale']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_localizations');
    }
};
