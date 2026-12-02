@extends('layouts.app')

@section('title', 'Boleto ' . $boleto->nro_control . ' - Capital Uncia')
@section('heading', 'Boleto ' . $boleto->nro_control)
@section('subheading', 'Detalle de la venta y pasajeros asignados')

@section('actions')
    <a href="{{ route('boletos.edit', $boleto) }}"
       class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
        Editar boleto
    </a>
    <a href="{{ route('detalle-boletos.create', ['id_boleto' => $boleto->id_boleto]) }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Agregar pasajero
    </a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Datos del boleto</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">N° control</dt>
                    <dd class="font-mono font-semibold text-slate-900">{{ $boleto->nro_control }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Fecha de compra</dt>
                    <dd class="text-slate-900">
                        @if ($boleto->fecha_compra)
                            <time datetime="{{ \Carbon\Carbon::parse($boleto->fecha_compra)->toIso8601String() }}">
                                {{ \Carbon\Carbon::parse($boleto->fecha_compra)->format('d/m/Y H:i') }}
                            </time>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Estado</dt>
                    <dd class="font-semibold text-slate-900">{{ $boleto->estado }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-t border-slate-100 pt-3">
                    <dt class="text-slate-500">Monto total</dt>
                    <dd class="text-lg font-bold text-slate-900">Bs {{ number_format((float) $boleto->monto_total, 2) }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Viaje</h2>
            @if ($boleto->viaje)
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Ruta</dt>
                        <dd class="font-semibold text-slate-900">{{ $boleto->viaje->origen }} → {{ $boleto->viaje->destino }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Salida</dt>
                        <dd class="text-slate-900">
                            <time datetime="{{ $boleto->viaje->fecha_partida }}">{{ \Carbon\Carbon::parse($boleto->viaje->fecha_partida)->format('d/m/Y') }}</time>
                            <time datetime="{{ $boleto->viaje->hora_salida }}">{{ substr($boleto->viaje->hora_salida, 0, 5) }} h</time>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Bus</dt>
                        <dd class="font-mono text-slate-900">{{ $boleto->viaje->placa }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Empresa</dt>
                        <dd class="text-slate-900">{{ $boleto->viaje->bus?->empresa?->nombre_empresa ?? '—' }}</dd>
                    </div>
                </dl>
            @else
                <p class="mt-4 text-sm text-slate-500">El viaje asociado ya no existe.</p>
            @endif
        </div>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Pasajeros del boleto</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Pasajeros asignados al boleto {{ $boleto->nro_control }}</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Pasajero</th>
                    <th scope="col" class="px-4 py-3">CI</th>
                    <th scope="col" class="px-4 py-3">Asiento</th>
                    <th scope="col" class="px-4 py-3">Monto</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($boleto->detalles as $detalle)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">
                            {{ $detalle->pasajero?->nombres }} {{ $detalle->pasajero?->apellidos }}
                        </td>
                        <td class="px-4 py-3">{{ $detalle->ci_pasajero }}</td>
                        <td class="px-4 py-3">
                            N° {{ $detalle->asiento?->nro_asiento }}
                            <span class="block text-xs text-slate-500">{{ $detalle->asiento?->ubicacion }}</span>
                        </td>
                        <td class="px-4 py-3">Bs {{ number_format((float) $detalle->monto, 2) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('detalle-boletos.edit', $detalle) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('detalle-boletos.destroy', $detalle) }}" method="POST"
                                      onsubmit="return confirm('¿Quitar este pasajero del boleto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 hover:text-rose-800">
                                        Quitar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                            Este boleto todavía no tiene pasajeros asignados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <a href="{{ route('boletos.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            ← Volver a boletos
        </a>
    </div>
@endsection
