<?php

namespace App\Http\Controllers;

use App\Models\Asiento;
use App\Models\Bus;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsientoController extends Controller
{
    public function index()
    {
        $asientos = Asiento::with('bus.empresa')
            ->orderBy('placa')
            ->orderBy('nro_asiento')
            ->paginate(15);

        return view('asientos.index', compact('asientos'));
    }

    public function create()
    {
        $buses = Bus::with('empresa')->orderBy('placa')->get();

        return view('asientos.create', compact('buses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => ['required', 'string', 'exists:bus,placa'],
            'nro_asiento' => [
                'required', 'integer', 'min:1',
                Rule::unique('asiento', 'nro_asiento')
                    ->where(fn ($query) => $query->where('placa', $request->input('placa'))),
            ],
            'piso' => ['required', 'integer', 'min:1'],
            'ubicacion' => ['required', 'string', 'max:30'],
        ]);

        Asiento::create($validated);

        return redirect()->route('asientos.index')
            ->with('success', 'Asiento registrado correctamente.');
    }

    public function edit(Asiento $asiento)
    {
        $buses = Bus::with('empresa')->orderBy('placa')->get();

        return view('asientos.edit', compact('asiento', 'buses'));
    }

    public function update(Request $request, Asiento $asiento)
    {
        $validated = $request->validate([
            'placa' => ['required', 'string', 'exists:bus,placa'],
            'nro_asiento' => [
                'required', 'integer', 'min:1',
                Rule::unique('asiento', 'nro_asiento')
                    ->where(fn ($query) => $query->where('placa', $request->input('placa')))
                    ->ignore($asiento->id_asiento, 'id_asiento'),
            ],
            'piso' => ['required', 'integer', 'min:1'],
            'ubicacion' => ['required', 'string', 'max:30'],
        ]);

        $asiento->update($validated);

        return redirect()->route('asientos.index')
            ->with('success', 'Asiento actualizado correctamente.');
    }

    public function destroy(Asiento $asiento)
    {
        if ($asiento->detalles()->exists()) {
            return redirect()->route('asientos.index')
                ->with('error', 'No se puede eliminar: el asiento está asignado a boletos.');
        }

        try {
            $asiento->delete();
        } catch (QueryException) {
            return redirect()->route('asientos.index')
                ->with('error', 'No se puede eliminar: el asiento tiene registros relacionados.');
        }

        return redirect()->route('asientos.index')
            ->with('success', 'Asiento eliminado correctamente.');
    }
}
