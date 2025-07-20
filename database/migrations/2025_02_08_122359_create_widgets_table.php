<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('type'); // chart, metric, list, table, status
            $table->string('data_source');
            $table->integer('refresh_interval')->default(300); // in seconds
            $table->string('size')->default('medium'); // small, medium, large
            $table->integer('position')->default(0);
            $table->json('settings')->nullable();
            $table->json('cache')->nullable();
            $table->timestamp('last_refresh')->nullable();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['team_id', 'position']);
            $table->index('type');
            $table->index('data_source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('widgets');
    }
};
