<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agent Performance Metrics
        Schema::create('agent_performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->integer('tickets_resolved');
            $table->integer('average_response_time'); // in seconds
            $table->integer('average_resolution_time'); // in seconds
            $table->float('customer_satisfaction_score'); // 0-5 scale
            $table->integer('first_response_time'); // in seconds
            $table->float('quality_score'); // 0-100 scale
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['team_id', 'date']);
            $table->index(['user_id', 'date']);
        });

        // Customer Satisfaction Responses
        Schema::create('customer_satisfaction_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // agent
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->integer('rating'); // 1-5 scale
            $table->text('feedback')->nullable();
            $table->json('survey_responses')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['ticket_id', 'rating']);
            $table->index(['user_id', 'rating']);
        });

        // Quality Assessment Records
        Schema::create('quality_assessment_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assessor_id')->constrained('users')->cascadeOnDelete();
            $table->float('communication_score'); // 0-100
            $table->float('technical_score'); // 0-100
            $table->float('process_adherence_score'); // 0-100
            $table->float('resolution_score'); // 0-100
            $table->text('feedback')->nullable();
            $table->json('assessment_details')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['agent_id', 'created_at']);
            $table->index('ticket_id');
        });

        // Response Time Logs
        Schema::create('response_time_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // agent
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('resolution_at')->nullable();
            $table->integer('total_response_time')->nullable(); // in seconds
            $table->integer('resolution_time')->nullable(); // in seconds
            $table->timestamps();
            
            // Indexes
            $table->index(['ticket_id', 'user_id']);
            $table->index('first_response_at');
            $table->index('resolution_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('response_time_logs');
        Schema::dropIfExists('quality_assessment_records');
        Schema::dropIfExists('customer_satisfaction_responses');
        Schema::dropIfExists('agent_performance_metrics');
    }
};
