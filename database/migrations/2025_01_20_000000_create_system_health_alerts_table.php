<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('system_health_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('metric_type'); // cpu_usage, memory_usage, disk_usage, etc.
            $table->enum('condition', ['>', '<', '>=', '<=', '=']);
            $table->decimal('threshold', 10, 2);
            $table->json('notification_channels'); // ['email', 'slack']
            $table->integer('cooldown_minutes')->default(30);
            $table->boolean('enabled')->default(true);
            $table->timestamp('last_triggered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_health_alerts');
    }
};
