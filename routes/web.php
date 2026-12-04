<?php

use App\Http\Controllers\AsientoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BoletoController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetalleBoletoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\ViajeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Autenticación (sesión web)
|--------------------------------------------------------------------------
|
| El sistema usa un único rol administrador. El usuario demo se crea con
| AdminUserSeeder y las credenciales están documentadas en README.md.
|
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel y CRUD web (requiere sesión)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::view('/consulta', 'api-demo')->name('api.demo');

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
});
