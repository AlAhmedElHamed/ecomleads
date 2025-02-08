<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lead_forms', function (Blueprint $table) {
            $table->foreignId('campaign_id')->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->after('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->after('name')->default('contact');
            $table->json('settings')->after('fields')->nullable();
            $table->dropColumn(['platform_form_id', 'privacy_policy_url', 'context_card_heading', 'context_card_description', 'thank_you_heading', 'thank_you_description', 'custom_questions', 'metadata']);
        });
    }

    public function down(): void
    {
        Schema::table('lead_forms', function (Blueprint $table) {
            $table->dropForeign(['campaign_id']);
            $table->dropForeign(['team_id']);
            $table->dropColumn(['campaign_id', 'team_id', 'type', 'settings']);
            $table->string('platform_form_id')->nullable();
            $table->string('privacy_policy_url');
            $table->string('context_card_heading')->nullable();
            $table->text('context_card_description')->nullable();
            $table->string('thank_you_heading')->nullable();
            $table->text('thank_you_description')->nullable();
            $table->json('custom_questions')->nullable();
            $table->json('metadata')->nullable();
        });
    }
};
