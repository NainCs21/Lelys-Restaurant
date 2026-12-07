<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisponibilidadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->loadMenu();
    }

    private function platoEnAmbasLocalidades(): Dish
    {
        return Dish::whereHas('locations', fn ($q) => $q->where('slug', 'santa-lucia')->whereNotNull('dish_location.price'))
            ->whereHas('locations', fn ($q) => $q->where('slug', 'ojojona')->whereNotNull('dish_location.price'))
            ->firstOrFail();
    }

    public function test_un_plato_deshabilitado_en_ojojona_sigue_visible_en_santa_lucia(): void
    {
        $dish = $this->platoEnAmbasLocalidades();
        $ojojona = Location::where('slug', 'ojojona')->first();

        $this->get('/ojojona/menu')->assertSee($dish->name);

        $dish->locations()->updateExistingPivot($ojojona->id, ['is_available' => false]);

        $this->get('/ojojona/menu')->assertDontSee($dish->name);
        $this->get('/santa-lucia/menu')->assertSee($dish->name);
    }

    public function test_un_plato_vuelve_a_aparecer_al_habilitarlo(): void
    {
        $dish = $this->platoEnAmbasLocalidades();
        $ojojona = Location::where('slug', 'ojojona')->first();

        $dish->locations()->updateExistingPivot($ojojona->id, ['is_available' => false]);
        $dish->locations()->updateExistingPivot($ojojona->id, ['is_available' => true]);

        $this->get('/ojojona/menu')->assertSee($dish->name);
    }

    public function test_una_categoria_deshabilitada_en_una_localidad_oculta_sus_platos_solo_alli(): void
    {
        $dish = $this->platoEnAmbasLocalidades();
        $category = $dish->category;
        $ojojona = Location::where('slug', 'ojojona')->first();

        $category->locations()->syncWithoutDetaching([$ojojona->id => ['is_available' => false]]);

        $this->get('/ojojona/menu')
            ->assertDontSee($dish->name)
            ->assertDontSee('id="cat-'.str($category->name)->slug().'"', false);
        $this->get('/santa-lucia/menu')->assertSee($dish->name);
    }

    public function test_una_categoria_sin_registro_de_disponibilidad_se_muestra(): void
    {
        $dish = $this->platoEnAmbasLocalidades();

        $this->assertDatabaseMissing('menu_category_location', ['menu_category_id' => $dish->menu_category_id]);
        $this->get('/ojojona/menu')->assertSee($dish->name);
    }

    public function test_un_plato_deshabilitado_no_se_puede_pedir(): void
    {
        $dish = $this->platoEnAmbasLocalidades();
        $ojojona = Location::where('slug', 'ojojona')->first();

        $dish->locations()->updateExistingPivot($ojojona->id, ['is_available' => false]);

        $this->post('/ojojona/pedido', [
            'customer' => 'Ana',
            'items' => [$dish->id => 2],
        ])->assertSessionHasErrors('items');
    }

    public function test_un_plato_habilitado_se_puede_pedir(): void
    {
        $dish = $this->platoEnAmbasLocalidades();

        $this->post('/ojojona/pedido', [
            'customer' => 'Ana',
            'items' => [$dish->id => 1],
        ])->assertRedirectContains('wa.me');
    }
}