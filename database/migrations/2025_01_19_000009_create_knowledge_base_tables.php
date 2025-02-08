<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('knowledge_bases')) {
            Schema::create('knowledge_bases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('team_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('content');
                $table->string('category');
                $table->string('status')->default('draft');
                $table->json('metadata')->nullable();
                $table->unsignedInteger('views_count')->default(0);
                $table->unsignedInteger('helpful_count')->default(0);
                $table->unsignedInteger('not_helpful_count')->default(0);
                $table->foreignId('last_updated_by')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['team_id', 'status']);
                $table->index(['category', 'status']);
                $table->index('views_count');
            });
        }

        if (!Schema::hasTable('knowledge_base_revisions')) {
            Schema::create('knowledge_base_revisions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('knowledge_base_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('content');
                $table->json('metadata')->nullable();
                $table->unsignedInteger('revision_number');
                $table->string('change_summary');
                $table->timestamps();

                $table->index(['knowledge_base_id', 'revision_number']);
            });
        }

        if (!Schema::hasTable('knowledge_base_attachments')) {
            Schema::create('knowledge_base_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('knowledge_base_id')->constrained()->cascadeOnDelete();
                $table->string('file_name');
                $table->string('file_path');
                $table->unsignedBigInteger('file_size');
                $table->string('mime_type');
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('knowledge_base_id');
            });
        }

        if (!Schema::hasTable('knowledge_base_relations')) {
            Schema::create('knowledge_base_relations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('article_id')->constrained('knowledge_bases')->cascadeOnDelete();
                $table->foreignId('related_article_id')->constrained('knowledge_bases')->cascadeOnDelete();
                $table->string('relation_type');
                $table->timestamps();

                $table->unique(['article_id', 'related_article_id']);
                $table->index(['article_id', 'relation_type']);
            });
        }

        if (!Schema::hasTable('knowledge_base_tags')) {
            Schema::create('knowledge_base_tags', function (Blueprint $table) {
                $table->id();
                $table->foreignId('knowledge_base_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->timestamps();

                $table->index(['knowledge_base_id', 'name']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_base_tags');
        Schema::dropIfExists('knowledge_base_relations');
        Schema::dropIfExists('knowledge_base_attachments');
        Schema::dropIfExists('knowledge_base_revisions');
        Schema::dropIfExists('knowledge_bases');
    }
};
