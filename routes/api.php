<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AsientoController;
use App\Http\Controllers\Api\BoletoController;
use App\Http\Controllers\Api\BusController;
use App\Http\Controllers\Api\DetalleBoletoController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PasajeroController;
use App\Http\Controllers\Api\ViajeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------
|
| All routes are stateless, JSON only and rate limited to 60 requests/min
| per client (throttle:60,1). Route names use the "api.v1." prefix so they
| never collide with the web (Blade) routes.
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::get('/salud', [ApiController::class, 'health'])->name('salud');

        Route::apiResource('pasajeros', PasajeroController::class)->names('pasajeros');
        Route::apiResource('empresas', EmpresaController::class)->names('empresas');
        Route::apiResource('buses', BusController::class)->names('buses');
        Route::apiResource('asientos', AsientoController::class)->names('asientos');
        Route::apiResource('viajes', ViajeController::class)->names('viajes');
        Route::apiResource('boletos', BoletoController::class)->names('boletos');
        Route::apiResource('detalle-boletos', DetalleBoletoController::class)->names('detalle-boletos');
    });
