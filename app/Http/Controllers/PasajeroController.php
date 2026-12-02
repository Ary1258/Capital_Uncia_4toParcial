<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasajeroController extends Controller
{
    public function index()
    {
        $pasajeros = Pasajero::orderBy('nombres')->paginate(10);

        return view('pasajeros.index', compact('pasajeros'));
    }

    public function create()
    {
        return view('pasajeros.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ci_pasajero' => ['required', 'string', 'max:20', Rule::unique('pasajero', 'ci_pasajero')],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'edad' => ['nullable', 'integer', 'min:1', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'genero' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'procedencia' => ['nullable', 'string', 'max:100'],
        ]);

        Pasajero::create($validated);

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero registrado correctamente.');
    }

    public function edit(string $ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        return view('pasajeros.edit', compact('pasajero'));
    }

    public function update(Request $request, string $ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        $validated = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'edad' => ['nullable', 'integer', 'min:1', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'genero' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'procedencia' => ['nullable', 'string', 'max:100'],
        ]);

        $pasajero->update($validated);

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero actualizado correctamente.');
    }

    public function destroy(string $ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        if ($pasajero->detalles()->exists()) {
            return redirect()->route('pasajeros.index')
                ->with('error', 'No se puede eliminar: el pasajero tiene boletos registrados.');
        }

        try {
            $pasajero->delete();
        } catch (QueryException) {
            return redirect()->route('pasajeros.index')
                ->with('error', 'No se puede eliminar: el pasajero tiene registros relacionados.');
        }

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero eliminado correctamente.');
    }
}
