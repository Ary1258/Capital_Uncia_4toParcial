<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresas = Empresa::withCount('buses')
            ->with('oficinas')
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
        $validated = $this->validateEmpresa($request);
        $oficinas = $validated['oficinas'];
        unset($validated['oficinas']);

        DB::transaction(function () use ($validated, $oficinas): void {
            $empresa = Empresa::create($validated);
            $empresa->oficinas()->createMany($oficinas);
        });

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa registrada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        $empresa->load('oficinas');

        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $validated = $this->validateEmpresa($request);
        $oficinas = $validated['oficinas'];
        unset($validated['oficinas']);

        DB::transaction(function () use ($empresa, $validated, $oficinas): void {
            $empresa->update($validated);
            $empresa->oficinas()->delete();
            $empresa->oficinas()->createMany($oficinas);
        });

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

    /**
     * Valida la empresa y sus oficinas independientes.
     *
     * @return array<string, mixed>
     */
    private function validateEmpresa(Request $request): array
    {
        return $request->validate([
            'nombre_empresa' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'oficinas' => ['required', 'array', 'min:1'],
            'oficinas.*.ciudad' => ['required', 'string', 'max:100', 'distinct'],
            'oficinas.*.direccion' => ['nullable', 'string', 'max:150'],
            'oficinas.*.telefono' => ['nullable', 'string', 'max:20'],
        ]);
    }
}
