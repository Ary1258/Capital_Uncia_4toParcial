<script setup>
const props = defineProps({
    rows: {
        type: Array,
        required: true,
    },
    editBase: {
        type: String,
        default: '/pasajeros',
    },
});

const columns = [
    { key: 'ci_pasajero', label: 'CI' },
    { key: 'nombres', label: 'Nombres' },
    { key: 'apellidos', label: 'Apellidos' },
    { key: 'edad', label: 'Edad' },
    { key: 'telefono', label: 'Teléfono' },
    { key: 'procedencia', label: 'Procedencia' },
];

const editUrl = (ci) => `${props.editBase}/${encodeURIComponent(ci)}/edit`;

const display = (value) => (value === null || value === undefined || value === '' ? '—' : value);
</script>

<template>
    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">
                Resultados de la búsqueda de pasajeros obtenidos desde la API v1
            </caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th v-for="column in columns" :key="column.key" scope="col" class="px-3 py-2">
                        {{ column.label }}
                    </th>
                    <th scope="col" class="px-3 py-2 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr
                    v-for="(pasajero, index) in rows"
                    :key="pasajero.ci_pasajero ?? index"
                    class="hover:bg-slate-50"
                >
                    <td
                        v-for="column in columns"
                        :key="column.key"
                        class="px-3 py-2 align-top text-slate-600"
                    >
                        {{ display(pasajero[column.key]) }}
                    </td>
                    <td class="px-3 py-2 text-right">
                        <a
                            :href="editUrl(pasajero.ci_pasajero)"
                            class="font-medium text-indigo-600 hover:text-indigo-800"
                        >
                            Editar
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
