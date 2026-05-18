<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('os', function (Blueprint $table) {
            $table->increments('NUMERO');
            $table->string('SERIE', 10)->nullable();
            $table->string('NOMECLI', 100)->nullable();
            $table->string('DISPOSITIVO', 50)->nullable();
            $table->string('LOCAL', 100)->nullable();
            $table->string('PLACA', 10)->nullable();
            $table->string('chassis', 30)->nullable();
            $table->string('apolice', 50)->nullable();
            $table->dateTime('DATA_OS')->nullable();
            $table->string('SITUACAO', 100)->nullable();
            $table->char('BAIXA', 1)->default('N');
            $table->string('operacao_os', 50)->nullable();
            $table->string('nometec', 100)->nullable();
            $table->char('local_inst', 1)->nullable();
            $table->dateTime('DATA_INCLUSAO')->nullable();
            $table->decimal('distancia', 10, 2)->nullable();
            $table->integer('cod_operador')->nullable();

            $table->index('chassis');
            $table->index('BAIXA');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('os');
    }
};
