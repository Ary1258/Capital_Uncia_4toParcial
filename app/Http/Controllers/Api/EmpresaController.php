<?php

namespace App\Http\Controllers\Api;

use App\Models\Empresa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpresaController extends ResourceController
{
    protected array $relations = ['buses', 'oficinas'];

    protected array $searchable = ['nombre_empresa', 'telefono', 'oficinas.ciudad'];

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
            'telefono' => ['nullable', 'string', 'max:20'],
            'oficinas' => ['required', 'array', 'min:1'],
            'oficinas.*.ciudad' => ['required', 'string', 'max:100', 'distinct'],
            'oficinas.*.direccion' => ['nullable', 'string', 'max:150'],
            'oficinas.*.telefono' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules($request));
        $oficinas = $data['oficinas'];
        unset($data['oficinas']);

        $record = DB::transaction(function () use ($data, $oficinas) {
            $empresa = Empresa::create($data);
            $empresa->oficinas()->createMany($oficinas);

            return $empresa;
        });

        return response()->json(
            ['data' => $record->fresh($this->relations)],
            201,
            ['Location' => $request->url().'/'.$record->getKey()]
        );
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $record = Empresa::query()->findOrFail($id);
        $data = $request->validate($this->rules($request, (string) $record->getKey()));
        $oficinas = $data['oficinas'] ?? null;
        unset($data['oficinas'], $data[$this->primaryKey()]);

        DB::transaction(function () use ($record, $data, $oficinas): void {
            $record->fill($data)->save();

            if ($oficinas !== null) {
                $record->oficinas()->delete();
                $record->oficinas()->createMany($oficinas);
            }
        });

        return response()->json(['data' => $record->fresh($this->relations)]);
    }
}
