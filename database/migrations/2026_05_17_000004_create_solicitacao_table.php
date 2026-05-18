<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitacao', function (Blueprint $table) {
            $table->increments('NUMERO');
            $table->string('chassis', 30)->nullable();
            $table->dateTime('dt_entrada')->nullable();
            $table->date('data_limite')->nullable();
            $table->dateTime('dt_ultimo_contato')->nullable();
            $table->string('tp_solicitacao', 50)->nullable();
            $table->dateTime('DT_ENVIO')->nullable();
            $table->string('TECNICO', 100)->nullable();
            $table->string('apolice', 50)->nullable();
            $table->string('NOME_CLIENTE', 100)->nullable();
            $table->string('PLACA', 10)->nullable();
            $table->string('motivo', 200)->nullable();
            $table->integer('EMPRESA')->nullable();
            $table->string('sucursal', 20)->nullable();
            $table->string('EQUIPTO', 50)->nullable();
            $table->string('USUARIO_MANUTENCAO', 50)->nullable();
            $table->string('USUARIO_ABERTURA', 50)->nullable();
            $table->string('LOCAL_INSTALACAO', 200)->nullable();
            $table->integer('COD_CLIENTE')->nullable();
            $table->char('SOLICITADO', 1)->nullable();
            $table->string('GARANTIA', 20)->nullable();
            $table->text('OBS')->nullable();
            $table->string('email_corretor', 100)->nullable();
            $table->dateTime('DATA')->nullable();
            $table->char('baixa', 1)->default('N');
            $table->dateTime('DT_FECHAMENTO')->nullable();

            $table->index('chassis');
            $table->index('baixa');
            $table->index('SOLICITADO');
            $table->index('DT_FECHAMENTO');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitacao');
    }
};
