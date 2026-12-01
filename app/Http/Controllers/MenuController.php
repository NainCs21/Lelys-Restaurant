<?php

namespace App\Http\Controllers;

use App\Models\Location;

class MenuController extends Controller
{
    public function __invoke(Location $location)
    {
        return view('menu', ['menu' => $location->menuByCategory()]);
    }
}