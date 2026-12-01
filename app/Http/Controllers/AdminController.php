<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Location;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'locationsCount' => Location::count(),
            'dishesCount' => Dish::count(),
            'clientsCount' => User::where('role', User::ROLE_CLIENT)->count(),
            'locations' => Location::withCount('dishes')->orderBy('id')->get(),
        ]);
    }
}