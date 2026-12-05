@extends('layouts.app')

@section('title', 'Buses - Capital Uncia')
@section('heading', 'Buses')
@section('subheading', 'Flota registrada por empresa')

@section('actions')
    <a href="{{ route('buses.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo bus
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de buses de la flota</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Placa</th>
                    <th scope="col" class="px-4 py-3">Propietario</th>
                    <th scope="col" class="px-4 py-3">Tipo</th>
                    <th scope="col" class="px-4 py-3">Capacidad</th>
                    <th scope="col" class="px-4 py-3">Empresa</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($buses as $bus)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $bus->placa }}</td>
                        <td class="px-4 py-3">{{ $bus->propietario }}</td>
                        <td class="px-4 py-3">{{ $bus->tipo_bus }}</td>
                        <td class="px-4 py-3">{{ $bus->capacidad }} asientos</td>
                        <td class="px-4 py-3">
                            {{ $bus->empresa?->nombre_empresa ?? '—' }}
                            <span class="block text-xs text-slate-500">
                                {{ $bus->empresa?->oficinas->pluck('ciudad')->join(' · ') ?: 'Sin oficinas registradas' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('buses.edit', $bus) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('buses.destroy', $bus) }}" method="POST"
                                      data-confirm="¿Eliminar el bus {{ $bus->placa }}?">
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
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                            No hay buses registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $buses->links() }}</div>
@endsection
