<?php

namespace App\Http\Controllers\Api;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusController extends ResourceController
{
    protected array $relations = ['empresa'];

    protected array $searchable = ['placa', 'propietario', 'tipo_bus'];

    protected function model(): string
    {
        return Bus::class;
    }

    protected function primaryKey(): string
    {
        return 'placa';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        return [
            'placa' => [
                $id === null ? 'required' : 'sometimes',
                'string',
                'max:15',
                Rule::unique('bus', 'placa')->ignore($id, 'placa'),
            ],
            'propietario' => ['required', 'string', 'max:100'],
            'tipo_bus' => ['required', 'string', 'max:50'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'id_empresa' => ['required', 'integer', 'exists:empresa,id_empresa'],
        ];
    }
}
