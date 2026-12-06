<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Location;

class EventoController extends Controller
{
    public function index(Location $location)
    {
        $events = Event::where('location_id', $location->id)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        return view('eventos.index', ['events' => $events]);
    }
}