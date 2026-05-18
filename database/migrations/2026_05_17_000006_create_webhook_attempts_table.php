<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_event_id')->constrained('webhook_events')->cascadeOnDelete();
            $table->tinyInteger('attempt_number')->unsigned()->default(1);
            $table->json('request_payload')->nullable();
            $table->smallInteger('response_status')->unsigned()->nullable();
            $table->text('response_body')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('webhook_event_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_attempts');
    }
};
