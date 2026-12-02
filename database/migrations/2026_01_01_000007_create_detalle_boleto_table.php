<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('detalle_boleto')) {
            return;
        }

        Schema::create('detalle_boleto', function (Blueprint $table) {
            $table->increments('id_detalle');
            $table->unsignedInteger('id_boleto');
            $table->string('ci_pasajero', 20);
            $table->unsignedInteger('id_viaje');
            $table->unsignedInteger('id_asiento');
            $table->decimal('monto', 10, 2);
            $table->unique(['id_boleto', 'ci_pasajero'], 'uq_pasajero_compra');
            $table->unique(['id_viaje', 'id_asiento'], 'uq_asiento_viaje');
            $table->index('ci_pasajero', 'fk_detalle_pasajero');
            $table->index('id_asiento', 'fk_detalle_asiento');
            $table->foreign('id_asiento', 'fk_detalle_asiento')
                ->references('id_asiento')->on('asiento')
                ->cascadeOnUpdate();
            $table->foreign('id_boleto', 'fk_detalle_boleto')
                ->references('id_boleto')->on('boleto')
                ->cascadeOnUpdate();
            $table->foreign('ci_pasajero', 'fk_detalle_pasajero')
                ->references('ci_pasajero')->on('pasajero')
                ->cascadeOnUpdate();
            $table->foreign('id_viaje', 'fk_detalle_viaje')
                ->references('id_viaje')->on('viaje')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_boleto');
    }
};
