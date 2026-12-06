<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Location;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $santaLucia = Location::where('slug', 'santa-lucia')->first();
        $ojojona = Location::where('slug', 'ojojona')->first();

        $events = [
            [$santaLucia, 'Cena de Nochebuena', 'Menú especial para compartir en familia. Reserva con anticipación.', '2026-12-24 18:00:00'],
            [$santaLucia, 'Despedida de año', 'Cena y música para recibir el año nuevo.', '2026-12-31 19:00:00'],
            [$ojojona, 'Almuerzo navideño', 'Parrillada y platillos de temporada en el jardín.', '2026-12-25 12:00:00'],
            [$ojojona, 'Tarde de juegos y atardecer', 'Actividades para toda la familia en el área de juegos.', '2026-12-27 15:00:00'],
        ];

        foreach ($events as [$location, $title, $description, $startsAt]) {
            Event::updateOrCreate(
                ['location_id' => $location->id, 'title' => $title],
                ['description' => $description, 'starts_at' => $startsAt]
            );
        }
    }
}