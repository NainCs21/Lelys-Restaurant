<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function crearEvento(string $slug, string $titulo, $fecha): Event
    {
        return Event::create([
            'location_id' => Location::where('slug', $slug)->first()->id,
            'title' => $titulo,
            'description' => 'Descripción de prueba',
            'starts_at' => $fecha,
        ]);
    }

    public function test_cada_localidad_muestra_solo_sus_eventos(): void
    {
        $this->crearEvento('santa-lucia', 'Feria de Santa Lucia', now()->addDays(10));
        $this->crearEvento('ojojona', 'Festival de Ojojona', now()->addDays(10));

        $this->get('/santa-lucia/eventos')
            ->assertOk()
            ->assertSee('Feria de Santa Lucia')
            ->assertDontSee('Festival de Ojojona');

        $this->get('/ojojona/eventos')
            ->assertOk()
            ->assertSee('Festival de Ojojona')
            ->assertDontSee('Feria de Santa Lucia');
    }

    public function test_los_eventos_pasados_no_se_muestran(): void
    {
        $this->crearEvento('ojojona', 'Evento ya pasado', now()->subDays(3));
        $this->crearEvento('ojojona', 'Evento proximo', now()->addDays(3));

        $this->get('/ojojona/eventos')
            ->assertSee('Evento proximo')
            ->assertDontSee('Evento ya pasado');
    }

    public function test_los_eventos_se_ordenan_por_fecha(): void
    {
        $this->crearEvento('ojojona', 'Segundo evento', now()->addDays(20));
        $this->crearEvento('ojojona', 'Primer evento', now()->addDays(5));

        $this->get('/ojojona/eventos')
            ->assertSeeInOrder(['Primer evento', 'Segundo evento']);
    }

    public function test_sin_eventos_se_muestra_un_mensaje(): void
    {
        Event::query()->delete();

        $this->get('/santa-lucia/eventos')
            ->assertOk()
            ->assertSee('No hay eventos próximos');
    }

    public function test_el_navbar_muestra_el_enlace_de_eventos(): void
    {
        $this->get('/ojojona')->assertSee('Eventos');
    }
}