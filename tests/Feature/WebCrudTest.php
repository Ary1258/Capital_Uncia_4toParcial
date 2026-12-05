<?php

namespace Tests\Feature;

use App\Models\Asiento;
use App\Models\Boleto;
use App\Models\Bus;
use App\Models\DetalleBoleto;
use App\Models\Empresa;
use App\Models\Pasajero;
use App\Models\User;
use App\Models\Viaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_full_business_flow_through_the_web_modules(): void
    {
        $this->get('/')->assertOk();

        $this->post('/empresas', [
            'nombre_empresa' => 'Trans Andino',
            'telefono' => '70000000',
            'oficinas' => [
                ['ciudad' => 'Potosí', 'direccion' => 'Terminal de buses', 'telefono' => '70000000'],
            ],
        ])->assertRedirect(route('empresas.index'));
        $empresa = Empresa::with('oficinas')->firstOrFail();
        $this->assertSame(['Potosí'], $empresa->oficinas->pluck('ciudad')->all());

        $this->post('/buses', [
            'placa' => 'ABC-123',
            'propietario' => 'Juan Pérez Mamani',
            'tipo_bus' => 'Ejecutivo',
            'capacidad' => 40,
            'id_empresa' => $empresa->id_empresa,
        ])->assertRedirect(route('buses.index'));
        $bus = Bus::firstOrFail();

        $this->post('/asientos', [
            'placa' => $bus->placa,
            'nro_asiento' => 1,
            'piso' => 1,
            'ubicacion' => 'Ventana izquierda',
        ])->assertRedirect(route('asientos.index'));
        $asiento = Asiento::firstOrFail();

        $this->post('/viajes', [
            'origen' => 'Potosi',
            'destino' => 'Sucre',
            'fecha_partida' => '2026-12-10',
            'hora_salida' => '08:00',
            'fecha_llegada' => '2026-12-10',
            'hora_llegada' => '12:00',
            'placa' => $bus->placa,
            'estado' => 'PROGRAMADO',
        ])->assertRedirect(route('viajes.index'));
        $viaje = Viaje::firstOrFail();

        $this->post('/boletos', [
            'nro_control' => 'B-0001',
            'fecha_compra' => '2026-12-01T09:30',
            'monto_total' => 50,
            'estado' => 'PAGADO',
            'id_viaje' => $viaje->id_viaje,
        ])->assertRedirect(route('boletos.index'));
        $boleto = Boleto::firstOrFail();

        $this->post('/pasajeros', [
            'ci_pasajero' => '12345678',
            'nombres' => 'Ana',
            'apellidos' => 'Perez',
            'edad' => 30,
        ])->assertRedirect(route('pasajeros.index'));
        $pasajero = Pasajero::firstOrFail();

        $this->post('/detalle-boletos', [
            'id_boleto' => $boleto->id_boleto,
            'ci_pasajero' => $pasajero->ci_pasajero,
            'id_viaje' => $viaje->id_viaje,
            'id_asiento' => $asiento->id_asiento,
            'monto' => 50,
        ])->assertRedirect(route('detalle-boletos.index'));
        $detalle = DetalleBoleto::firstOrFail();

        $this->get(route('boletos.show', $boleto))
            ->assertOk()
            ->assertSee('Ana')
            ->assertSee('Ventana izquierda');

        $this->get(route('detalle-boletos.index'))->assertOk();
        $this->get(route('empresas.index'))->assertOk();
        $this->get(route('buses.index'))->assertOk();
        $this->get(route('asientos.index'))->assertOk();
        $this->get(route('viajes.index'))->assertOk();
        $this->get(route('boletos.index'))->assertOk();
        $this->get(route('pasajeros.index'))->assertOk();

        // Compila todas las vistas de alta y edición.
        $this->get(route('empresas.create'))->assertOk();
        $this->get(route('empresas.edit', $empresa))->assertOk();
        $this->get(route('buses.create'))->assertOk();
        $this->get(route('buses.edit', $bus))->assertOk();
        $this->get(route('asientos.create'))->assertOk();
        $this->get(route('asientos.edit', $asiento))->assertOk();
        $this->get(route('viajes.create'))->assertOk();
        $this->get(route('viajes.edit', $viaje))->assertOk();
        $this->get(route('boletos.create'))->assertOk();
        $this->get(route('boletos.edit', $boleto))->assertOk();
        $this->get(route('pasajeros.create'))->assertOk();
        $this->get(route('pasajeros.edit', $pasajero->ci_pasajero))->assertOk();
        $this->get(route('detalle-boletos.create'))->assertOk();
        $this->get(route('detalle-boletos.edit', $detalle))->assertOk();

        $this->delete(route('detalle-boletos.destroy', $detalle))
            ->assertRedirect(route('detalle-boletos.index'));
        $this->assertDatabaseMissing('detalle_boleto', ['id_detalle' => $detalle->id_detalle]);
    }

    public function test_company_offices_are_created_and_updated_separately(): void
    {
        $this->post('/empresas', [
            'nombre_empresa' => 'Capital Uncia',
            'telefono' => '71234567',
            'oficinas' => [
                ['ciudad' => 'Uncia', 'direccion' => 'Terminal de buses', 'telefono' => '71234567'],
                ['ciudad' => 'Sucre', 'direccion' => 'Av. Hernando Siles', 'telefono' => null],
            ],
        ])->assertRedirect(route('empresas.index'));

        $empresa = Empresa::with('oficinas')->firstOrFail();

        $this->assertSame(['Uncia', 'Sucre'], $empresa->oficinas->pluck('ciudad')->all());
        $this->assertDatabaseCount('oficina', 2);

        $this->put(route('empresas.update', $empresa), [
            'nombre_empresa' => 'Capital Uncia',
            'telefono' => '71234567',
            'oficinas' => [
                ['ciudad' => 'Oruro', 'direccion' => 'Terminal de buses', 'telefono' => '72345678'],
            ],
        ])->assertRedirect(route('empresas.index'));

        $this->assertDatabaseCount('oficina', 1);
        $this->assertDatabaseHas('oficina', [
            'id_empresa' => $empresa->id_empresa,
            'ciudad' => 'Oruro',
        ]);

        $this->post('/empresas', [
            'nombre_empresa' => 'Sin oficinas',
        ])->assertSessionHasErrors('oficinas');
    }

    public function test_a_bus_with_trips_cannot_be_deleted(): void
    {
        $empresa = Empresa::create([
            'nombre_empresa' => 'Trans Andino',
        ]);
        $empresa->oficinas()->create(['ciudad' => 'Potosí']);
        $bus = Bus::create([
            'placa' => 'ABC-123',
            'propietario' => 'Juan Pérez Mamani',
            'tipo_bus' => 'Ejecutivo',
            'capacidad' => 40,
            'id_empresa' => $empresa->id_empresa,
        ]);
        Viaje::create([
            'origen' => 'Potosi',
            'destino' => 'Sucre',
            'fecha_partida' => '2026-12-10',
            'hora_salida' => '08:00:00',
            'placa' => $bus->placa,
            'estado' => 'PROGRAMADO',
        ]);

        $this->delete(route('buses.destroy', $bus))
            ->assertRedirect(route('buses.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bus', ['placa' => $bus->placa]);
    }

    public function test_an_occupied_seat_cannot_be_assigned_twice_in_the_same_trip(): void
    {
        $empresa = Empresa::create(['nombre_empresa' => 'Trans Andino']);
        $empresa->oficinas()->create(['ciudad' => 'Potosí']);
        $bus = Bus::create([
            'placa' => 'ABC-123',
            'propietario' => 'Juan Pérez Mamani',
            'tipo_bus' => 'Ejecutivo',
            'capacidad' => 40,
            'id_empresa' => $empresa->id_empresa,
        ]);
        $asiento = Asiento::create([
            'placa' => $bus->placa,
            'nro_asiento' => 1,
            'piso' => 1,
            'ubicacion' => 'Ventana izquierda',
        ]);
        $viaje = Viaje::create([
            'origen' => 'Potosi',
            'destino' => 'Sucre',
            'fecha_partida' => '2026-12-10',
            'hora_salida' => '08:00:00',
            'placa' => $bus->placa,
            'estado' => 'PROGRAMADO',
        ]);
        $boleto = Boleto::create([
            'nro_control' => 'B-0001',
            'fecha_compra' => '2026-12-01 09:30:00',
            'monto_total' => 50,
            'estado' => 'PAGADO',
            'id_viaje' => $viaje->id_viaje,
        ]);
        $pasajero = Pasajero::create([
            'ci_pasajero' => '12345678',
            'nombres' => 'Ana',
            'apellidos' => 'Perez',
        ]);

        DetalleBoleto::create([
            'id_boleto' => $boleto->id_boleto,
            'ci_pasajero' => $pasajero->ci_pasajero,
            'id_viaje' => $viaje->id_viaje,
            'id_asiento' => $asiento->id_asiento,
            'monto' => 50,
        ]);

        $otroPasajero = Pasajero::create([
            'ci_pasajero' => '87654321',
            'nombres' => 'Luis',
            'apellidos' => 'Quispe',
        ]);

        $this->post('/detalle-boletos', [
            'id_boleto' => $boleto->id_boleto,
            'ci_pasajero' => $otroPasajero->ci_pasajero,
            'id_viaje' => $viaje->id_viaje,
            'id_asiento' => $asiento->id_asiento,
            'monto' => 50,
        ])->assertSessionHasErrors('id_asiento');

        $this->assertDatabaseCount('detalle_boleto', 1);
    }
}
