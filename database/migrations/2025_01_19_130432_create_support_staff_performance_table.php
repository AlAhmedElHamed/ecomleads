<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('support_staff_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('tickets_handled')->default(0);
            $table->integer('tickets_resolved')->default(0);
            $table->integer('average_response_time')->default(0); // in seconds
            $table->integer('average_resolution_time')->default(0); // in seconds
            $table->float('customer_satisfaction_score')->default(0); // 0-5 scale
            $table->integer('first_response_time')->default(0); // in seconds
            $table->float('resolution_rate')->default(0); // percentage
            $table->json('response_times')->nullable();
            $table->json('resolution_times')->nullable();
            $table->json('satisfaction_scores')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'team_id', 'date']);
        });

        Schema::create('support_staff_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('ticket_id')->constrained('support_tickets')->onDelete('cascade');
            $table->integer('rating')->comment('1-5 scale');
            $table->text('comment')->nullable();
            $table->json('feedback_data')->nullable();
            $table->timestamps();

            $table->unique(['ticket_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('support_staff_feedback');
        Schema::dropIfExists('support_staff_performance');
    }
};
