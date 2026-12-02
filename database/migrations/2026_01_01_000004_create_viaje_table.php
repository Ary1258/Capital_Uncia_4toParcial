<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('viaje')) {
            return;
        }

        Schema::create('viaje', function (Blueprint $table) {
            $table->increments('id_viaje');
            $table->string('origen', 100);
            $table->string('destino', 100);
            $table->date('fecha_partida');
            $table->time('hora_salida');
            $table->date('fecha_llegada')->nullable();
            $table->time('hora_llegada')->nullable();
            $table->string('placa', 15);
            $table->string('estado', 20)->default('PROGRAMADO');
            $table->index('placa', 'fk_viaje_bus');
            $table->foreign('placa', 'fk_viaje_bus')
                ->references('placa')->on('bus')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viaje');
    }
};
