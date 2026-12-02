@extends('layouts.app')

@section('title', 'Pasajeros - Capital Uncia')
@section('heading', 'Pasajeros')
@section('subheading', 'Registro y administración de pasajeros')

@section('actions')
    <a href="{{ route('pasajeros.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo pasajero
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de pasajeros registrados</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">CI</th>
                    <th scope="col" class="px-4 py-3">Nombres</th>
                    <th scope="col" class="px-4 py-3">Apellidos</th>
                    <th scope="col" class="px-4 py-3">Edad</th>
                    <th scope="col" class="px-4 py-3">Teléfono</th>
                    <th scope="col" class="px-4 py-3">Género</th>
                    <th scope="col" class="px-4 py-3">Procedencia</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pasajeros as $pasajero)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $pasajero->ci_pasajero }}</td>
                        <td class="px-4 py-3">{{ $pasajero->nombres }}</td>
                        <td class="px-4 py-3">{{ $pasajero->apellidos }}</td>
                        <td class="px-4 py-3">{{ $pasajero->edad ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $pasajero->telefono ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $pasajero->genero ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $pasajero->procedencia ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('pasajeros.edit', $pasajero->ci_pasajero) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('pasajeros.destroy', $pasajero->ci_pasajero) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar al pasajero {{ $pasajero->nombres }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 hover:text-rose-800">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-slate-500">
                            No hay pasajeros registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pasajeros->links() }}</div>
@endsection
