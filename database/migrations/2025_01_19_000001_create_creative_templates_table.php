<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creative_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type');
            $table->string('platform')->nullable();
            $table->string('ad_format')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('settings')->nullable();
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('creative_template_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('creative_templates');
            $table->integer('version');
            $table->json('content');
            $table->json('changes');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('creative_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('creative_templates');
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('variables');
            $table->json('output');
            $table->foreignId('team_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creative_instances');
        Schema::dropIfExists('creative_template_versions');
        Schema::dropIfExists('creative_templates');
    }
};
