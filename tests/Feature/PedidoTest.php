<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->loadMenu();

        config([
            'lelys.locations.santa-lucia.whatsapp' => '50411111111',
            'lelys.locations.ojojona.whatsapp' => '50422222222',
        ]);
    }

    private function dish(string $location, string $name): Dish
    {
        return Location::where('slug', $location)->firstOrFail()->dishes()->where('dishes.name', $name)->firstOrFail();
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
            ->assertSee('Plato de camarones al ajillo')
            ->assertDontSee('Plato de camarones en crema y vino blanco')
            ->assertSee('sin delivery');

        $this->get('/ojojona/pedido')
            ->assertOk()
            ->assertSee('Plato de camarones en crema y vino blanco')
            ->assertDontSee('Plato de camarones al ajillo');
    }

    public function test_los_platos_sin_monto_no_tienen_cantidad(): void
    {
        $pescado = $this->dish('santa-lucia', 'Pescado frito');

        $this->get('/santa-lucia/pedido')
            ->assertSee('Precio según tamaño')
            ->assertDontSee('name="items['.$pescado->id.']"', false);

        $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$pescado->id => 1],
        ])->assertSessionHasErrors('items');
    }

    public function test_el_navbar_muestra_los_enlaces_de_pedidos_y_reservas(): void
    {
        $this->get('/ojojona')
            ->assertSee('Pedidos')
            ->assertSee('Reservar local');
    }

    public function test_el_nombre_es_obligatorio(): void
    {
        $dish = $this->dish('santa-lucia', 'Anafre sencillo');

        $this->post('/santa-lucia/pedido', ['items' => [$dish->id => 1]])
            ->assertSessionHasErrors('customer');
    }

    public function test_hay_que_elegir_al_menos_un_plato(): void
    {
        $dish = $this->dish('santa-lucia', 'Anafre sencillo');

        $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$dish->id => 0],
        ])->assertSessionHasErrors('items');
    }

    public function test_la_cantidad_maxima_por_plato_es_20(): void
    {
        $dish = $this->dish('santa-lucia', 'Anafre sencillo');

        $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$dish->id => 21],
        ])->assertSessionHasErrors('items.'.$dish->id);
    }

    public function test_un_pedido_valido_redirige_a_whatsapp_con_el_detalle(): void
    {
        $anafre = $this->dish('santa-lucia', 'Anafre sencillo');
        $limonada = $this->dish('santa-lucia', 'Limonada');

        $response = $this->post('/santa-lucia/pedido', [
            'customer' => 'Maria',
            'items' => [$anafre->id => 2, $limonada->id => 1],
            'notes' => 'Sin cebolla',
        ]);

        $response->assertRedirectContains('wa.me/50411111111');

        $message = $this->whatsappMessage($response);

        $this->assertStringContainsString('Pedido LELYS - Santa Lucía', $message);
        $this->assertStringContainsString('Cliente: Maria', $message);
        $this->assertStringContainsString('2 x Anafre sencillo', $message);
        $this->assertStringContainsString('Total: L 450.00', $message);
        $this->assertStringContainsString('sin delivery', $message);
        $this->assertStringContainsString('Notas: Sin cebolla', $message);
    }

    public function test_el_pedido_usa_el_precio_de_la_localidad(): void
    {
        $queso = $this->dish('ojojona', 'Orden de queso');

        $response = $this->post('/ojojona/pedido', [
            'customer' => 'Carlos',
            'items' => [$queso->id => 2],
        ]);

        $response->assertRedirectContains('wa.me/50422222222');
        $this->assertStringContainsString('Total: L 30.00', $this->whatsappMessage($response));
    }

    public function test_un_plato_que_no_es_de_la_localidad_se_ignora(): void
    {
        $ajillo = $this->dish('santa-lucia', 'Plato de camarones al ajillo');

        $this->post('/ojojona/pedido', [
            'customer' => 'Carlos',
            'items' => [$ajillo->id => 1],
        ])->assertSessionHasErrors('items');
    }
}