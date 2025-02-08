<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('report_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->string('category');
            $table->text('description')->nullable();
            $table->json('fields');
            $table->json('filters')->nullable();
            $table->json('sorting')->nullable();
            $table->json('grouping')->nullable();
            $table->json('calculations')->nullable();
            $table->json('visualization')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'category']);
        });

        Schema::create('report_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('frequency');
            $table->json('schedule_config');
            $table->json('delivery_config');
            $table->json('filter_values')->nullable();
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['team_id', 'is_active']);
        });

        Schema::create('report_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('report_schedule_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('status');
            $table->string('format');
            $table->json('filter_values')->nullable();
            $table->json('metadata')->nullable();
            $table->string('file_path')->nullable();
            $table->integer('row_count')->nullable();
            $table->string('error')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['team_id', 'status']);
            $table->index('started_at');
        });

        Schema::create('report_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->json('filter_values')->nullable();
            $table->json('data');
            $table->json('metadata')->nullable();
            $table->timestamp('captured_at');
            $table->timestamps();

            $table->index(['team_id', 'captured_at']);
        });

        Schema::create('report_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name')->nullable();
            $table->json('filter_values')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['report_template_id', 'user_id', 'team_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('report_favorites');
        Schema::dropIfExists('report_snapshots');
        Schema::dropIfExists('report_exports');
        Schema::dropIfExists('report_schedules');
        Schema::dropIfExists('report_templates');
    }
};
