<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use App\Models\Viaje;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BoletoController extends Controller
{
    public function index()
    {
        $boletos = Boleto::with('viaje.bus.empresa')
            ->orderByDesc('fecha_compra')
            ->paginate(10);

        return view('boletos.index', compact('boletos'));
    }

    public function create()
    {
        $viajes = Viaje::with('bus.empresa')->orderByDesc('fecha_partida')->get();

        return view('boletos.create', compact('viajes'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBoleto($request);

        $validated['fecha_compra'] = filled($validated['fecha_compra'] ?? null)
            ? Carbon::parse($validated['fecha_compra'])->format('Y-m-d H:i:s')
            : now()->format('Y-m-d H:i:s');

        Boleto::create($validated);

        return redirect()->route('boletos.index')
            ->with('success', 'Boleto registrado correctamente.');
    }

    public function show(Boleto $boleto)
    {
        $boleto->load(['viaje.bus.empresa', 'detalles.pasajero', 'detalles.asiento']);

        return view('boletos.show', compact('boleto'));
    }

    public function edit(Boleto $boleto)
    {
        $viajes = Viaje::with('bus.empresa')->orderByDesc('fecha_partida')->get();

        return view('boletos.edit', compact('boleto', 'viajes'));
    }

    public function update(Request $request, Boleto $boleto)
    {
        $validated = $this->validateBoleto($request, $boleto->id_boleto);

        $validated['fecha_compra'] = filled($validated['fecha_compra'] ?? null)
            ? Carbon::parse($validated['fecha_compra'])->format('Y-m-d H:i:s')
            : $boleto->fecha_compra;

        $boleto->update($validated);

        return redirect()->route('boletos.index')
            ->with('success', 'Boleto actualizado correctamente.');
    }

    public function destroy(Boleto $boleto)
    {
        if ($boleto->detalles()->exists()) {
            return redirect()->route('boletos.index')
                ->with('error', 'No se puede eliminar: el boleto tiene pasajeros asignados.');
        }

        try {
            $boleto->delete();
        } catch (QueryException) {
            return redirect()->route('boletos.index')
                ->with('error', 'No se puede eliminar: el boleto tiene registros relacionados.');
        }

        return redirect()->route('boletos.index')
            ->with('success', 'Boleto eliminado correctamente.');
    }

    private function validateBoleto(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nro_control' => [
                'required', 'string', 'max:30',
                Rule::unique('boleto', 'nro_control')->ignore($ignoreId, 'id_boleto'),
            ],
            'fecha_compra' => ['nullable', 'date'],
            'monto_total' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:PAGADO,RESERVADO,ANULADO'],
            'id_viaje' => ['required', 'integer', 'exists:viaje,id_viaje'],
        ], [
            'nro_control.unique' => 'Ese número de control ya está registrado.',
        ]);
    }
}
