@extends('layouts.app')

@section('title', 'Detalle de boletos - Capital Uncia')
@section('heading', 'Detalle de boletos')
@section('subheading', 'Pasajeros y asientos asignados por boleto')

@section('actions')
    <a href="{{ route('detalle-boletos.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo detalle
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de pasajeros asignados a cada boleto</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Boleto</th>
                    <th scope="col" class="px-4 py-3">Pasajero</th>
                    <th scope="col" class="px-4 py-3">Viaje</th>
                    <th scope="col" class="px-4 py-3">Asiento</th>
                    <th scope="col" class="px-4 py-3">Monto</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($detalles as $detalle)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('boletos.show', $detalle->id_boleto) }}"
                               class="font-mono font-semibold text-indigo-600 hover:text-indigo-800">
                                {{ $detalle->boleto?->nro_control ?? '#'.$detalle->id_boleto }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            {{ $detalle->pasajero?->nombres }} {{ $detalle->pasajero?->apellidos }}
                            <span class="block text-xs text-slate-500">CI {{ $detalle->ci_pasajero }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if ($detalle->viaje)
                                {{ $detalle->viaje->origen }} → {{ $detalle->viaje->destino }}
                                <span class="block text-xs text-slate-500">
                                    <time datetime="{{ $detalle->viaje->fecha_partida }}">{{ \Carbon\Carbon::parse($detalle->viaje->fecha_partida)->format('d/m/Y') }}</time>
                                    · {{ $detalle->viaje->placa }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            N° {{ $detalle->asiento?->nro_asiento }}
                            <span class="block text-xs text-slate-500">{{ $detalle->asiento?->ubicacion }}</span>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-800">Bs {{ number_format((float) $detalle->monto, 2) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('detalle-boletos.edit', $detalle) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('detalle-boletos.destroy', $detalle) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este detalle?')">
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
                            No hay detalles de boleto registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $detalles->links() }}</div>
@endsection
