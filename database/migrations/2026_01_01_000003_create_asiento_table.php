<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('asiento')) {
            return;
        }

        Schema::create('asiento', function (Blueprint $table) {
            $table->increments('id_asiento');
            $table->integer('nro_asiento');
            $table->integer('piso');
            $table->string('ubicacion', 30);
            $table->string('placa', 15);
            $table->unique(['placa', 'nro_asiento'], 'uq_asiento_bus');
            $table->foreign('placa', 'fk_asiento_bus')
                ->references('placa')->on('bus')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asiento');
    }
};
