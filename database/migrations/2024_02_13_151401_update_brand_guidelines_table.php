<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brand_guidelines', function (Blueprint $table) {
            if (Schema::hasColumn('brand_guidelines', 'name') && !Schema::hasColumn('brand_guidelines', 'title')) {
                $table->renameColumn('name', 'title');
            }
            
            if (Schema::hasColumn('brand_guidelines', 'colors') && !Schema::hasColumn('brand_guidelines', 'color_palette')) {
                $table->renameColumn('colors', 'color_palette');
            }
            
            if (Schema::hasColumn('brand_guidelines', 'spacing_rules') && !Schema::hasColumn('brand_guidelines', 'spacing')) {
                $table->renameColumn('spacing_rules', 'spacing');
            }

            $columns = [
                'logo_usage',
                'voice_tone',
                'imagery_style',
                'created_by',
                'is_default',
                'deleted_at'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('brand_guidelines', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('brand_guidelines', function (Blueprint $table) {
            if (Schema::hasColumn('brand_guidelines', 'title') && !Schema::hasColumn('brand_guidelines', 'name')) {
                $table->renameColumn('title', 'name');
            }
            
            if (Schema::hasColumn('brand_guidelines', 'color_palette') && !Schema::hasColumn('brand_guidelines', 'colors')) {
                $table->renameColumn('color_palette', 'colors');
            }
            
            if (Schema::hasColumn('brand_guidelines', 'spacing') && !Schema::hasColumn('brand_guidelines', 'spacing_rules')) {
                $table->renameColumn('spacing', 'spacing_rules');
            }

            if (!Schema::hasColumn('brand_guidelines', 'logo_usage')) {
                $table->json('logo_usage')->nullable();
            }

            if (!Schema::hasColumn('brand_guidelines', 'voice_tone')) {
                $table->json('voice_tone')->nullable();
            }

            if (!Schema::hasColumn('brand_guidelines', 'imagery_style')) {
                $table->json('imagery_style')->nullable();
            }

            if (!Schema::hasColumn('brand_guidelines', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users');
            }

            if (!Schema::hasColumn('brand_guidelines', 'is_default')) {
                $table->boolean('is_default')->default(false);
            }

            if (!Schema::hasColumn('brand_guidelines', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }
};
