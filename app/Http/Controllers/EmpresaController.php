<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresas = Empresa::withCount('buses')
            ->orderBy('nombre_empresa')
            ->paginate(10);

        return view('empresas.index', compact('empresas'));
    }

    public function create()
    {
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_empresa' => ['required', 'string', 'max:100'],
            'oficina' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        Empresa::create($validated);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa registrada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            'nombre_empresa' => ['required', 'string', 'max:100'],
            'oficina' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        $empresa->update($validated);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Empresa $empresa)
    {
        if ($empresa->buses()->exists()) {
            return redirect()->route('empresas.index')
                ->with('error', 'No se puede eliminar: la empresa tiene buses registrados.');
        }

        try {
            $empresa->delete();
        } catch (QueryException) {
            return redirect()->route('empresas.index')
                ->with('error', 'No se puede eliminar: la empresa tiene registros relacionados.');
        }

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa eliminada correctamente.');
    }
}
