<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('brand_assets')) {
            Schema::create('brand_assets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('team_id')->constrained()->onDelete('cascade');
                $table->string('type');
                $table->string('path');
                $table->string('file_name')->nullable();
                $table->string('mime_type')->nullable();
                $table->integer('file_size')->nullable();
                $table->string('alt_text')->nullable();
                $table->text('description')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('brand_assets', function (Blueprint $table) {
                if (!Schema::hasColumn('brand_assets', 'file_name')) {
                    $table->string('file_name')->nullable()->after('path');
                }
                if (!Schema::hasColumn('brand_assets', 'mime_type')) {
                    $table->string('mime_type')->nullable()->after('file_name');
                }
                if (!Schema::hasColumn('brand_assets', 'file_size')) {
                    $table->integer('file_size')->nullable()->after('mime_type');
                }
                if (!Schema::hasColumn('brand_assets', 'alt_text')) {
                    $table->string('alt_text')->nullable()->after('file_size');
                }
                if (!Schema::hasColumn('brand_assets', 'description')) {
                    $table->text('description')->nullable()->after('alt_text');
                }
                if (!Schema::hasColumn('brand_assets', 'metadata')) {
                    $table->json('metadata')->nullable()->after('description');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_assets');
    }
};
