@extends('layouts.app')

@section('title', 'Consulta API - Capital Uncia')
@section('heading', 'Consulta en vivo')
@section('subheading', 'Buscador de pasajeros que consume la API v1 con fetch')

@section('actions')
    <a href="{{ url('/api/v1/salud') }}"
       class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
        Ver /api/v1/salud
    </a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <section aria-labelledby="buscador-titulo" class="lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 id="buscador-titulo" class="text-base font-bold text-slate-900">Buscar pasajeros</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Escribe y el navegador consulta
                    <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-700">GET /api/v1/pasajeros?q=…</code>.
                    No se recargan datos quemados: la tabla se arma con la respuesta JSON.
                </p>

                <form class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end"
                      data-api-search
                      data-endpoint="{{ url('/api/v1/pasajeros') }}"
                      data-edit-url="{{ route('pasajeros.edit', '__CI__') }}">
                    <div class="min-w-0 flex-1">
                        <label for="api-q" class="mb-1 block text-sm font-medium text-slate-700">
                            Nombre, CI, teléfono o procedencia
                        </label>
                        <input id="api-q" name="q" type="search" maxlength="100" autocomplete="off"
                               placeholder="Ej. Ana, 4521876, Potosí…"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
                            Buscar
                        </button>
                        <button type="reset"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Limpiar
                        </button>
                    </div>
                </form>

                <p id="api-feedback" role="status" aria-live="polite" class="mt-4 text-sm text-slate-500">
                    Escribe un nombre, CI, teléfono o procedencia para buscar.
                </p>

                <div id="api-results" class="mt-4"></div>

                <p id="api-meta" class="mt-3 break-all font-mono text-xs text-slate-400"></p>

                <noscript>
                    <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                        Activa JavaScript para usar el buscador en vivo. La API sigue disponible en
                        <a href="{{ url('/api/v1/pasajeros') }}" class="font-semibold underline">/api/v1/pasajeros</a>.
                    </p>
                </noscript>
            </div>
        </section>

        <aside aria-labelledby="api-info-titulo" class="space-y-4">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 id="api-info-titulo" class="text-base font-bold text-slate-900">Cómo funciona</h2>
                <ol class="mt-3 space-y-3 text-sm text-slate-600">
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">1</span>
                        El formulario dispara un <code class="font-mono text-xs">fetch</code> con la sesión web.
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">2</span>
                        El middleware acepta la sesión o un token Bearer.
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">3</span>
                        El resultado JSON se pinta sin recargar la página.
                    </li>
                </ol>
            </section>

            <section class="rounded-xl border border-slate-200 bg-slate-950 p-5 text-slate-300 shadow-sm">
                <h2 class="text-sm font-bold text-white">Clientes externos</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-400">
                    Para Postman o curl usa el token de demostración documentado en el README:
                </p>
                <pre class="mt-3 overflow-x-auto rounded-lg bg-black/40 p-3 text-[11px] leading-relaxed text-emerald-300"><code>Authorization: Bearer cu_demo_…
Accept: application/json</code></pre>
                <p class="mt-3 text-xs text-slate-500">
                    La colección Postman está en <code class="font-mono">docs/postman/</code>.
                </p>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Códigos de respuesta</h2>
                <ul class="mt-2 space-y-1 text-xs text-slate-600">
                    <li><span class="font-mono font-semibold text-emerald-600">200</span> listado correcto</li>
                    <li><span class="font-mono font-semibold text-emerald-600">201</span> recurso creado</li>
                    <li><span class="font-mono font-semibold text-amber-600">400</span> parámetros inválidos</li>
                    <li><span class="font-mono font-semibold text-rose-600">401</span> sin token ni sesión</li>
                    <li><span class="font-mono font-semibold text-rose-600">404</span> recurso inexistente</li>
                    <li><span class="font-mono font-semibold text-rose-600">422</span> validación fallida</li>
                    <li><span class="font-mono font-semibold text-rose-600">429</span> límite de peticiones</li>
                </ul>
            </section>
        </aside>
    </div>
@endsection
