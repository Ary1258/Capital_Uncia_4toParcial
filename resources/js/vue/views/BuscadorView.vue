<script setup>
import { computed, inject, onBeforeUnmount, ref, watch } from 'vue';
import { getJson } from '../../lib/http';
import PassengerTable from '../components/PassengerTable.vue';
import SearchForm from '../components/SearchForm.vue';

const endpoint = inject('apiEndpoint');
const editBase = inject('editBase');

const query = ref('');
const rows = ref([]);
const meta = ref(null);
const status = ref('idle');
const error = ref('');

let controller = null;
let debounce = null;

const feedback = computed(() => {
    if (status.value === 'error') {
        return error.value;
    }

    if (status.value === 'loading') {
        return 'Consultando la API v1…';
    }

    if (status.value !== 'ok') {
        return 'Escribe un nombre, CI, teléfono o procedencia para buscar.';
    }

    if (rows.value.length === 0) {
        return query.value.trim() === ''
            ? 'No hay pasajeros registrados todavía.'
            : `No se encontraron pasajeros para “${query.value.trim()}”.`;
    }

    return `Mostrando ${rows.value.length} de ${meta.value?.total ?? rows.value.length} pasajero(s).`;
});

const feedbackClass = computed(() => {
    if (status.value === 'error') {
        return 'mt-4 text-sm font-medium text-rose-600';
    }

    if (status.value === 'ok') {
        return 'mt-4 text-sm text-emerald-700';
    }

    return 'mt-4 text-sm text-slate-500';
});

const requestLabel = computed(
    () => `${endpoint}?q=${encodeURIComponent(query.value.trim())}&per_page=10`
);

const search = async () => {
    controller?.abort();
    controller = new AbortController();

    status.value = 'loading';
    error.value = '';

    try {
        const payload = await getJson(`${requestLabel.value}`, { signal: controller.signal });

        rows.value = Array.isArray(payload?.data) ? payload.data : [];
        meta.value = payload?.meta ?? null;
        status.value = 'ok';
    } catch (requestError) {
        if (requestError.name === 'AbortError') {
            return;
        }

        rows.value = [];
        meta.value = null;
        error.value =
            requestError.status === 401
                ? 'Tu sesión expiró. Vuelve a iniciar sesión para consultar la API.'
                : requestError.message;
        status.value = 'error';
    }
};

const reset = () => {
    controller?.abort();
    window.clearTimeout(debounce);
    query.value = '';
    rows.value = [];
    meta.value = null;
    status.value = 'idle';
    error.value = '';
};

watch(query, () => {
    window.clearTimeout(debounce);

    if (query.value.trim() === '') {
        reset();
        return;
    }

    debounce = window.setTimeout(search, 350);
});

onBeforeUnmount(() => {
    controller?.abort();
    window.clearTimeout(debounce);
});
</script>

<template>
    <section
        aria-labelledby="buscador-titulo"
        class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
    >
        <h2 id="buscador-titulo" class="text-base font-bold text-slate-900">Buscar pasajeros</h2>
        <p class="mt-1 text-sm text-slate-500">
            Escribe y el navegador consulta
            <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-700">GET /api/v1/pasajeros?q=…</code>.
            La tabla se arma con el JSON de la API, sin datos quemados.
        </p>

        <SearchForm
            v-model="query"
            :loading="status === 'loading'"
            @submit="search"
            @reset="reset"
        />

        <p role="status" aria-live="polite" :class="feedbackClass">
            {{ feedback }}
        </p>

        <PassengerTable v-if="rows.length > 0" :rows="rows" :edit-base="editBase" />

        <p v-if="status === 'ok'" class="mt-3 break-all font-mono text-xs text-slate-600">
            GET {{ requestLabel }} · {{ meta?.total ?? 0 }} coincidencia(s)
        </p>
    </section>
</template>
