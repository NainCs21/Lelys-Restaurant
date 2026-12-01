<?php

use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

Route::get('/pedido', [PedidoController::class, 'create'])->name('pedidos.create');