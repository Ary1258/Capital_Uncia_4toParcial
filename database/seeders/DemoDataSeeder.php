<?php

namespace Database\Seeders;

use App\Models\Asiento;
use App\Models\Boleto;
use App\Models\Bus;
use App\Models\DetalleBoleto;
use App\Models\Empresa;
use App\Models\Pasajero;
use App\Models\Viaje;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Datos de demostración para el sistema de venta de pasajes.
     * Se puede ejecutar varias veces sin duplicar registros.
     */
    public function run(): void
    {
        $empresa = Empresa::query()->updateOrCreate(
            ['nombre_empresa' => 'Capital Uncia'],
            [
                'telefono' => '71234567',
            ]
        );

        $oficinas = [
            ['ciudad' => 'Uncia', 'direccion' => 'Terminal de buses, oficina 1', 'telefono' => '71234567'],
            ['ciudad' => 'Cochabamba', 'direccion' => 'Terminal de buses, oficina 12', 'telefono' => '72345678'],
            ['ciudad' => 'Llallagua', 'direccion' => 'Av. Universitaria, oficina 3', 'telefono' => '73456789'],
            ['ciudad' => 'Sucre', 'direccion' => 'Terminal de buses, oficina 6', 'telefono' => '74567890'],
            ['ciudad' => 'Oruro', 'direccion' => 'Terminal de buses, oficina 8', 'telefono' => '75678901'],
        ];

        foreach ($oficinas as $oficina) {
            $empresa->oficinas()->updateOrCreate(
                ['ciudad' => $oficina['ciudad']],
                $oficina
            );
        }

        $buses = [
            ['placa' => 'ABC-123', 'propietario' => 'Juan Carlos Mamani', 'tipo_bus' => 'Ejecutivo', 'capacidad' => 40, 'id_empresa' => $empresa->getKey()],
            ['placa' => 'POT-456', 'propietario' => 'María Elena Quispe', 'tipo_bus' => 'Semi Cama', 'capacidad' => 40, 'id_empresa' => $empresa->getKey()],
            ['placa' => 'SUR-789', 'propietario' => 'Pedro Flores Condori', 'tipo_bus' => 'Doble Piso', 'capacidad' => 30, 'id_empresa' => $empresa->getKey()],
        ];

        foreach ($buses as $bus) {
            Bus::updateOrCreate(['placa' => $bus['placa']], $bus);

            $mitad = (int) ceil($bus['capacidad'] / 2);
            $ubicaciones = ['Ventana izquierda', 'Pasillo', 'Ventana derecha'];

            for ($nro = 1; $nro <= $bus['capacidad']; $nro++) {
                Asiento::firstOrCreate(
                    ['placa' => $bus['placa'], 'nro_asiento' => $nro],
                    [
                        'piso' => $nro <= $mitad ? 1 : 2,
                        'ubicacion' => $ubicaciones[($nro - 1) % count($ubicaciones)],
                    ]
                );
            }
        }

        // Limpia las empresas del conjunto de datos anterior cuando ya no
        // tienen buses asociados (los buses se reasignaron a Capital Uncia).
        Empresa::query()
            ->whereIn('nombre_empresa', ['Trans Andino', 'Flota Potosí', 'Expreso del Sur'])
            ->doesntHave('buses')
            ->delete();

        $pasajeros = [
            ['ci_pasajero' => '4521876', 'nombres' => 'Ana', 'apellidos' => 'Quispe Mamani', 'edad' => 28, 'telefono' => '71234567', 'genero' => 'Femenino', 'procedencia' => 'Potosí'],
            ['ci_pasajero' => '6745123', 'nombres' => 'Luis', 'apellidos' => 'Condori Flores', 'edad' => 34, 'telefono' => '72345678', 'genero' => 'Masculino', 'procedencia' => 'Sucre'],
            ['ci_pasajero' => '8912345', 'nombres' => 'María', 'apellidos' => 'Choque Vilca', 'edad' => 25, 'telefono' => '73456789', 'genero' => 'Femenino', 'procedencia' => 'La Paz'],
            ['ci_pasajero' => '5678901', 'nombres' => 'Carlos', 'apellidos' => 'Mamani Rojas', 'edad' => 41, 'telefono' => '74567890', 'genero' => 'Masculino', 'procedencia' => 'Oruro'],
            ['ci_pasajero' => '7891234', 'nombres' => 'Rosa', 'apellidos' => 'Villca Cruz', 'edad' => 30, 'telefono' => '75678901', 'genero' => 'Femenino', 'procedencia' => 'Potosí'],
            ['ci_pasajero' => '3456789', 'nombres' => 'José', 'apellidos' => 'Flores Nina', 'edad' => 52, 'telefono' => '76789012', 'genero' => 'Masculino', 'procedencia' => 'Uyuni'],
            ['ci_pasajero' => '9123456', 'nombres' => 'Elena', 'apellidos' => 'Apaza Lima', 'edad' => 19, 'telefono' => '77890123', 'genero' => 'Femenino', 'procedencia' => 'Sucre'],
            ['ci_pasajero' => '2345678', 'nombres' => 'Pedro', 'apellidos' => 'Cruz Soto', 'edad' => 45, 'telefono' => '78901234', 'genero' => 'Masculino', 'procedencia' => 'Tarija'],
        ];

        foreach ($pasajeros as $pasajero) {
            Pasajero::firstOrCreate(
                ['ci_pasajero' => $pasajero['ci_pasajero']],
                $pasajero
            );
        }

        $viajes = [
            ['origen' => 'Potosí', 'destino' => 'Sucre', 'fecha_partida' => '2026-12-05', 'hora_salida' => '07:30:00', 'fecha_llegada' => '2026-12-05', 'hora_llegada' => '12:00:00', 'placa' => 'ABC-123', 'estado' => 'PROGRAMADO'],
            ['origen' => 'Sucre', 'destino' => 'Potosí', 'fecha_partida' => '2026-12-05', 'hora_salida' => '14:00:00', 'fecha_llegada' => '2026-12-05', 'hora_llegada' => '18:30:00', 'placa' => 'ABC-123', 'estado' => 'PROGRAMADO'],
            ['origen' => 'Potosí', 'destino' => 'La Paz', 'fecha_partida' => '2026-12-06', 'hora_salida' => '21:00:00', 'fecha_llegada' => '2026-12-07', 'hora_llegada' => '06:00:00', 'placa' => 'POT-456', 'estado' => 'PROGRAMADO'],
            ['origen' => 'La Paz', 'destino' => 'Potosí', 'fecha_partida' => '2026-12-07', 'hora_salida' => '20:00:00', 'fecha_llegada' => '2026-12-08', 'hora_llegada' => '05:00:00', 'placa' => 'POT-456', 'estado' => 'PROGRAMADO'],
            ['origen' => 'Potosí', 'destino' => 'Oruro', 'fecha_partida' => '2026-12-04', 'hora_salida' => '08:00:00', 'fecha_llegada' => '2026-12-04', 'hora_llegada' => '12:30:00', 'placa' => 'SUR-789', 'estado' => 'FINALIZADO'],
            ['origen' => 'Uyuni', 'destino' => 'Potosí', 'fecha_partida' => '2026-12-08', 'hora_salida' => '06:00:00', 'fecha_llegada' => '2026-12-08', 'hora_llegada' => '12:00:00', 'placa' => 'SUR-789', 'estado' => 'PROGRAMADO'],
        ];

        foreach ($viajes as $viaje) {
            Viaje::firstOrCreate(
                [
                    'origen' => $viaje['origen'],
                    'destino' => $viaje['destino'],
                    'fecha_partida' => $viaje['fecha_partida'],
                    'hora_salida' => $viaje['hora_salida'],
                ],
                $viaje
            );
        }

        $boletos = [
            ['nro_control' => 'B-1001', 'fecha_compra' => '2026-12-01 10:15:00', 'monto_total' => 120.00, 'estado' => 'PAGADO', 'viaje' => 1],
            ['nro_control' => 'B-1002', 'fecha_compra' => '2026-12-01 11:40:00', 'monto_total' => 60.00, 'estado' => 'PAGADO', 'viaje' => 1],
            ['nro_control' => 'B-1003', 'fecha_compra' => '2026-12-02 09:00:00', 'monto_total' => 120.00, 'estado' => 'PAGADO', 'viaje' => 3],
            ['nro_control' => 'B-1004', 'fecha_compra' => '2026-11-30 18:20:00', 'monto_total' => 45.00, 'estado' => 'PAGADO', 'viaje' => 5],
            ['nro_control' => 'B-1005', 'fecha_compra' => '2026-12-02 08:30:00', 'monto_total' => 160.00, 'estado' => 'RESERVADO', 'viaje' => 6],
        ];

        $viajeIds = [];

        foreach (array_values($viajes) as $index => $viaje) {
            $viajeIds[$index + 1] = Viaje::where([
                'origen' => $viaje['origen'],
                'destino' => $viaje['destino'],
                'fecha_partida' => $viaje['fecha_partida'],
                'hora_salida' => $viaje['hora_salida'],
            ])->value('id_viaje');
        }

        foreach ($boletos as $boleto) {
            $idViaje = $viajeIds[$boleto['viaje']];

            Boleto::updateOrCreate(
                ['nro_control' => $boleto['nro_control']],
                [
                    'fecha_compra' => $boleto['fecha_compra'],
                    'monto_total' => $boleto['monto_total'],
                    'estado' => $boleto['estado'],
                    'id_viaje' => $idViaje,
                ]
            );
        }

        $detalles = [
            ['boleto' => 'B-1001', 'ci_pasajero' => '4521876', 'viaje' => 1, 'asiento' => 1, 'monto' => 60.00],
            ['boleto' => 'B-1001', 'ci_pasajero' => '6745123', 'viaje' => 1, 'asiento' => 2, 'monto' => 60.00],
            ['boleto' => 'B-1002', 'ci_pasajero' => '8912345', 'viaje' => 1, 'asiento' => 3, 'monto' => 60.00],
            ['boleto' => 'B-1003', 'ci_pasajero' => '5678901', 'viaje' => 3, 'asiento' => 5, 'monto' => 120.00],
            ['boleto' => 'B-1004', 'ci_pasajero' => '9123456', 'viaje' => 5, 'asiento' => 10, 'monto' => 45.00],
            ['boleto' => 'B-1005', 'ci_pasajero' => '2345678', 'viaje' => 6, 'asiento' => 12, 'monto' => 80.00],
            ['boleto' => 'B-1005', 'ci_pasajero' => '3456789', 'viaje' => 6, 'asiento' => 13, 'monto' => 80.00],
        ];

        foreach ($detalles as $detalle) {
            $idBoleto = Boleto::where('nro_control', $detalle['boleto'])->value('id_boleto');
            $idViaje = $viajeIds[$detalle['viaje']];
            $placa = $viajes[$detalle['viaje'] - 1]['placa'];
            $idAsiento = Asiento::where('placa', $placa)
                ->where('nro_asiento', $detalle['asiento'])
                ->value('id_asiento');

            if (! $idBoleto || ! $idViaje || ! $idAsiento) {
                continue;
            }

            DetalleBoleto::firstOrCreate(
                [
                    'id_boleto' => $idBoleto,
                    'ci_pasajero' => $detalle['ci_pasajero'],
                ],
                [
                    'id_viaje' => $idViaje,
                    'id_asiento' => $idAsiento,
                    'monto' => $detalle['monto'],
                ]
            );
        }
    }
}
