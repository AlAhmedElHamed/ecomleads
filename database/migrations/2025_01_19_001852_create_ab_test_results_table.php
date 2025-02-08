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
        Schema::create('ab_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ab_test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('ab_test_variants')->cascadeOnDelete();
            $table->string('metric');
            $table->float('value');
            $table->float('improvement')->default(0); // Improvement over control as a decimal
            $table->float('confidence')->default(0); // Statistical confidence as a decimal
            $table->boolean('is_winner')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ab_test_results');
    }
};
