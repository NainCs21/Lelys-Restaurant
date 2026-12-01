<?php

namespace App\Http\Controllers;

use App\Models\Location;

class HomeController extends Controller
{
    public function show(Location $location)
    {
        return view('home');
    }
}