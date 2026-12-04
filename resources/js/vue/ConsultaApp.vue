<script setup>
import { RouterLink, RouterView } from 'vue-router';
import ApiHealthBadge from './components/ApiHealthBadge.vue';
</script>

<template>
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="min-w-0 space-y-4 lg:col-span-2" aria-label="Consultas de la API">
            <nav aria-label="Vistas de la consulta" class="flex flex-wrap items-center gap-2">
                <RouterLink
                    to="/"
                    class="rounded-lg px-3 py-2 text-sm font-bold text-slate-600 transition hover:bg-white hover:text-slate-900"
                    active-class="bg-white text-indigo-700 shadow-sm ring-1 ring-slate-200"
                >
                    Buscador
                </RouterLink>
                <RouterLink
                    to="/endpoints"
                    class="rounded-lg px-3 py-2 text-sm font-bold text-slate-600 transition hover:bg-white hover:text-slate-900"
                    active-class="bg-white text-indigo-700 shadow-sm ring-1 ring-slate-200"
                >
                    Endpoints
                </RouterLink>
                <ApiHealthBadge class="ml-auto" />
            </nav>

            <RouterView />
        </section>

        <aside class="space-y-4" aria-label="Información de la API">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-slate-900">Cómo funciona</h2>
                <ol class="mt-3 space-y-3 text-sm text-slate-600">
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">1</span>
                        Vue 3 dispara un <code class="font-mono text-xs">fetch</code> con la sesión web.
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">2</span>
                        El middleware acepta la sesión o un token Bearer.
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-600">3</span>
                        El estado reactivo pinta el resultado JSON sin recargar.
                    </li>
                </ol>
            </section>

            <section class="rounded-xl border border-slate-900 bg-slate-950 p-5 text-slate-300 shadow-sm">
                <h2 class="text-sm font-bold text-white">Clientes externos</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-400">
                    Para Postman o curl usa el token de demostración documentado en el README:
                </p>
                <pre class="mt-3 overflow-x-auto rounded-lg bg-black/40 p-3 text-[11px] leading-relaxed text-emerald-300"><code>Authorization: Bearer cu_demo_…
Accept: application/json</code></pre>
                <p class="mt-3 text-xs text-slate-400">
                    La colección Postman está en <code class="font-mono text-slate-300">docs/postman/</code>.
                </p>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Códigos de respuesta</h2>
                <ul class="mt-2 space-y-1 text-xs text-slate-600">
                    <li><span class="font-mono font-semibold text-emerald-700">200</span> listado correcto</li>
                    <li><span class="font-mono font-semibold text-emerald-700">201</span> recurso creado</li>
                    <li><span class="font-mono font-semibold text-amber-700">400</span> parámetros inválidos</li>
                    <li><span class="font-mono font-semibold text-rose-700">401</span> sin token ni sesión</li>
                    <li><span class="font-mono font-semibold text-rose-700">404</span> recurso inexistente</li>
                    <li><span class="font-mono font-semibold text-rose-700">422</span> validación fallida</li>
                    <li><span class="font-mono font-semibold text-rose-700">429</span> límite de peticiones</li>
                </ul>
            </section>
        </aside>
    </div>
</template>
