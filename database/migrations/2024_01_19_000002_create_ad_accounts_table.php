<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('social_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('platform_account_id')->index();
            $table->string('name');
            $table->string('currency', 3);
            $table->string('timezone')->nullable();
            $table->boolean('status')->default(true);
            $table->decimal('balance', 10, 2)->default(0);
            $table->decimal('spend_cap', 10, 2)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['social_account_id', 'platform_account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_accounts');
    }
};
