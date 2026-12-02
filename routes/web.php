<?php

use App\Http\Controllers\AsientoController;
use App\Http\Controllers\BoletoController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetalleBoletoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\ViajeController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('pasajeros', PasajeroController::class)
    ->parameters(['pasajeros' => 'ci_pasajero'])
    ->except('show');

Route::resource('empresas', EmpresaController::class)->except('show');

Route::resource('buses', BusController::class)
    ->parameters(['buses' => 'bus'])
    ->except('show');

Route::resource('asientos', AsientoController::class)->except('show');

Route::resource('viajes', ViajeController::class)->except('show');

Route::resource('boletos', BoletoController::class);

Route::resource('detalle-boletos', DetalleBoletoController::class)
    ->parameters(['detalle-boletos' => 'detalle_boleto'])
    ->except('show');
