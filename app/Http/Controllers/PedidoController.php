<?php

namespace App\Http\Controllers;

use App\Models\Location;

class PedidoController extends Controller
{
    public function create(Location $location)
    {
        return view('pedidos.create', ['menu' => $location->menuByCategory()]);
    }
}