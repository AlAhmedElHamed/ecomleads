<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lead_forms', function (Blueprint $table) {
            // Columns moved to create_lead_forms_table migration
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
