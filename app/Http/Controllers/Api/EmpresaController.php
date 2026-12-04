<?php

namespace App\Http\Controllers\Api;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends ResourceController
{
    protected array $relations = ['buses'];

    protected array $searchable = ['nombre_empresa', 'oficina', 'telefono'];

    protected function model(): string
    {
        return Empresa::class;
    }

    protected function primaryKey(): string
    {
        return 'id_empresa';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        return [
            'nombre_empresa' => ['required', 'string', 'max:100'],
            'oficina' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];
    }
}
