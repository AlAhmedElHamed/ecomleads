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
        Schema::create('lead_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform_form_id')->nullable();
            $table->string('name');
            $table->string('status')->default('draft');
            $table->string('privacy_policy_url');
            $table->string('context_card_heading')->nullable();
            $table->text('context_card_description')->nullable();
            $table->string('thank_you_heading')->nullable();
            $table->text('thank_you_description')->nullable();
            $table->json('fields');
            $table->json('custom_questions')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_forms');
    }
};
