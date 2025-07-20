<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('value', 10, 2)->nullable();
            $table->boolean('converted')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('first_response_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'email',
                'phone',
                'company',
                'source',
                'notes',
                'value',
                'converted',
                'metadata',
                'last_contacted_at'
            ]);
        });
    }
};
