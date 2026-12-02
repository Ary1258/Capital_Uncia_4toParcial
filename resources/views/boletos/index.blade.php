@extends('layouts.app')

@section('title', 'Boletos - Capital Uncia')
@section('heading', 'Boletos')
@section('subheading', 'Venta y control de boletos')

@section('actions')
    <a href="{{ route('boletos.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nuevo boleto
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de boletos emitidos</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">N° control</th>
                    <th scope="col" class="px-4 py-3">Fecha</th>
                    <th scope="col" class="px-4 py-3">Viaje</th>
                    <th scope="col" class="px-4 py-3">Monto</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($boletos as $boleto)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $boleto->nro_control }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            @if ($boleto->fecha_compra)
                                <time datetime="{{ \Carbon\Carbon::parse($boleto->fecha_compra)->toIso8601String() }}">
                                    {{ \Carbon\Carbon::parse($boleto->fecha_compra)->format('d/m/Y H:i') }}
                                </time>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($boleto->viaje)
                                {{ $boleto->viaje->origen }} → {{ $boleto->viaje->destino }}
                                <span class="block text-xs text-slate-500">
                                    <time datetime="{{ $boleto->viaje->fecha_partida }}">{{ \Carbon\Carbon::parse($boleto->viaje->fecha_partida)->format('d/m/Y') }}</time>
                                    · {{ $boleto->viaje->placa }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-800">Bs {{ number_format((float) $boleto->monto_total, 2) }}</td>
                        <td class="px-4 py-3">
                            @php
                                $estados = [
                                    'PAGADO' => 'bg-emerald-50 text-emerald-700',
                                    'RESERVADO' => 'bg-amber-50 text-amber-700',
                                    'ANULADO' => 'bg-rose-50 text-rose-700',
                                ];
                            @endphp
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $estados[$boleto->estado] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $boleto->estado }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('boletos.show', $boleto) }}"
                                   class="font-medium text-slate-600 hover:text-slate-900">Ver</a>
                                <a href="{{ route('boletos.edit', $boleto) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('boletos.destroy', $boleto) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar el boleto {{ $boleto->nro_control }}?')">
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
                            No hay boletos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $boletos->links() }}</div>
@endsection
