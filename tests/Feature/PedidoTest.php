<?php

namespace Tests\Feature;

use App\Models\Dish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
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

    private function whatsappMessage($response): string
    {
        $url = $response->headers->get('Location');
        parse_str(parse_url($url, PHP_URL_QUERY), $query);

        return $query['text'];
    }

    public function test_el_formulario_muestra_los_platos_de_la_localidad(): void
    {
        $this->get('/santa-lucia/pedido')
            ->assertOk()
            ->assertSee('Churrasco')
            ->assertDontSee('Sopa de mondongo')
            ->assertSee('sin delivery');

        $this->get('/ojojona/pedido')
            ->assertOk()
            ->assertSee('Sopa de mondongo')
            ->assertDontSee('Churrasco');
    }

    public function test_el_navbar_muestra_los_enlaces_de_pedidos_y_reservas(): void
    {
        $this->get('/ojojona')
            ->assertSee('Pedidos')
            ->assertSee('Reservar local');
    }

    public function test_el_nombre_es_obligatorio(): void
    {
        $dish = Dish::where('name', 'Baleadas')->first();

        $this->post('/santa-lucia/pedido', ['items' => [$dish->id => 1]])
            ->assertSessionHasErrors('customer');
    }

    public function test_hay_que_elegir_al_menos_un_plato(): void
    {
        $dish = Dish::where('name', 'Baleadas')->first();

        $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$dish->id => 0],
        ])->assertSessionHasErrors('items');
    }

    public function test_la_cantidad_maxima_por_plato_es_20(): void
    {
        $dish = Dish::where('name', 'Baleadas')->first();

        $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$dish->id => 21],
        ])->assertSessionHasErrors('items.'.$dish->id);
    }

    public function test_un_pedido_valido_redirige_a_whatsapp_con_el_detalle(): void
    {
        $baleadas = Dish::where('name', 'Baleadas')->first();
        $limonada = Dish::where('name', 'Limonada')->first();

        $response = $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$baleadas->id => 2, $limonada->id => 1],
            'notes' => 'Sin cebolla',
        ]);

        $response->assertRedirectContains('wa.me/50411111111');

        $message = $this->whatsappMessage($response);

        $this->assertStringContainsString('Pedido LELYS - Santa Lucía', $message);
        $this->assertStringContainsString('Cliente: Maria', $message);
        $this->assertStringContainsString('2 x Baleadas', $message);
        $this->assertStringContainsString('Total: L 115.00', $message);
        $this->assertStringContainsString('sin delivery', $message);
        $this->assertStringContainsString('Notas: Sin cebolla', $message);
    }

    public function test_el_pedido_usa_el_precio_de_la_localidad(): void
    {
        $baleadas = Dish::where('name', 'Baleadas')->first();

        $response = $this->post('/ojojona/pedido', [
            'customer' => 'Carlos',
            'items' => [$baleadas->id => 2],
        ]);

        $response->assertRedirectContains('wa.me/50422222222');
        $this->assertStringContainsString('Total: L 90.00', $this->whatsappMessage($response));
    }

    public function test_un_plato_que_no_es_de_la_localidad_se_ignora(): void
    {
        $churrasco = Dish::where('name', 'Churrasco')->first();

        $this->post('/ojojona/pedido', [
            'customer' => 'Carlos',
            'items' => [$churrasco->id => 1],
        ])->assertSessionHasErrors('items');
    }
}