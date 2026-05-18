<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veiculos', function (Blueprint $table) {
            $table->string('CHASSIS', 30)->primary();
            $table->integer('CODCLIENTE')->nullable();
            $table->string('placa', 10)->nullable();
            $table->string('marca', 50)->nullable();
            $table->string('modelo', 80)->nullable();
            $table->string('seguradora', 100)->nullable();
            $table->char('a1', 1)->nullable();
            $table->char('a3', 1)->nullable();
            $table->dateTime('dt_fechamento')->nullable();
            $table->string('peca', 100)->nullable();
            $table->string('disp_principal', 50)->nullable();
            $table->string('contrato', 50)->nullable();
            $table->integer('numero')->nullable();
            $table->date('data_instalacao')->nullable();
            $table->dateTime('dt_instalacao')->nullable();
            $table->dateTime('dt_ultima_atualizacao')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
