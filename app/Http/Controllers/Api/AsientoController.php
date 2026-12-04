<?php

namespace App\Http\Controllers\Api;

use App\Models\Asiento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsientoController extends ResourceController
{
    protected array $relations = ['bus'];

    protected array $searchable = ['placa', 'ubicacion'];

    protected function model(): string
    {
        return Asiento::class;
    }

    protected function primaryKey(): string
    {
        return 'id_asiento';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        $placa = (string) $request->input('placa');

        return [
            'nro_asiento' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('asiento', 'nro_asiento')
                    ->where(fn ($query) => $query->where('placa', $placa))
                    ->ignore($id, 'id_asiento'),
            ],
            'piso' => ['required', 'integer', 'min:1'],
            'ubicacion' => ['required', 'string', 'max:30'],
            'placa' => ['required', 'string', 'max:15', 'exists:bus,placa'],
        ];
    }
}
