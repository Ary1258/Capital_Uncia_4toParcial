<?php

namespace App\Http\Controllers\Api;

use App\Models\Boleto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BoletoController extends ResourceController
{
    protected array $relations = ['viaje'];

    protected array $searchable = ['nro_control', 'estado'];

    protected function model(): string
    {
        return Boleto::class;
    }

    protected function primaryKey(): string
    {
        return 'id_boleto';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        return [
            'nro_control' => [
                'required',
                'string',
                'max:30',
                Rule::unique('boleto', 'nro_control')->ignore($id, 'id_boleto'),
            ],
            'fecha_compra' => ['nullable', 'date'],
            'monto_total' => ['required', 'numeric', 'min:0'],
            'estado' => ['nullable', 'string', 'max:20'],
            'id_viaje' => ['required', 'integer', 'exists:viaje,id_viaje'],
        ];
    }
}
