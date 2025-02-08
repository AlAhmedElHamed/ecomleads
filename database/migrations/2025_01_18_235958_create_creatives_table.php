<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ad_set_id')->constrained()->cascadeOnDelete();
            $table->string('platform_creative_id')->nullable();
            $table->string('name');
            $table->string('type'); // image, video, carousel
            $table->string('status')->default('draft');
            $table->string('headline');
            $table->text('description');
            $table->string('call_to_action');
            $table->string('media_url');
            $table->string('thumbnail_url')->nullable();
            $table->string('destination_url');
            $table->string('tracking_url')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creatives');
    }
};
