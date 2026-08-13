<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejercicios', function (Blueprint $table) {
            $table->id();

            $table->string('enunciado');

            // PARTIDA
            $table->string('partida_grupo');
            $table->bigInteger('partida_cuenta');
            $table->string('partida_variacion');
            $table->string('partida_movimiento');

            // CONTRAPARTIDA
            $table->string('contrapartida_grupo');
            $table->bigInteger('contrapartida_cuenta');
            $table->string('contrapartida_variacion');
            $table->string('contrapartida_movimiento');

            $table->timestamps();

            $table->foreign('partida_cuenta')
                ->references('id')
                ->on('cuentas');

            $table->foreign('contrapartida_cuenta')
                ->references('id')
                ->on('cuentas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejercicios');
    }
};
