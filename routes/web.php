<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pasajeros');

Route::resource('pasajeros', App\Http\Controllers\PasajeroController::class)
    ->parameters(['pasajeros' => 'ci_pasajero']);
