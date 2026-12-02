@extends('layouts.app')

@section('title', 'Asientos - Capital Uncia')
@section('heading', 'Asientos')
@section('subheading', 'Mapa de asientos por bus')

@section('actions')
    <a href="{{ route('asientos.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo asiento
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de asientos por bus</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">ID</th>
                    <th scope="col" class="px-4 py-3">N° asiento</th>
                    <th scope="col" class="px-4 py-3">Piso</th>
                    <th scope="col" class="px-4 py-3">Ubicación</th>
                    <th scope="col" class="px-4 py-3">Bus</th>
                    <th scope="col" class="px-4 py-3">Empresa</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($asientos as $asiento)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-500">#{{ $asiento->id_asiento }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $asiento->nro_asiento }}</td>
                        <td class="px-4 py-3">{{ $asiento->piso }}</td>
                        <td class="px-4 py-3">{{ $asiento->ubicacion }}</td>
                        <td class="px-4 py-3 font-mono">{{ $asiento->placa }}</td>
                        <td class="px-4 py-3">{{ $asiento->bus?->empresa?->nombre_empresa ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('asientos.edit', $asiento) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('asientos.destroy', $asiento) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar el asiento {{ $asiento->nro_asiento }} del bus {{ $asiento->placa }}?')">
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
                        <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                            No hay asientos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $asientos->links() }}</div>
@endsection
