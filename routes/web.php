<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LocationController::class, 'index'])->name('locations.index');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

Route::prefix('{location}')
    ->where(['location' => 'santa-lucia|ojojona'])
    ->middleware('location')
    ->group(function () {
        Route::get('/', [HomeController::class, 'show'])->name('home');
        Route::get('/menu', MenuController::class)->name('menu');
        Route::get('/privacidad', fn () => view('legal.privacidad'))->name('privacidad');
        require __DIR__.'/pedidos.php';
        require __DIR__.'/eventos.php';
    });