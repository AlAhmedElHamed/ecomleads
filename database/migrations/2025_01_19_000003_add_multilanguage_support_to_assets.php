<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('default_language')->after('folder_id')->default('en');
            $table->string('category')->after('default_language')->nullable();
            $table->json('tags')->after('category')->nullable();
            $table->string('status')->after('tags')->default('active');
        });

        Schema::create('asset_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->string('language');
            $table->string('file_path');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();

            $table->unique(['asset_id', 'language']);
            $table->index(['asset_id', 'language']);
            $table->index('language');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_translations');
        
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn([
                'default_language',
                'category',
                'tags',
                'status',
            ]);
        });
    }
};
