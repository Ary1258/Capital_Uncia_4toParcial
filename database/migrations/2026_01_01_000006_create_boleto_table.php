<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('boleto')) {
            return;
        }

        Schema::create('boleto', function (Blueprint $table) {
            $table->increments('id_boleto');
            $table->string('nro_control', 30)->unique();
            $table->dateTime('fecha_compra')->useCurrent();
            $table->decimal('monto_total', 10, 2);
            $table->string('estado', 20)->default('PAGADO');
            $table->unsignedInteger('id_viaje');
            $table->index('id_viaje', 'fk_boleto_viaje');
            $table->foreign('id_viaje', 'fk_boleto_viaje')
                ->references('id_viaje')->on('viaje')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boleto');
    }
};
