<?php

namespace App\Http\Controllers\Api;

use App\Models\Pasajero;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasajeroController extends ResourceController
{
    protected array $relations = ['detalles'];

    protected array $searchable = ['ci_pasajero', 'nombres', 'apellidos', 'telefono', 'procedencia'];

    protected function model(): string
    {
        return Pasajero::class;
    }

    protected function primaryKey(): string
    {
        return 'ci_pasajero';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        return [
            'ci_pasajero' => [
                $id === null ? 'required' : 'sometimes',
                'string',
                'max:20',
                Rule::unique('pasajero', 'ci_pasajero')->ignore($id, 'ci_pasajero'),
            ],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'edad' => ['nullable', 'integer', 'min:1'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'genero' => ['nullable', 'string', 'max:20'],
            'procedencia' => ['nullable', 'string', 'max:100'],
        ];
    }
}
