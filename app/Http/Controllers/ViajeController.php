<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Viaje;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ViajeController extends Controller
{
    public function index()
    {
        $viajes = Viaje::with('bus.empresa')
            ->orderByDesc('fecha_partida')
            ->orderByDesc('hora_salida')
            ->paginate(10);

        return view('viajes.index', compact('viajes'));
    }

    public function create()
    {
        $buses = Bus::with('empresa')->orderBy('placa')->get();

        return view('viajes.create', compact('buses'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateViaje($request);

        Viaje::create($validated);

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje programado correctamente.');
    }

    public function edit(Viaje $viaje)
    {
        $buses = Bus::with('empresa')->orderBy('placa')->get();

        return view('viajes.edit', compact('viaje', 'buses'));
    }

    public function update(Request $request, Viaje $viaje)
    {
        $validated = $this->validateViaje($request);

        $viaje->update($validated);

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje actualizado correctamente.');
    }

    public function destroy(Viaje $viaje)
    {
        if ($viaje->boletos()->exists() || $viaje->detalles()->exists()) {
            return redirect()->route('viajes.index')
                ->with('error', 'No se puede eliminar: el viaje tiene boletos registrados.');
        }

        try {
            $viaje->delete();
        } catch (QueryException) {
            return redirect()->route('viajes.index')
                ->with('error', 'No se puede eliminar: el viaje tiene registros relacionados.');
        }

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje eliminado correctamente.');
    }

    private function validateViaje(Request $request): array
    {
        return $request->validate([
            'origen' => ['required', 'string', 'max:100'],
            'destino' => ['required', 'string', 'max:100'],
            'fecha_partida' => ['required', 'date'],
            'hora_salida' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'fecha_llegada' => ['nullable', 'date', 'after_or_equal:fecha_partida'],
            'hora_llegada' => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'placa' => ['required', 'string', 'exists:bus,placa'],
            'estado' => ['required', 'in:PROGRAMADO,EN_CURSO,FINALIZADO,CANCELADO'],
        ]);
    }
}
