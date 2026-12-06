<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Location;

class HomeController extends Controller
{
    public function show(Location $location)
    {
        $events = class_exists(Event::class)
            ? Event::where('location_id', $location->id)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->take(3)
                ->get()
            : collect();

        return view('home', ['events' => $events]);
    }
}