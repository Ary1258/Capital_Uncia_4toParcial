@extends('layouts.app')

@section('title', 'Viajes - Capital Uncia')
@section('heading', 'Viajes')
@section('subheading', 'Programación de salidas y llegadas')

@section('actions')
    <a href="{{ route('viajes.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo viaje
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de viajes programados</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Ruta</th>
                    <th scope="col" class="px-4 py-3">Salida</th>
                    <th scope="col" class="px-4 py-3">Llegada</th>
                    <th scope="col" class="px-4 py-3">Bus</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($viajes as $viaje)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">
                            {{ $viaje->origen }} → {{ $viaje->destino }}
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            <time datetime="{{ $viaje->fecha_partida }}">{{ \Carbon\Carbon::parse($viaje->fecha_partida)->format('d/m/Y') }}</time>
                            <time datetime="{{ $viaje->hora_salida }}" class="block text-xs text-slate-500">{{ substr($viaje->hora_salida, 0, 5) }} h</time>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            @if ($viaje->fecha_llegada)
                                <time datetime="{{ $viaje->fecha_llegada }}">{{ \Carbon\Carbon::parse($viaje->fecha_llegada)->format('d/m/Y') }}</time>
                                @if ($viaje->hora_llegada)
                                    <time datetime="{{ $viaje->hora_llegada }}" class="block text-xs text-slate-500">{{ substr($viaje->hora_llegada, 0, 5) }} h</time>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono font-semibold">{{ $viaje->placa }}</span>
                            <span class="block text-xs text-slate-500">{{ $viaje->bus?->empresa?->nombre_empresa }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $estados = [
                                    'PROGRAMADO' => 'bg-sky-50 text-sky-700',
                                    'EN_CURSO' => 'bg-amber-50 text-amber-700',
                                    'FINALIZADO' => 'bg-emerald-50 text-emerald-700',
                                    'CANCELADO' => 'bg-rose-50 text-rose-700',
                                ];
                            @endphp
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $estados[$viaje->estado] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $viaje->estado }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('viajes.edit', $viaje) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('viajes.destroy', $viaje) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar el viaje {{ $viaje->origen }} - {{ $viaje->destino }}?')">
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
                            No hay viajes programados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $viajes->links() }}</div>
@endsection
