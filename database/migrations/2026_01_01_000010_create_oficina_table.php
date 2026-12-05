<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('oficina')) {
            // El dump de MySQL crea `empresa.id_empresa` como INT con signo,
            // mientras que una base creada solo con migraciones lo crea UNSIGNED.
            // Se iguala el tipo para que la clave foránea funcione en ambos casos.
            $empresaIdType = null;

            if (Schema::hasTable('empresa') && DB::getDriverName() === 'mysql') {
                $empresaIdType = DB::selectOne(
                    'SHOW COLUMNS FROM `empresa` LIKE ?',
                    ['id_empresa']
                )?->Type;
            }

            $unsigned = $empresaIdType === null || str_contains($empresaIdType, 'unsigned');

            Schema::create('oficina', function (Blueprint $table) use ($unsigned) {
                $table->increments('id_oficina');

                if ($unsigned) {
                    $table->unsignedInteger('id_empresa');
                } else {
                    $table->integer('id_empresa');
                }

                $table->string('ciudad', 100);
                $table->string('direccion', 150)->nullable();
                $table->string('telefono', 20)->nullable();
                $table->index('id_empresa', 'fk_oficina_empresa');
                $table->foreign('id_empresa', 'fk_oficina_empresa')
                    ->references('id_empresa')->on('empresa')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        }

        // Traslada las oficinas que antes se guardaban como texto separado por
        // comas a registros independientes en la nueva tabla.
        if (Schema::hasColumn('empresa', 'oficina')) {
            $empresas = DB::table('empresa')
                ->select('id_empresa', 'oficina')
                ->get();

            foreach ($empresas as $empresa) {
                $ciudades = preg_split(
                    '/\s*,\s*|\s+y\s+/u',
                    (string) $empresa->oficina,
                    -1,
                    PREG_SPLIT_NO_EMPTY
                );

                foreach (array_unique(array_map('trim', $ciudades)) as $ciudad) {
                    if ($ciudad === '') {
                        continue;
                    }

                    DB::table('oficina')->insert([
                        'id_empresa' => $empresa->id_empresa,
                        'ciudad' => $ciudad,
                    ]);
                }
            }

            Schema::table('empresa', function (Blueprint $table) {
                $table->dropColumn('oficina');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('empresa', 'oficina')) {
            Schema::table('empresa', function (Blueprint $table) {
                $table->string('oficina', 150)->nullable();
            });
        }

        Schema::dropIfExists('oficina');
    }
};
