<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        config([
            'lelys.locations.santa-lucia.whatsapp' => '50411111111',
            'lelys.locations.ojojona.whatsapp' => '50422222222',
        ]);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'customer' => 'Carlos',
            'date' => now()->addDays(5)->toDateString(),
            'time' => '18:00',
            'people' => 30,
            'event_type' => 'Cumpleaños',
            'notes' => 'Con decoración',
        ], $overrides);
    }

    public function test_el_formulario_de_reserva_carga_en_ambas_localidades(): void
    {
        $this->get('/santa-lucia/reservar-local')->assertOk()->assertSee('Reservar local en Santa Lucía');
        $this->get('/ojojona/reservar-local')->assertOk()->assertSee('Reservar local en Ojojona');
    }

    public function test_una_reserva_valida_redirige_a_whatsapp_con_los_datos(): void
    {
        $response = $this->post('/ojojona/reservar-local', $this->validData());

        $response->assertRedirectContains('wa.me/50422222222');

        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertStringContainsString('Reserva de local LELYS - Ojojona', $query['text']);
        $this->assertStringContainsString('Nombre: Carlos', $query['text']);
        $this->assertStringContainsString('Hora: 18:00', $query['text']);
        $this->assertStringContainsString('Personas: 30', $query['text']);
        $this->assertStringContainsString('Tipo de evento: Cumpleaños', $query['text']);
    }

    public function test_no_se_permite_una_fecha_pasada(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->validData([
            'date' => now()->subDay()->toDateString(),
        ]))->assertSessionHasErrors('date');
    }

    public function test_el_tipo_de_evento_debe_ser_de_la_lista(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->validData([
            'event_type' => 'Inventado',
        ]))->assertSessionHasErrors('event_type');
    }

    public function test_la_cantidad_de_personas_debe_ser_al_menos_uno(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->validData([
            'people' => 0,
        ]))->assertSessionHasErrors('people');
    }

    public function test_el_nombre_es_obligatorio(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->validData([
            'customer' => '',
        ]))->assertSessionHasErrors('customer');
    }
}