<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/pedido', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('/pedido', [PedidoController::class, 'store'])->name('pedidos.store');

Route::get('/reservar-local', [ReservaController::class, 'create'])->name('reservas.create');
Route::post('/reservar-local', [ReservaController::class, 'store'])->name('reservas.store');