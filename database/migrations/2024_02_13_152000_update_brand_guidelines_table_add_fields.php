<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brand_guidelines', function (Blueprint $table) {
            if (!Schema::hasColumn('brand_guidelines', 'name')) {
                $table->string('name')->after('team_id');
            }
            if (!Schema::hasColumn('brand_guidelines', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('brand_guidelines', 'primary_color')) {
                $table->string('primary_color')->nullable()->after('description');
            }
            if (!Schema::hasColumn('brand_guidelines', 'secondary_color')) {
                $table->string('secondary_color')->nullable()->after('primary_color');
            }
            if (!Schema::hasColumn('brand_guidelines', 'accent_color')) {
                $table->string('accent_color')->nullable()->after('secondary_color');
            }
            if (!Schema::hasColumn('brand_guidelines', 'font_primary')) {
                $table->string('font_primary')->nullable()->after('accent_color');
            }
            if (!Schema::hasColumn('brand_guidelines', 'font_secondary')) {
                $table->string('font_secondary')->nullable()->after('font_primary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('brand_guidelines', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'description',
                'primary_color',
                'secondary_color',
                'accent_color',
                'font_primary',
                'font_secondary',
            ]);
        });
    }
};
