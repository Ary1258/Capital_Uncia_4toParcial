<template>
    <section
        aria-labelledby="endpoints-titulo"
        class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
    >
        <h2 id="endpoints-titulo" class="text-base font-bold text-slate-900">Endpoints de la API v1</h2>
        <p class="mt-1 text-sm text-slate-500">
            Todos los recursos comparten el mismo contrato: JSON, paginación, búsqueda y códigos HTTP.
        </p>

        <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <caption class="sr-only">Métodos y rutas principales de la API v1</caption>
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-3 py-2">Método</th>
                        <th scope="col" class="px-3 py-2">Ruta</th>
                        <th scope="col" class="px-3 py-2">Códigos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-emerald-700">GET</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/salud</td>
                        <td class="px-3 py-2 text-slate-600">200 / 503 (público)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-emerald-700">GET</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/{recurso}?q=&amp;page=&amp;per_page=</td>
                        <td class="px-3 py-2 text-slate-600">200 / 400 / 401 / 429</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-emerald-700">GET</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/{recurso}/{id}</td>
                        <td class="px-3 py-2 text-slate-600">200 / 401 / 404</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-sky-700">POST</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/{recurso}</td>
                        <td class="px-3 py-2 text-slate-600">201 / 401 / 422</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-amber-700">PUT/PATCH</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/{recurso}/{id}</td>
                        <td class="px-3 py-2 text-slate-600">200 / 401 / 404 / 422</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs text-rose-700">DELETE</td>
                        <td class="px-3 py-2 font-mono text-xs text-slate-700">/api/v1/{recurso}/{id}</td>
                        <td class="px-3 py-2 text-slate-600">204 / 401 / 404</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 class="mt-6 text-sm font-bold text-slate-900">Recursos disponibles</h3>
        <ul class="mt-2 grid gap-1 text-sm text-slate-600 sm:grid-cols-2">
            <li v-for="resource in ['pasajeros', 'empresas', 'buses', 'asientos', 'viajes', 'boletos', 'detalle-boletos']" :key="resource">
                <code class="font-mono text-xs text-indigo-700">{{ resource }}</code>
            </li>
        </ul>

        <h3 class="mt-6 text-sm font-bold text-slate-900">Autenticación</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            El panel consume la API con la cookie de sesión. Los clientes externos envían
            <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-700">Authorization: Bearer &lt;token&gt;</code>.
            Sin credenciales, la API responde <strong>401</strong> con
            <code class="font-mono text-xs">WWW-Authenticate: Bearer</code>.
        </p>

        <h3 class="mt-6 text-sm font-bold text-slate-900">Paginación</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            La respuesta incluye <code class="font-mono text-xs">data</code>,
            <code class="font-mono text-xs">meta</code> (página actual, total y consulta) y
            <code class="font-mono text-xs">links</code> (primera, anterior, siguiente y última).
            <code class="font-mono text-xs">per_page</code> acepta valores de 1 a 100.
        </p>
    </section>
</template>
