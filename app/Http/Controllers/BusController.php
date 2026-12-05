<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Empresa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::with('empresa.oficinas')
            ->orderBy('placa')
            ->paginate(10);

        return view('buses.index', compact('buses'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('nombre_empresa')->get();

        return view('buses.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => ['required', 'string', 'max:15', Rule::unique('bus', 'placa')],
            'propietario' => ['required', 'string', 'max:100'],
            'tipo_bus' => ['required', 'string', 'max:50'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:80'],
            'id_empresa' => ['required', 'integer', 'exists:empresa,id_empresa'],
        ]);

        Bus::create($validated);

        return redirect()->route('buses.index')
            ->with('success', 'Bus registrado correctamente.');
    }

    public function edit(Bus $bus)
    {
        $empresas = Empresa::orderBy('nombre_empresa')->get();

        return view('buses.edit', compact('bus', 'empresas'));
    }

    public function update(Request $request, Bus $bus)
    {
        $validated = $request->validate([
            'propietario' => ['required', 'string', 'max:100'],
            'tipo_bus' => ['required', 'string', 'max:50'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:80'],
            'id_empresa' => ['required', 'integer', 'exists:empresa,id_empresa'],
        ]);

        $bus->update($validated);

        return redirect()->route('buses.index')
            ->with('success', 'Bus actualizado correctamente.');
    }

    public function destroy(Bus $bus)
    {
        if ($bus->viajes()->exists() || $bus->asientos()->exists()) {
            return redirect()->route('buses.index')
                ->with('error', 'No se puede eliminar: el bus tiene asientos o viajes registrados.');
        }

        try {
            $bus->delete();
        } catch (QueryException) {
            return redirect()->route('buses.index')
                ->with('error', 'No se puede eliminar: el bus tiene registros relacionados.');
        }

        return redirect()->route('buses.index')
            ->with('success', 'Bus eliminado correctamente.');
    }
}
