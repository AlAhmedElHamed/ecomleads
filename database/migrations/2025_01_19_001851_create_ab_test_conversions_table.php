<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ab_test_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id')->constrained('ab_test_variants')->cascadeOnDelete();
            $table->string('conversion_type');
            $table->float('value')->default(1);
            $table->decimal('revenue', 10, 2)->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ab_test_conversions');
    }
};
