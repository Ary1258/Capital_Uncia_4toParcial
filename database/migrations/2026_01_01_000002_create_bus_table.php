<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bus')) {
            return;
        }

        Schema::create('bus', function (Blueprint $table) {
            $table->string('placa', 15)->primary();
            $table->string('propietario', 100);
            $table->string('tipo_bus', 50);
            $table->integer('capacidad');
            $table->unsignedInteger('id_empresa');
            $table->index('id_empresa', 'fk_bus_empresa');
            $table->foreign('id_empresa', 'fk_bus_empresa')
                ->references('id_empresa')->on('empresa')
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus');
    }
};
