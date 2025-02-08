<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('provider'); // salesforce, hubspot, zoho
            $table->string('name');
            $table->json('credentials');
            $table->json('field_mapping');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sync_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('crm_lead_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('crm_connection_id')->constrained()->cascadeOnDelete();
            $table->string('crm_lead_id');
            $table->string('status');
            $table->timestamp('last_synced_at');
            $table->json('sync_history')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['lead_id', 'crm_connection_id']);
        });

        Schema::create('crm_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crm_connection_id')->constrained()->cascadeOnDelete();
            $table->string('action'); // sync_lead, update_status, etc.
            $table->string('status'); // success, failed
            $table->text('message')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_sync_logs');
        Schema::dropIfExists('crm_lead_mappings');
        Schema::dropIfExists('crm_connections');
    }
};
