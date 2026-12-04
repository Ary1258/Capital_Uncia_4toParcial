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
| JSON only, rate limited to 60 requests/min per client (throttle:60,1).
| /salud is public (health check de Render). El resto exige sesión web o
| token Bearer (middleware api.auth). Route names use the "api.v1." prefix.
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::get('/salud', [ApiController::class, 'health'])->name('salud');

        Route::middleware('api.auth')->group(function () {
            Route::apiResource('pasajeros', PasajeroController::class)->names('pasajeros');
            Route::apiResource('empresas', EmpresaController::class)->names('empresas');
            Route::apiResource('buses', BusController::class)->names('buses');
            Route::apiResource('asientos', AsientoController::class)->names('asientos');
            Route::apiResource('viajes', ViajeController::class)->names('viajes');
            Route::apiResource('boletos', BoletoController::class)->names('boletos');
            Route::apiResource('detalle-boletos', DetalleBoletoController::class)->names('detalle-boletos');
        });
    });
