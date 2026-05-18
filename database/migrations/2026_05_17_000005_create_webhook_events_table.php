<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('insurer_code');
            $table->unsignedInteger('order_id');
            $table->string('event_type', 50)->default('installation_complete');
            $table->enum('status', ['pending', 'processing', 'sent', 'failed'])->default('pending');
            $table->string('chassis', 30);
            $table->string('apolice', 50)->nullable();
            $table->json('payload')->nullable();
            $table->tinyInteger('attempts_count')->unsigned()->default(0);
            $table->timestamps();

            $table->unique(['insurer_code', 'order_id', 'event_type'], 'webhook_events_unique');
            $table->foreign('insurer_code')->references('codigo')->on('cias');
            $table->index('status');
            $table->index('chassis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
    }
};
