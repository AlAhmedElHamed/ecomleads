<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old tables in reverse order of dependencies
        Schema::dropIfExists('ab_test_events');
        Schema::dropIfExists('ab_test_segments');
        Schema::dropIfExists('ab_test_results');
        Schema::dropIfExists('ab_test_conversions');
        Schema::dropIfExists('ab_test_variants');
        Schema::dropIfExists('ab_tests');

        // Create new tables
        Schema::create('ab_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // campaign, landing_page, ad_creative, etc.
            $table->json('config');
            $table->json('metrics');
            $table->string('control_variant');
            $table->string('test_variant');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->string('status')->default('draft'); // draft, running, paused, completed
            $table->string('winner')->nullable(); // A or B
            $table->float('confidence_level')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ab_test_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ab_test_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // A or B
            $table->json('content');
            $table->json('metrics')->nullable();
            $table->integer('impressions')->default(0);
            $table->integer('conversions')->default(0);
            $table->decimal('conversion_rate', 5, 2)->default(0);
            $table->decimal('revenue', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('ab_test_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ab_test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('ab_test_variants')->cascadeOnDelete();
            $table->string('event_type'); // impression, conversion, revenue
            $table->json('metadata')->nullable();
            $table->decimal('value', 10, 2)->default(0);
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        // Drop tables in reverse order of dependencies
        Schema::dropIfExists('ab_test_events');
        Schema::dropIfExists('ab_test_variants');
        Schema::dropIfExists('ab_tests');
    }
};
