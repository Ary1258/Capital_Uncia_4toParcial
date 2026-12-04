<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Inicia sesión en Capital Uncia, sistema de venta de pasajes de buses.">
    <meta name="theme-color" content="#020617">
    <title>Iniciar sesión - Capital Uncia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-800 antialiased">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="flex items-center justify-center px-5 py-10 sm:px-10" aria-labelledby="login-title">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl shadow-slate-950/40 sm:p-8">
                <div class="flex items-center gap-3">
                    <span aria-hidden="true" class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-sky-500 text-sm font-black text-white shadow-lg shadow-indigo-500/30">
                        CU
                    </span>
                    <div>
                        <p class="text-base font-extrabold tracking-tight text-slate-900">Capital Uncia</p>
                        <p class="text-xs font-medium text-slate-500">Sistema de venta de pasajes</p>
                    </div>
                </div>

                <h1 id="login-title" class="mt-7 text-2xl font-extrabold tracking-tight text-slate-900">
                    Iniciar sesión
                </h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Accede al panel para administrar empresas, viajes, pasajeros y boletos.
                </p>

                @if (session('status'))
                    <div role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-semibold">No se pudo iniciar sesión:</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4" data-validate>
                    @csrf

                    <div>
                        <label for="login" class="mb-1 block text-sm font-medium text-slate-700">Usuario o correo electrónico</label>
                        <input id="login" name="login" type="text" value="{{ old('login') }}"
                               autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus
                               @error('login') aria-invalid="true" @enderror
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Contraseña</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input id="remember" name="remember" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            Recordarme
                        </label>
                        <a href="{{ url('/api/v1/salud') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            Estado de la API
                        </a>
                    </div>

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                        Entrar al panel
                    </button>
                </form>

                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Credenciales de demostración</p>
                    <dl class="mt-2 space-y-1 text-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <dt class="text-slate-500">Usuario</dt>
                            <dd class="font-mono font-semibold text-slate-800">Ary1258</dd>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <dt class="text-slate-500">Contraseña</dt>
                            <dd class="font-mono font-semibold text-slate-800">password</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <aside class="relative hidden overflow-hidden bg-slate-900 lg:flex lg:flex-col lg:justify-between" aria-label="Información del sistema">
            <img src="{{ asset('images/transporte/capital-uncia-bus-1.jpg') }}"
                 alt="Bus de Transporte Capital Uncia en la terminal"
                 class="absolute inset-0 h-full w-full object-cover" loading="eager" decoding="async">
            <div aria-hidden="true" class="absolute inset-0 bg-slate-950/55"></div>
            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-slate-900/20"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-indigo-500/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-sky-400/20 blur-3xl"></div>

            <div class="relative px-12 pt-12">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-300">Capital Uncia</p>
                <p class="mt-4 max-w-md text-3xl font-extrabold leading-tight tracking-tight text-white">
                    Todo el transporte, en un solo panel.
                </p>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-300">
                    Gestiona la flota, programa viajes y controla la venta de boletos con una
                    interfaz clara y una API REST versionada.
                </p>

                <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white ring-1 ring-inset ring-white/15">
                    <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Uncia · Cochabamba · Llallagua · Sucre · Oruro
                </p>

                <ul class="mt-8 space-y-3 text-sm text-slate-300">
                    <li class="flex items-center gap-3">
                        <span aria-hidden="true" class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        7 módulos conectados a MySQL
                    </li>
                    <li class="flex items-center gap-3">
                        <span aria-hidden="true" class="h-2 w-2 rounded-full bg-sky-400"></span>
                        API v1 con autenticación por token
                    </li>
                    <li class="flex items-center gap-3">
                        <span aria-hidden="true" class="h-2 w-2 rounded-full bg-indigo-400"></span>
                        Docker + Nginx listos para Render
                    </li>
                </ul>
            </div>

            <div class="relative px-12 pb-12">
                <p class="text-xs font-semibold text-white/90">Transporte Capital Uncia · Terminal de buses</p>
                <p class="mt-1 text-xs text-slate-400">
                    Laravel {{ Illuminate\Foundation\Application::VERSION }} · PHP {{ PHP_VERSION }}
                </p>
            </div>
        </aside>
    </main>
</body>
</html>
