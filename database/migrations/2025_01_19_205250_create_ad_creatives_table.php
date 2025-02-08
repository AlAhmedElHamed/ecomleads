<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->string('headline');
            $table->text('description');
            $table->string('call_to_action');
            $table->string('image_url')->nullable();
            $table->boolean('is_base')->default(false);
            $table->boolean('is_variant')->default(false);
            $table->foreignId('base_creative_id')->nullable()->constrained('ad_creatives')->onDelete('cascade');
            $table->json('segment_data')->nullable();
            $table->json('brand_guidelines')->nullable();
            $table->json('platform_data')->nullable();
            $table->json('performance_metrics')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_creatives');
    }
};
