@extends('layouts.app')

@section('title', 'Inicio - Capital Uncia')
@section('heading', 'Panel de control')
@section('subheading', 'Resumen general del sistema de venta de pasajes')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $label => $value)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Próximos viajes</h2>
                <a href="{{ route('viajes.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Ver todos</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Ruta</th>
                            <th class="px-5 py-3">Fecha</th>
                            <th class="px-5 py-3">Bus</th>
                            <th class="px-5 py-3">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($proximosViajes as $viaje)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-800">
                                    {{ $viaje->origen }} → {{ $viaje->destino }}
                                </td>
                                <td class="px-5 py-3 text-slate-600">
                                    {{ \Carbon\Carbon::parse($viaje->fecha_partida)->format('d/m/Y') }}
                                    {{ substr($viaje->hora_salida, 0, 5) }}
                                </td>
                                <td class="px-5 py-3 text-slate-600">
                                    {{ $viaje->placa }}
                                    @if ($viaje->bus?->empresa)
                                        <span class="block text-xs text-slate-400">{{ $viaje->bus->empresa->nombre_empresa }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                        {{ $viaje->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500">
                                    Todavía no hay viajes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-slate-900">Accesos rápidos</h2>
            <div class="mt-4 space-y-2">
                <a href="{{ route('pasajeros.create') }}" class="block rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50">
                    + Registrar pasajero
                </a>
                <a href="{{ route('viajes.create') }}" class="block rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50">
                    + Programar viaje
                </a>
                <a href="{{ route('boletos.create') }}" class="block rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50">
                    + Vender boleto
                </a>
                <a href="{{ route('empresas.create') }}" class="block rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50">
                    + Registrar empresa
                </a>
            </div>
        </div>
    </div>
@endsection
