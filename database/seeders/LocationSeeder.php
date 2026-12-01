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
            'description' => 'Nuestro menú oficial, para compartir en un ambiente acogedor.',
            'address' => 'Dirección por confirmar',
            'is_reference' => false,
        ]);

        Location::updateOrCreate(['slug' => 'ojojona'], [
            'name' => 'Ojojona',
            'description' => 'Sede de Ojojona. Su menú es de referencia, basado en el de Santa Lucía.',
            'address' => 'Dirección por confirmar',
            'is_reference' => true,
        ]);
    }
}