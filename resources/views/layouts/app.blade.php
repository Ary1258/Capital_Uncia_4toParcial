@php
    $links = [
        ['url' => route('dashboard'), 'label' => 'Inicio', 'active' => 'dashboard', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['url' => route('api.demo'), 'label' => 'Consulta API', 'active' => 'api.demo', 'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z'],
        ['url' => route('pasajeros.index'), 'label' => 'Pasajeros', 'active' => 'pasajeros.*', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
        ['url' => route('empresas.index'), 'label' => 'Empresas', 'active' => 'empresas.*', 'icon' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21'],
        ['url' => route('buses.index'), 'label' => 'Buses', 'active' => 'buses.*', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
        ['url' => route('asientos.index'), 'label' => 'Asientos', 'active' => 'asientos.*', 'icon' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z'],
        ['url' => route('viajes.index'), 'label' => 'Viajes', 'active' => 'viajes.*', 'icon' => 'M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z'],
        ['url' => route('boletos.index'), 'label' => 'Boletos', 'active' => 'boletos.*', 'icon' => 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z'],
        ['url' => route('detalle-boletos.index'), 'label' => 'Detalle de boletos', 'active' => 'detalle-boletos.*', 'icon' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z'],
    ];

    $mobileLinks = array_slice($links, 0, 9);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Capital Uncia: sistema de venta de pasajes de buses. Gestión de empresas, flota, viajes, pasajeros y boletos.">
    <meta name="theme-color" content="#020617">
    <title>@yield('title', 'Capital Uncia')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <a href="#contenido"
       class="sr-only rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-lg focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50">
        Saltar al contenido principal
    </a>

    <div class="min-h-screen lg:pl-72">
        {{-- Sidebar de escritorio --}}
        <aside aria-label="Menú lateral" class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col bg-slate-950 text-slate-300 lg:flex">
            <div class="flex items-center gap-3 px-6 pb-6 pt-7">
                <span aria-hidden="true" class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-sky-500 text-sm font-black text-white shadow-lg shadow-indigo-500/30">
                    CU
                </span>
                <div>
                    <p class="text-base font-extrabold tracking-tight text-white">Capital Uncia</p>
                    <p class="text-xs font-medium text-slate-400">Venta de pasajes</p>
                </div>
            </div>

            <nav aria-label="Navegación principal" class="flex-1 space-y-1 overflow-y-auto px-4 pb-6">
                <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">Menú principal</p>

                @foreach ($links as $link)
                    @php($isActive = request()->routeIs($link['active']))
                    <a href="{{ $link['url'] }}"
                       @if ($isActive) aria-current="page" @endif
                       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition
                              {{ $isActive
                                  ? 'bg-gradient-to-r from-indigo-500/20 to-sky-500/10 text-white ring-1 ring-inset ring-indigo-400/30'
                                  : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <span aria-hidden="true" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg transition
                                     {{ $isActive ? 'bg-indigo-500 text-white shadow-md shadow-indigo-500/30' : 'bg-white/5 text-slate-400 group-hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                            </svg>
                        </span>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            @auth
                <div class="mx-4 mb-2 rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">Sesión activa</p>
                    <p class="mt-2 truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-xs font-bold text-slate-200 transition hover:bg-white/10 hover:text-white">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            @endauth

            <div class="m-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-300">
                    <span aria-hidden="true" class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    Sistema operativo
                </div>
                <p class="mt-1 text-[11px] font-semibold text-slate-400" data-api-health>Comprobando API v1…</p>
                <p class="mt-2 text-xs leading-relaxed text-slate-400">
                    Panel local de Capital Uncia. Gestiona empresas, flota y ventas desde un solo lugar.
                </p>
                <span class="mt-3 inline-flex items-center rounded-md bg-indigo-500/15 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-indigo-300">
                    API v1
                </span>
            </div>
        </aside>

        {{-- Barra móvil --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur lg:hidden">
            <div class="flex items-center justify-between px-4 py-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-sky-500 text-xs font-black text-white">CU</span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900">Capital Uncia</span>
                </a>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700">En línea</span>
                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="rounded-lg border border-slate-200 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-600 transition hover:bg-slate-50">
                                Salir
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <nav aria-label="Navegación principal móvil" class="flex gap-1 overflow-x-auto px-3 pb-2">
                @foreach ($mobileLinks as $link)
                    @php($isActive = request()->routeIs($link['active']))
                    <a href="{{ $link['url'] }}"
                       @if ($isActive) aria-current="page" @endif
                       class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-semibold transition
                              {{ $isActive ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-900' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </header>

        <main id="contenido" tabindex="-1" class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
            <div class="page-enter">
                <nav aria-label="Ruta de navegación">
                    <ol class="mb-2 flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">
                        <li>
                            <a href="{{ route('dashboard') }}" class="transition hover:text-indigo-600">Inicio</a>
                        </li>
                        <li aria-hidden="true" class="text-slate-300">/</li>
                        <li>
                            <span class="text-slate-500" aria-current="page">@yield('heading', 'Panel')</span>
                        </li>
                    </ol>
                </nav>

                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">@yield('heading', 'Panel')</h1>
                        @hasSection('subheading')
                            <p class="mt-1.5 text-sm text-slate-500">@yield('subheading')</p>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @yield('actions')
                    </div>
                </div>

                @if (session('success'))
                    <div role="status" class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                        <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-4 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 shadow-sm">
                        <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                @include('partials.errors')

                @yield('content')

                <footer class="mt-12 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/80 pt-5 text-xs text-slate-500">
                    <p>Capital Uncia · Sistema de venta de pasajes</p>
                    <p>Laravel {{ Illuminate\Foundation\Application::VERSION }} · PHP {{ PHP_VERSION }}</p>
                </footer>
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
