<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('platform_adset_id')->unique();
            $table->string('name');
            $table->string('status')->default('ACTIVE');
            $table->json('targeting');
            $table->decimal('daily_budget', 10, 2)->nullable();
            $table->decimal('lifetime_budget', 10, 2)->nullable();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->decimal('bid_amount', 10, 2)->nullable();
            $table->string('bid_strategy');
            $table->string('billing_event');
            $table->string('optimization_goal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_sets');
    }
};
