<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Location;
use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach (['Entradas', 'Platos fuertes', 'Bebidas', 'Postres'] as $i => $name) {
            $categories[$name] = MenuCategory::updateOrCreate(['name' => $name], ['sort_order' => $i + 1]);
        }

        $santaLucia = Location::where('slug', 'santa-lucia')->firstOrFail();
        $ojojona = Location::where('slug', 'ojojona')->firstOrFail();

        // categoría, nombre, descripción, precio Santa Lucía, precio Ojojona (null = no se sirve)
        $menu = [
            ['Entradas', 'Baleadas', 'Tortilla de harina con frijoles, queso y crema.', 40, 45],
            ['Entradas', 'Nachos con queso', 'Totopos con queso fundido.', 85, 90],
            ['Platos fuertes', 'Pollo a la plancha', 'Con guarnición del día.', 150, 160],
            ['Platos fuertes', 'Churrasco', 'Corte de res con chimichurri.', 220, null],
            ['Platos fuertes', 'Pescado frito', 'Con tajadas y ensalada.', 190, null],
            ['Platos fuertes', 'Sopa de mondongo', 'Receta tradicional.', null, 130],
            ['Bebidas', 'Limonada', null, 35, 40],
            ['Bebidas', 'Fresco natural', null, 30, 35],
            ['Bebidas', 'Café', null, 25, 25],
            ['Postres', 'Tres leches', null, 60, 65],
            ['Postres', 'Flan', null, 45, 50],
        ];

        foreach ($menu as [$category, $name, $description, $priceSL, $priceOJ]) {
            $dish = Dish::updateOrCreate(
                ['name' => $name, 'menu_category_id' => $categories[$category]->id],
                ['description' => $description],
            );

            if ($priceSL !== null) {
                $santaLucia->dishes()->syncWithoutDetaching([$dish->id => ['price' => $priceSL]]);
            }
            if ($priceOJ !== null) {
                $ojojona->dishes()->syncWithoutDetaching([$dish->id => ['price' => $priceOJ]]);
            }
        }
    }
}