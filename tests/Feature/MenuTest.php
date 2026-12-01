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
    }

    public function test_santa_lucia_muestra_su_menu_sin_aviso_de_referencia(): void
    {
        $this->get('/santa-lucia/menu')
            ->assertOk()
            ->assertSee('Churrasco')
            ->assertDontSee('Sopa de mondongo')
            ->assertDontSee('Precios de referencia');
    }

    public function test_ojojona_muestra_su_menu_con_aviso_de_referencia(): void
    {
        config(['lelys.locations.ojojona.whatsapp' => '50499999999']);

        $this->get('/ojojona/menu')
            ->assertOk()
            ->assertSee('Sopa de mondongo')
            ->assertDontSee('Churrasco')
            ->assertSee('Precios de referencia')
            ->assertSee('wa.me/50499999999', false);
    }

    public function test_el_enlace_de_whatsapp_codifica_el_mensaje(): void
    {
        config(['lelys.locations.ojojona.whatsapp' => '50499999999']);

        $url = Location::make(['slug' => 'ojojona'])->whatsappUrl('Hola mundo');

        $this->assertSame('https://wa.me/50499999999?text=Hola%20mundo', $url);
    }
}