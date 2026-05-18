<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cias', function (Blueprint $table) {
            $table->increments('codigo');
            $table->string('empresa', 100);
            $table->integer('dias_off')->default(0);
            $table->integer('dias_data_limite')->default(30);
            $table->char('ativo', 1)->default('S');
            $table->string('url')->nullable();
            $table->string('key_api')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cias');
    }
};
