<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_dashboard_loads_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Panel de control');
    }

    public function test_the_passengers_module_loads_successfully(): void
    {
        $this->get('/pasajeros')->assertOk()->assertSee('Pasajeros');
    }
}
