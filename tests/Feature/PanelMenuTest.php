<?php

namespace Tests\Feature;

use App\Filament\Panel\Resources\MenuCategories\MenuCategoryResource;
use App\Models\Dish;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->loadMenu();
    }

    public function test_un_invitado_va_al_login_del_panel(): void
    {
        $this->get('/panel')->assertRedirect('/panel/login');
    }

    public function test_un_cliente_no_puede_entrar_al_panel(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/panel')
            ->assertForbidden();
    }

    public function test_el_administrador_ve_platos_y_categorias(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/panel/dishes')->assertOk();
        $this->actingAs($admin)->get('/panel/menu-categories')->assertOk();
    }

       public function test_el_administrador_abre_la_edicion_de_un_plato(): void
    {
        $admin = User::factory()->admin()->create();
        $dish = Dish::where('name', 'Sopa de res')->firstOrFail();

        $this->actingAs($admin)
            ->get("/panel/dishes/{$dish->id}/edit")
            ->assertOk()
            ->assertSee('Sopa de res')
            ->assertSee('LocationsRelationManager', false);
    }

    public function test_un_cambio_de_precio_aparece_en_el_menu_publico(): void
    {
        $dish = Dish::where('name', 'Sopa de res')->firstOrFail();
        $ojojona = Location::where('slug', 'ojojona')->firstOrFail();

        $dish->locations()->updateExistingPivot($ojojona->id, ['price' => 199]);

        $this->get('/ojojona/menu')->assertSee('L 199.00');
    }

    public function test_una_categoria_con_platos_no_se_puede_borrar(): void
    {
        $dish = Dish::firstOrFail();

        $this->assertFalse(MenuCategoryResource::canDelete($dish->category));
    }
}