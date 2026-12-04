<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_the_dashboard_loads_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Panel de control');
    }

    public function test_the_passengers_module_loads_successfully(): void
    {
        $this->get('/pasajeros')->assertOk()->assertSee('Pasajeros');
    }

    public function test_the_api_console_loads_the_vue_mount_point(): void
    {
        $this->get('/consulta')
            ->assertOk()
            ->assertSee('id="consulta-app"', false)
            ->assertSee('data-endpoint', false);
    }
}
