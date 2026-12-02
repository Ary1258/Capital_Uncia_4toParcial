<?php

namespace Tests\Feature;

use App\Models\Pasajero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_database_connection(): void
    {
        $this->getJson('/api/v1/salud')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'database' => 'connected',
            ]);
    }

    public function test_passengers_index_is_paginated_json(): void
    {
        Pasajero::create([
            'ci_pasajero' => '12345678',
            'nombres' => 'Ana',
            'apellidos' => 'Perez',
        ]);

        $this->getJson('/api/v1/pasajeros')
            ->assertOk()
            ->assertJsonPath('data.0.ci_pasajero', '12345678')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_passenger_crud_flow(): void
    {
        $payload = [
            'ci_pasajero' => '87654321',
            'nombres' => 'Luis',
            'apellidos' => 'Quispe',
            'edad' => 28,
        ];

        $this->postJson('/api/v1/pasajeros', $payload)
            ->assertCreated()
            ->assertJsonPath('data.ci_pasajero', '87654321');

        $this->getJson('/api/v1/pasajeros/87654321')
            ->assertOk()
            ->assertJsonPath('data.nombres', 'Luis');

        $this->putJson('/api/v1/pasajeros/87654321', [
            'nombres' => 'Luis Alberto',
            'apellidos' => 'Quispe',
        ])
            ->assertOk()
            ->assertJsonPath('data.nombres', 'Luis Alberto');

        $this->deleteJson('/api/v1/pasajeros/87654321')
            ->assertNoContent();

        $this->getJson('/api/v1/pasajeros/87654321')->assertNotFound();
    }

    public function test_store_validation_returns_422_json(): void
    {
        $this->postJson('/api/v1/pasajeros', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ci_pasajero', 'nombres', 'apellidos']);
    }

    public function test_missing_resource_returns_404_json(): void
    {
        $this->getJson('/api/v1/pasajeros/00000000')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
