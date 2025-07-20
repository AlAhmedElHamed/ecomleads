<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('team_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title');
                $table->text('description');
                $table->string('status')->default('open');
                $table->string('priority')->default('medium');
                $table->string('type')->default('general');
                $table->string('category');
                $table->string('source')->default('web');
                $table->string('reference_number')->unique();
                $table->timestamp('due_date')->nullable();
                $table->text('resolution')->nullable();
                $table->timestamp('resolution_time')->nullable();
                $table->timestamp('first_response_time')->nullable();
                $table->unsignedTinyInteger('satisfaction_rating')->nullable();
                $table->json('tags')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['team_id', 'status']);
                $table->index(['assigned_to', 'status']);
                $table->index(['priority', 'status']);
                $table->index(['due_date', 'status']);
            });
        }

        if (!Schema::hasTable('ticket_replies')) {
            Schema::create('ticket_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('content');
                $table->boolean('is_internal')->default(false);
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['ticket_id', 'created_at']);
                $table->index(['user_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('ticket_attachments')) {
            Schema::create('ticket_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('reply_id')->nullable()->constrained('ticket_replies')->nullOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('file_name');
                $table->string('file_path');
                $table->unsignedBigInteger('file_size');
                $table->string('mime_type');
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['ticket_id', 'created_at']);
                $table->index(['reply_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('ticket_activities')) {
            Schema::create('ticket_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('activity_type');
                $table->string('description');
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['ticket_id', 'created_at']);
                $table->index(['user_id', 'created_at']);
                $table->index('activity_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_activities');
        Schema::dropIfExists('ticket_attachments');
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('support_tickets');
    }
};
