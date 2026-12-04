<?php

namespace Tests\Feature;

use App\Models\Pasajero;
use App\Models\User;
use App\Models\ApiToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): void
    {
        $this->withToken(ApiToken::issue(User::factory()->create(), 'phpunit'));
    }

    public function test_health_endpoint_reports_database_connection(): void
    {
        $this->getJson('/api/v1/salud')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'database' => 'connected',
            ]);
    }

    public function test_business_endpoints_require_authentication(): void
    {
        $this->getJson('/api/v1/pasajeros')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'No autenticado. Envía Authorization: Bearer <token> o inicia sesión en el panel.');
    }

    public function test_api_accepts_an_authenticated_web_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson('/api/v1/pasajeros')
            ->assertOk()
            ->assertJsonStructure(['data', 'meta', 'links']);
    }

    public function test_invalid_bearer_token_is_rejected(): void
    {
        $this->withToken('cu_token_invalido')
            ->getJson('/api/v1/pasajeros')
            ->assertUnauthorized();
    }

    public function test_passengers_index_is_paginated_json(): void
    {
        $this->authenticate();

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

    public function test_passengers_index_can_be_searched(): void
    {
        $this->authenticate();

        Pasajero::create([
            'ci_pasajero' => '11111111',
            'nombres' => 'Ana',
            'apellidos' => 'Quispe',
            'procedencia' => 'Potosí',
        ]);
        Pasajero::create([
            'ci_pasajero' => '22222222',
            'nombres' => 'Luis',
            'apellidos' => 'Condori',
            'procedencia' => 'Sucre',
        ]);

        $this->getJson('/api/v1/pasajeros?q=Potosí')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.query', 'Potosí')
            ->assertJsonPath('data.0.ci_pasajero', '11111111');

        $this->getJson('/api/v1/pasajeros?q=Condori')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.ci_pasajero', '22222222');
    }

    public function test_passenger_crud_flow(): void
    {
        $this->authenticate();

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
        $this->authenticate();

        $this->postJson('/api/v1/pasajeros', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ci_pasajero', 'nombres', 'apellidos']);
    }

    public function test_missing_resource_returns_404_json(): void
    {
        $this->authenticate();

        $this->getJson('/api/v1/pasajeros/00000000')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
