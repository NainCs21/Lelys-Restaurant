<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_la_pantalla_inicial_muestra_las_dos_localidades(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Santa Lucía')
            ->assertSee('Ojojona');
    }

    public function test_elegir_una_localidad_la_guarda_en_la_sesion(): void
    {
        $this->get('/ojojona')
            ->assertOk()
            ->assertSee('Ojojona');

        $this->assertSame('ojojona', session('location'));
    }

    public function test_una_localidad_desconocida_devuelve_404(): void
    {
        $this->get('/otra-sede')->assertNotFound();
    }
}