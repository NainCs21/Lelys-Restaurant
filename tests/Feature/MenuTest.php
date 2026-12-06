<?php

namespace Tests\Feature;

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->loadMenu();
    }

    public function test_santa_lucia_muestra_su_menu(): void
    {
        $this->get('/santa-lucia/menu')
            ->assertOk()
            ->assertSee('Plato de camarones al ajillo')
            ->assertSee('Sopa marinera')
            ->assertDontSee('Plato de camarones en crema y vino blanco')
            ->assertDontSee('Precios de referencia');
    }

    public function test_ojojona_muestra_su_propio_menu_sin_aviso_de_referencia(): void
    {
        $this->get('/ojojona/menu')
            ->assertOk()
            ->assertSee('Plato de camarones en crema y vino blanco')
            ->assertDontSee('Plato de camarones al ajillo')
            ->assertDontSee('Sopa marinera')
            ->assertDontSee('Precios de referencia');
    }

    public function test_los_platos_sin_monto_muestran_su_etiqueta(): void
    {
        $this->get('/santa-lucia/menu')->assertSee('Precio según tamaño');
    }

    public function test_los_licores_se_separan_por_presentacion(): void
    {
        $this->get('/santa-lucia/menu')
            ->assertSee('Ron Bacardi (doble)')
            ->assertSee('Ron Bacardi (botella)')
            ->assertSee('L 1,500.00');
    }

    public function test_el_menu_muestra_el_pdf_y_la_carta_de_cada_localidad(): void
    {
        $this->get('/santa-lucia/menu')
            ->assertSee('menus/menu-santa-lucia.pdf', false)
            ->assertSee('images/menu/santa-lucia/', false);

        $this->get('/ojojona/menu')
            ->assertSee('menus/menu-ojojona.pdf', false)
            ->assertSee('images/menu/ojojona/', false);
    }

    public function test_cada_localidad_tiene_su_boton_para_consultar_el_menu_por_whatsapp(): void
{
    config([
        'lelys.locations.santa-lucia.whatsapp' => '50411111111',
        'lelys.locations.ojojona.whatsapp' => '50422222222',
    ]);

    $this->get('/santa-lucia/menu')
        ->assertSee('Consultar el menú por WhatsApp')
        ->assertSee('wa.me/50411111111', false);

    $this->get('/ojojona/menu')
        ->assertSee('Consultar el menú por WhatsApp')
        ->assertSee('wa.me/50422222222', false);
}

public function test_el_coffeeshop_de_ojojona_es_solo_informativo(): void
{
    $this->get('/ojojona/menu')
        ->assertSee('Coffeeshop')
        ->assertSee('Frappe de Oreo')
        ->assertDontSee('Consultar</span>', false);

    $this->get('/ojojona/pedido')
        ->assertSee('Frappe de Oreo')
        ->assertSee('Solo informativo');
}
public function test_el_menu_y_el_pedido_advierten_que_los_precios_pueden_cambiar(): void
{
    $this->get('/ojojona/menu')->assertSee('Los precios pueden cambiar sin previo aviso');
    $this->get('/santa-lucia/pedido')->assertSee('Los precios pueden cambiar sin previo aviso');
}

public function test_la_pagina_de_privacidad_carga_en_ambas_localidades(): void
{
    $this->get('/santa-lucia/privacidad')->assertOk()->assertSee('Privacidad');
    $this->get('/ojojona/privacidad')->assertOk()->assertSee('no los guarda');
}

public function test_las_categorias_del_menu_son_plegables(): void
{
    $this->get('/santa-lucia/menu')
        ->assertSee('<details id="cat-sopas"', false)
        ->assertSee('<summary', false);
}

    public function test_el_enlace_de_whatsapp_codifica_el_mensaje(): void
    {
        config(['lelys.locations.ojojona.whatsapp' => '50499999999']);

        $url = Location::make(['slug' => 'ojojona'])->whatsappUrl('Hola mundo');

        $this->assertSame('https://wa.me/50499999999?text=Hola%20mundo', $url);
    }
}