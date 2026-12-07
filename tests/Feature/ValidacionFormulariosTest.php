<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidacionFormulariosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function reserva(array $override = []): array
    {
        return array_merge([
            'customer' => 'Maria Lopez',
            'date' => now()->addDays(5)->toDateString(),
            'time' => '18:00',
            'people' => 50,
            'event_type' => 'Cumpleaños',
            'notes' => '',
        ], $override);
    }

    public function test_reserva_valida_redirige_a_whatsapp(): void
    {
        foreach (['santa-lucia', 'ojojona'] as $loc) {
            $this->post("/$loc/reservar-local", $this->reserva())->assertRedirect();
        }
    }

    public function test_reserva_rechaza_mas_de_800_personas(): void
    {
        foreach (['santa-lucia', 'ojojona'] as $loc) {
            $this->post("/$loc/reservar-local", $this->reserva(['people' => 801]))
                ->assertSessionHasErrors('people');
        }
    }

    public function test_reserva_acepta_800_personas(): void
    {
        $this->post('/ojojona/reservar-local', $this->reserva(['people' => 800]))
            ->assertSessionHasNoErrors();
    }

    public function test_reserva_rechaza_numeros_en_el_nombre(): void
    {
        foreach (['santa-lucia', 'ojojona'] as $loc) {
            $this->post("/$loc/reservar-local", $this->reserva(['customer' => 'Maria 123']))
                ->assertSessionHasErrors('customer');
        }
    }

    public function test_reserva_rechaza_fecha_con_anio_de_seis_digitos(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->reserva(['date' => '275760-09-13']))
            ->assertSessionHasErrors('date');
    }

    public function test_reserva_rechaza_fecha_mayor_a_un_anio(): void
    {
        $this->post('/santa-lucia/reservar-local', $this->reserva(['date' => now()->addYears(3)->toDateString()]))
            ->assertSessionHasErrors('date');
    }

    public function test_pedido_rechaza_numeros_en_el_nombre(): void
    {
        foreach (['santa-lucia', 'ojojona'] as $loc) {
            $this->post("/$loc/pedido", ['customer' => 'Juan 99', 'items' => []])
                ->assertSessionHasErrors('customer');
        }
    }

    public function test_marca_se_muestra_como_lelys_con_apostrofe(): void
    {
        $this->get('/santa-lucia')->assertSee('LELY’S', false);
    }
}