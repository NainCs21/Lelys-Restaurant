<?php

namespace App\Http\Controllers;

use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        return view('locations.select', [
            'locations' => Location::orderBy('id')->get(),
        ]);
    }
}