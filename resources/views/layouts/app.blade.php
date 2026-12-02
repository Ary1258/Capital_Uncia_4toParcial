<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Capital Uncia')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <nav class="bg-slate-900 text-white shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex min-h-16 flex-wrap items-center justify-between gap-2 py-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-bold">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-indigo-500 text-sm font-black">CU</span>
                    Capital Uncia
                </a>

                @php
                    $links = [
                        ['url' => route('dashboard'), 'label' => 'Inicio', 'active' => 'dashboard'],
                        ['url' => route('pasajeros.index'), 'label' => 'Pasajeros', 'active' => 'pasajeros.*'],
                        ['url' => route('empresas.index'), 'label' => 'Empresas', 'active' => 'empresas.*'],
                        ['url' => route('buses.index'), 'label' => 'Buses', 'active' => 'buses.*'],
                        ['url' => route('asientos.index'), 'label' => 'Asientos', 'active' => 'asientos.*'],
                        ['url' => route('viajes.index'), 'label' => 'Viajes', 'active' => 'viajes.*'],
                        ['url' => route('boletos.index'), 'label' => 'Boletos', 'active' => 'boletos.*'],
                        ['url' => route('detalle-boletos.index'), 'label' => 'Detalle', 'active' => 'detalle-boletos.*'],
                    ];
                @endphp

                <div class="flex flex-wrap items-center gap-1">
                    @foreach ($links as $link)
                        <a href="{{ $link['url'] }}"
                           class="rounded-md px-3 py-2 text-sm font-medium transition
                                  {{ request()->routeIs($link['active']) ? 'bg-indigo-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">@yield('heading', 'Panel')</h1>
                @hasSection('subheading')
                    <p class="mt-1 text-sm text-slate-500">@yield('subheading')</p>
                @endif
            </div>
            <div class="flex items-center gap-2">
                @yield('actions')
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @include('partials.errors')

        @yield('content')
    </main>
</body>
</html>
