<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_brand_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('brand_asset_id')->constrained()->cascadeOnDelete();
            $table->string('platform')->nullable(); // facebook, instagram, tiktok, etc.
            $table->string('status')->default('active');
            $table->timestamps();

            $table->unique(['campaign_id', 'brand_asset_id', 'platform']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_brand_assets');
    }
};
