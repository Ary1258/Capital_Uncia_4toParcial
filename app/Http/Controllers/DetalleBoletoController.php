<?php

namespace App\Http\Controllers;

use App\Models\Asiento;
use App\Models\Boleto;
use App\Models\DetalleBoleto;
use App\Models\Pasajero;
use App\Models\Viaje;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DetalleBoletoController extends Controller
{
    public function index()
    {
        $detalles = DetalleBoleto::with(['boleto', 'pasajero', 'viaje', 'asiento'])
            ->orderByDesc('id_detalle')
            ->paginate(15);

        return view('detalle-boletos.index', compact('detalles'));
    }

    public function create()
    {
        return view('detalle-boletos.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateDetalle($request);

        if ($error = $this->asientoPerteneceAlViaje($validated)) {
            return back()->withErrors(['id_asiento' => $error])->withInput();
        }

        DetalleBoleto::create($validated);

        return redirect()->route('detalle-boletos.index')
            ->with('success', 'Detalle de boleto registrado correctamente.');
    }

    public function edit(DetalleBoleto $detalleBoleto)
    {
        return view('detalle-boletos.edit', array_merge(
            ['detalle' => $detalleBoleto],
            $this->formData()
        ));
    }

    public function update(Request $request, DetalleBoleto $detalleBoleto)
    {
        $validated = $this->validateDetalle($request, $detalleBoleto->id_detalle);

        if ($error = $this->asientoPerteneceAlViaje($validated)) {
            return back()->withErrors(['id_asiento' => $error])->withInput();
        }

        $detalleBoleto->update($validated);

        return redirect()->route('detalle-boletos.index')
            ->with('success', 'Detalle de boleto actualizado correctamente.');
    }

    public function destroy(DetalleBoleto $detalleBoleto)
    {
        try {
            $detalleBoleto->delete();
        } catch (QueryException) {
            return redirect()->route('detalle-boletos.index')
                ->with('error', 'No se puede eliminar: el detalle tiene registros relacionados.');
        }

        return redirect()->route('detalle-boletos.index')
            ->with('success', 'Detalle de boleto eliminado correctamente.');
    }

    private function formData(): array
    {
        return [
            'boletos' => Boleto::orderByDesc('id_boleto')->get(),
            'pasajeros' => Pasajero::orderBy('nombres')->get(),
            'viajes' => Viaje::with('bus')->orderByDesc('fecha_partida')->get(),
            'asientos' => Asiento::with('bus')->orderBy('placa')->orderBy('nro_asiento')->get(),
        ];
    }

    private function validateDetalle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'id_boleto' => ['required', 'integer', 'exists:boleto,id_boleto'],
            'ci_pasajero' => [
                'required', 'string', 'exists:pasajero,ci_pasajero',
                Rule::unique('detalle_boleto', 'ci_pasajero')
                    ->where(fn ($query) => $query->where('id_boleto', $request->input('id_boleto')))
                    ->ignore($ignoreId, 'id_detalle'),
            ],
            'id_viaje' => ['required', 'integer', 'exists:viaje,id_viaje'],
            'id_asiento' => [
                'required', 'integer', 'exists:asiento,id_asiento',
                Rule::unique('detalle_boleto', 'id_asiento')
                    ->where(fn ($query) => $query->where('id_viaje', $request->input('id_viaje')))
                    ->ignore($ignoreId, 'id_detalle'),
            ],
            'monto' => ['required', 'numeric', 'min:0'],
        ], [
            'ci_pasajero.unique' => 'Ese pasajero ya está registrado en este boleto.',
            'id_asiento.unique' => 'Ese asiento ya está ocupado en este viaje.',
        ]);
    }

    private function asientoPerteneceAlViaje(array $data): ?string
    {
        $viaje = Viaje::find($data['id_viaje']);
        $asiento = Asiento::find($data['id_asiento']);

        if ($viaje && $asiento && $viaje->placa !== $asiento->placa) {
            return 'El asiento seleccionado no pertenece al bus del viaje.';
        }

        return null;
    }
}
