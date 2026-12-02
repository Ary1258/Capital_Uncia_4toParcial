<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasajero;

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
        $request->validate([
            'ci_pasajero' => 'required|string|max:20|unique:pasajero,ci_pasajero',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:1',
            'telefono' => 'nullable|string|max:20',
            'genero' => 'nullable|string|max:20',
            'procedencia' => 'nullable|string|max:100'
        ]);

        Pasajero::create($request->all());

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero registrado correctamente.');
    }

    public function edit($ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        return view('pasajeros.edit', compact('pasajero'));
    }

    public function update(Request $request, $ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:1',
            'telefono' => 'nullable|string|max:20',
            'genero' => 'nullable|string|max:20',
            'procedencia' => 'nullable|string|max:100'
        ]);

        $pasajero->update($request->all());

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero actualizado correctamente.');
    }

    public function destroy($ci_pasajero)
    {
        $pasajero = Pasajero::findOrFail($ci_pasajero);

        if ($pasajero->detalles()->exists()) {
            return redirect()->route('pasajeros.index')
                ->with('error', 'No se puede eliminar: el pasajero tiene boletos registrados.');
        }

        $pasajero->delete();

        return redirect()->route('pasajeros.index')
            ->with('success', 'Pasajero eliminado correctamente.');
    }
}
