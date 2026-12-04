<?php

namespace App\Http\Controllers\Api;

use App\Models\DetalleBoleto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DetalleBoletoController extends ResourceController
{
    protected array $relations = ['boleto', 'pasajero', 'viaje', 'asiento'];

    protected array $searchable = ['ci_pasajero'];

    protected function model(): string
    {
        return DetalleBoleto::class;
    }

    protected function primaryKey(): string
    {
        return 'id_detalle';
    }

    protected function rules(Request $request, ?string $id = null): array
    {
        $idBoleto = $request->input('id_boleto');
        $ciPasajero = $request->input('ci_pasajero');
        $idViaje = $request->input('id_viaje');
        $idAsiento = $request->input('id_asiento');

        return [
            'id_boleto' => [
                'required',
                'integer',
                'exists:boleto,id_boleto',
                Rule::unique('detalle_boleto', 'ci_pasajero')
                    ->where(fn ($query) => $query->where('id_boleto', $idBoleto))
                    ->ignore($id, 'id_detalle'),
            ],
            'ci_pasajero' => ['required', 'string', 'max:20', 'exists:pasajero,ci_pasajero'],
            'id_viaje' => [
                'required',
                'integer',
                'exists:viaje,id_viaje',
                Rule::unique('detalle_boleto', 'id_asiento')
                    ->where(fn ($query) => $query->where('id_viaje', $idViaje))
                    ->ignore($id, 'id_detalle'),
            ],
            'id_asiento' => ['required', 'integer', 'exists:asiento,id_asiento'],
            'monto' => ['required', 'numeric', 'min:0'],
        ];
    }
}
