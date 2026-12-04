<script setup>
defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'submit', 'reset']);

const onInput = (event) => {
    emit('update:modelValue', event.target.value);
};

const onSubmit = (event) => {
    event.preventDefault();
    emit('submit');
};

const onReset = () => {
    emit('reset');
};
</script>

<template>
    <form
        class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end"
        :aria-busy="loading"
        @submit="onSubmit"
        @reset="onReset"
    >
        <div class="min-w-0 flex-1">
            <label for="api-q" class="mb-1 block text-sm font-medium text-slate-700">
                Nombre, CI, teléfono o procedencia
            </label>
            <input
                id="api-q"
                name="q"
                type="search"
                :value="modelValue"
                maxlength="100"
                autocomplete="off"
                placeholder="Ej. Ana, 4521876, Potosí…"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                @input="onInput"
            >
        </div>
        <div class="flex items-center gap-2">
            <button
                type="submit"
                :disabled="loading"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-progress disabled:opacity-60"
            >
                Buscar
            </button>
            <button
                type="reset"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                Limpiar
            </button>
        </div>
    </form>
</template>
