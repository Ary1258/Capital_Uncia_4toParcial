@extends('layouts.app')

@section('title', 'Inicio - Capital Uncia')
@section('heading', 'Panel de control')
@section('subheading', 'Resumen general del sistema de venta de pasajes')

@section('content')
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 px-6 py-8 text-white shadow-xl shadow-slate-900/10 sm:px-8 sm:py-10">
        <img src="{{ asset('images/transporte/capital-uncia-bus-3.jpg') }}"
             alt="Bus interprovincial de Transporte Capital Uncia"
             class="absolute inset-0 h-full w-full object-cover" loading="eager" decoding="async">
        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-slate-950/45"></div>
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute right-1/4 top-1/2 hidden h-40 w-40 rounded-full border border-white/10 lg:block"></div>

        <div class="relative flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-300">
                    <time datetime="{{ \Carbon\Carbon::now()->toDateString() }}">
                        {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y') }}
                    </time>
                </p>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Todo el transporte, en un solo panel.
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">
                    Tienes <span class="font-bold text-white">{{ $viajesProgramados }}</span> viajes programados
                    y <span class="font-bold text-white">{{ $boletosPagados }}</span> boletos pagados.
                    Gestiona la flota y las ventas del día desde aquí.
                </p>

                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-200 ring-1 ring-inset ring-white/10">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Base de datos conectada
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-200 ring-1 ring-inset ring-white/10">
                        {{ $stats[0]['value'] }} pasajeros registrados
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('boletos.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-900 shadow-lg shadow-black/10 transition hover:bg-indigo-50">
                    <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Vender boleto
                </a>
                <a href="{{ route('viajes.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500/20 px-4 py-2.5 text-sm font-bold text-white ring-1 ring-inset ring-white/20 transition hover:bg-indigo-500/30">
                    Programar viaje
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
        @php
            $tones = [
                'indigo' => ['bg-indigo-50 text-indigo-600 ring-indigo-100', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
                'sky' => ['bg-sky-50 text-sky-600 ring-sky-100', 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21'],
                'violet' => ['bg-violet-50 text-violet-600 ring-violet-100', 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                'amber' => ['bg-amber-50 text-amber-600 ring-amber-100', 'M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z'],
                'rose' => ['bg-rose-50 text-rose-600 ring-rose-100', 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z'],
                'emerald' => ['bg-emerald-50 text-emerald-600 ring-emerald-100', 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ];
        @endphp

        @foreach ($stats as $stat)
            <div class="group rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl ring-1 ring-inset {{ $tones[$stat['tone']][0] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tones[$stat['tone']][1] }}" />
                        </svg>
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 transition group-hover:text-slate-700">
                        {{ $stat['hint'] }}
                    </span>
                </div>
                <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">{{ $stat['value'] }}</p>
                <p class="text-xs font-semibold text-slate-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="min-w-0 rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-bold text-slate-900">Próximos viajes</h2>
                    <p class="text-xs text-slate-500">Salidas programadas o en curso</p>
                </div>
                <a href="{{ route('viajes.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 transition hover:text-indigo-800">
                    Ver todos
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
            <caption class="sr-only">Próximos viajes programados</caption>
                    <thead class="bg-slate-50/70 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Ruta</th>
                            <th scope="col" class="px-5 py-3">Salida</th>
                            <th scope="col" class="px-5 py-3">Bus</th>
                            <th scope="col" class="px-5 py-3">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($proximosViajes as $viaje)
                            @php
                                $estadoColor = match ($viaje->estado) {
                                    'PROGRAMADO' => 'bg-sky-50 text-sky-700 ring-sky-100',
                                    'EN_CURSO' => 'bg-amber-50 text-amber-700 ring-amber-100',
                                    'FINALIZADO' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                    default => 'bg-rose-50 text-rose-700 ring-rose-100',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-3.5">
                                    <span class="font-bold text-slate-800">{{ $viaje->origen }}</span>
                                    <span class="mx-1 text-slate-500">→</span>
                                    <span class="font-bold text-slate-800">{{ $viaje->destino }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    <time datetime="{{ $viaje->fecha_partida }}">{{ \Carbon\Carbon::parse($viaje->fecha_partida)->format('d/m/Y') }}</time>
                                    <time datetime="{{ $viaje->hora_salida }}" class="text-xs text-slate-500">· {{ substr($viaje->hora_salida, 0, 5) }} h</time>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-mono text-xs font-semibold text-slate-700">{{ $viaje->placa }}</span>
                                    @if ($viaje->bus?->empresa)
                                        <span class="block text-xs text-slate-500">{{ $viaje->bus->empresa->nombre_empresa }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 ring-inset {{ $estadoColor }}">
                                        {{ $viaje->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                    Todavía no hay viajes programados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Accesos rápidos</h2>
            <p class="text-xs text-slate-500">Las tareas más frecuentes</p>

            @php
                $acciones = [
                    ['url' => route('pasajeros.create'), 'label' => 'Registrar pasajero', 'hint' => 'Nuevo cliente', 'color' => 'bg-indigo-50 text-indigo-600'],
                    ['url' => route('viajes.create'), 'label' => 'Programar viaje', 'hint' => 'Nueva salida', 'color' => 'bg-amber-50 text-amber-600'],
                    ['url' => route('boletos.create'), 'label' => 'Vender boleto', 'hint' => 'Nueva venta', 'color' => 'bg-emerald-50 text-emerald-600'],
                    ['url' => route('empresas.create'), 'label' => 'Registrar empresa', 'hint' => 'Nueva operadora', 'color' => 'bg-sky-50 text-sky-600'],
                ];
            @endphp

            <div class="mt-4 space-y-2">
                @foreach ($acciones as $accion)
                    <a href="{{ $accion['url'] }}"
                       class="group flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 transition hover:border-indigo-200 hover:bg-indigo-50/40">
                        <span class="grid h-9 w-9 place-items-center rounded-lg {{ $accion['color'] }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-slate-800">{{ $accion['label'] }}</span>
                            <span class="block text-xs text-slate-500">{{ $accion['hint'] }}</span>
                        </span>
                        <svg class="h-4 w-4 text-slate-500 transition group-hover:translate-x-0.5 group-hover:text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="min-w-0 rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-bold text-slate-900">Últimas ventas</h2>
                    <p class="text-xs text-slate-500">Boletos emitidos recientemente</p>
                </div>
                <a href="{{ route('boletos.index') }}" class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-800">
                    Ver todos
                </a>
            </div>

            <div class="divide-y divide-slate-50">
                @forelse ($ultimasVentas as $boleto)
                    <a href="{{ route('boletos.show', $boleto) }}"
                       class="flex items-center gap-4 px-5 py-3 transition hover:bg-slate-50/80">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-sm font-bold text-slate-800">{{ $boleto->nro_control }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold
                                             {{ $boleto->estado === 'PAGADO' ? 'bg-emerald-50 text-emerald-700' : ($boleto->estado === 'RESERVADO' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                    {{ $boleto->estado }}
                                </span>
                            </span>
                            <span class="mt-0.5 block truncate text-xs text-slate-500">
                                {{ $boleto->viaje?->origen }} → {{ $boleto->viaje?->destino }}
                                · {{ $boleto->detalles_count }} pasajero(s)
                            </span>
                        </span>
                        <span class="text-right">
                            <span class="block text-sm font-bold text-slate-900">Bs {{ number_format((float) $boleto->monto_total, 2) }}</span>
                            <span class="block text-[11px] text-slate-500">
                                {{ $boleto->fecha_compra ? \Carbon\Carbon::parse($boleto->fecha_compra)->format('d/m/Y') : '—' }}
                            </span>
                        </span>
                    </a>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Todavía no hay ventas registradas.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Recaudación</h2>
            <p class="text-xs text-slate-500">Cobrado sobre el total emitido</p>

            <p class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">
                Bs {{ number_format($totalRecaudado, 2) }}
            </p>

            <div class="mt-4">
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-500"
                         style="width: {{ min(100, max(0, $porcentajeCobrado)) }}%"></div>
                </div>
                <p class="mt-2 text-xs font-semibold text-slate-500">{{ $porcentajeCobrado }}% del monto emitido</p>
            </div>

            <dl class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-slate-500">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Pagado
                    </dt>
                    <dd class="font-bold text-slate-800">Bs {{ number_format($totalRecaudado, 2) }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-slate-500">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        Reservado
                    </dt>
                    <dd class="font-bold text-slate-800">Bs {{ number_format($recaudadoReservado, 2) }}</dd>
                </div>
            </dl>

            <a href="{{ route('boletos.index') }}"
               class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                Revisar boletos
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
    <section aria-labelledby="flota-titulo" class="mt-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="flota-titulo" class="text-lg font-bold text-slate-900">Nuestra flota</h2>
                <p class="text-xs text-slate-500">Imágenes de referencia de Transporte Capital Uncia en la terminal de buses.</p>
            </div>
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-indigo-700 ring-1 ring-inset ring-indigo-100">
                Transporte Capital Uncia
            </span>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <figure class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                    <img src="{{ asset('images/transporte/capital-uncia-bus-1.jpg') }}"
                         alt="Bus de Transporte Capital Uncia en la terminal"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         loading="lazy" decoding="async">
                </div>
                <figcaption class="p-4">
                    <p class="text-sm font-bold text-slate-900">Flota interprovincial</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Unidades que conectan las rutas de Uncia, Cochabamba y Llallagua.</p>
                </figcaption>
            </figure>

            <figure class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                    <img src="{{ asset('images/transporte/capital-uncia-bus-2.jpg') }}"
                         alt="Unidad de la flota de Capital Uncia"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         loading="lazy" decoding="async">
                </div>
                <figcaption class="p-4">
                    <p class="text-sm font-bold text-slate-900">Servicio de larga distancia</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Transporte de pasajeros con salidas desde la terminal de buses.</p>
                </figcaption>
            </figure>

            <figure class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm sm:col-span-2 lg:col-span-1">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                    <img src="{{ asset('images/transporte/capital-uncia-bus-3.jpg') }}"
                         alt="Bus interprovincial de Capital Uncia"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         loading="lazy" decoding="async">
                </div>
                <figcaption class="p-4">
                    <p class="text-sm font-bold text-slate-900">Conexión regional</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Cobertura hacia Sucre y Oruro desde las oficinas de la empresa.</p>
                </figcaption>
            </figure>
        </div>
    </section>
@endsection
