<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_reports', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->morphs('subject');
            $table->date('date');
            $table->json('metrics');
            $table->json('dimensions')->nullable();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Index for faster queries
            $table->index(['type', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_reports');
    }
};
