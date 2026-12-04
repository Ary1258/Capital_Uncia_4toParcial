<?php

namespace App\Http\Controllers\Api;

use App\Models\Viaje;
use Illuminate\Http\Request;

class ViajeController extends ResourceController
{
    protected array $relations = ['bus'];

    protected array $searchable = ['origen', 'destino', 'estado', 'placa'];

    protected function model(): string
    {
        return Viaje::class;
    }

    protected function primaryKey(): string
    {
        return 'id_viaje';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        return [
            'origen' => ['required', 'string', 'max:100'],
            'destino' => ['required', 'string', 'max:100'],
            'fecha_partida' => ['required', 'date'],
            'hora_salida' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'fecha_llegada' => ['nullable', 'date', 'after_or_equal:fecha_partida'],
            'hora_llegada' => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'placa' => ['required', 'string', 'max:15', 'exists:bus,placa'],
            'estado' => ['nullable', 'string', 'max:20'],
        ];
    }
}
