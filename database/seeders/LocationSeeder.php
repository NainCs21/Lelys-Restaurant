<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::updateOrCreate(['slug' => 'santa-lucia'], [
            'name' => 'Santa Lucía',
            'description' => 'Restaurante, chorizos y pinchos en un ambiente acogedor para compartir.',
            'address' => 'Santa Lucía F.M., Barrio El Centro, frente al parque municipal',
            'is_reference' => false,
        ]);

        Location::updateOrCreate(['slug' => 'ojojona'], [
            'name' => 'Ojojona',
            'description' => 'Sede de Ojojona, con área de juegos y un ambiente familiar.',
            'address' => 'Barrio El Junquillo, 150 metros pasando el Hospital',
            'is_reference' => false,
        ]);
    }
}