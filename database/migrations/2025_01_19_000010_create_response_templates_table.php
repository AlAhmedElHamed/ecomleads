<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('response_templates')) {
            Schema::create('response_templates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('team_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('content');
                $table->string('category');
                $table->json('tags')->nullable();
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->unsignedInteger('usage_count')->default(0);
                $table->timestamps();
                $table->softDeletes();

                $table->index(['team_id', 'category']);
                $table->index('usage_count');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('response_templates');
    }
};
