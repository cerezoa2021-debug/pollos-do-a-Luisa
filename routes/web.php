<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\PedidoController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('empleados', EmpleadoController::class);
Route::resource('turnos', TurnoController::class);

Route::resource('inventarios', InventarioController::class);
Route::resource('detalle_pedidos', DetallePedidoController::class);
Route::resource('pedidos', PedidoController::class);