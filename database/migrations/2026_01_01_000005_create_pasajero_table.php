<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pasajero')) {
            return;
        }

        Schema::create('pasajero', function (Blueprint $table) {
            $table->string('ci_pasajero', 20)->primary();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->integer('edad')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('genero', 20)->nullable();
            $table->string('procedencia', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasajero');
    }
};
