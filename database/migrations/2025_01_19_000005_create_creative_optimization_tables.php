<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creative_optimizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->string('optimization_type');
            $table->json('target_metrics');
            $table->json('rules')->nullable();
            $table->json('schedule');
            $table->json('metadata')->nullable();
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'optimization_type']);
        });

        Schema::create('creative_variants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->string('variant_type');
            $table->json('content');
            $table->json('variables')->nullable();
            $table->json('conditions')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('creative_optimization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained();
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'variant_type']);
        });

        Schema::create('variant_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creative_variant_id')->constrained()->cascadeOnDelete();
            $table->string('metric_type');
            $table->decimal('value', 15, 4);
            $table->timestamp('start_date')->useCurrent();
            $table->timestamp('end_date')->useCurrent();
            $table->string('source');
            $table->json('metadata')->nullable();
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['metric_type', 'start_date', 'end_date']);
        });

        Schema::create('optimization_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained();
            $table->timestamp('date');
            $table->string('type');
            $table->json('results');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('optimization_results');
        Schema::dropIfExists('variant_metrics');
        Schema::dropIfExists('creative_variants');
        Schema::dropIfExists('creative_optimizations');
    }
};
