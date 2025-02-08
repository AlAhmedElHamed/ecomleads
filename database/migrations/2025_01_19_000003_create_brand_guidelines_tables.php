<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_guidelines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('colors')->nullable();
            $table->json('typography')->nullable();
            $table->json('logo_usage')->nullable();
            $table->json('voice_tone')->nullable();
            $table->json('imagery_style')->nullable();
            $table->json('spacing_rules')->nullable();
            $table->boolean('is_default')->default(false);
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('brand_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type');
            $table->string('category');
            $table->json('usage_guidelines')->nullable();
            $table->foreignId('asset_id')->constrained();
            $table->foreignId('brand_guideline_id')->constrained();
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_assets');
        Schema::dropIfExists('brand_guidelines');
    }
};
