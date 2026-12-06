<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visitante_es_enviado_al_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_un_cliente_recibe_403(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_un_administrador_ve_el_panel_con_los_datos_del_sitio(): void
    {
        $this->seed();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Panel de administración')
            ->assertSee('Platos por localidad')
            ->assertSee('Santa Lucía')
            ->assertSee('Ojojona');
    }

    public function test_el_seeder_crea_el_administrador_de_prueba(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@lelys.test')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
    }

    public function test_un_cliente_no_es_administrador(): void
    {
        $this->assertFalse(User::factory()->make()->isAdmin());
        $this->assertTrue(User::factory()->admin()->make()->isAdmin());
    }
}