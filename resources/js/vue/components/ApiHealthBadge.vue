<script setup>
import { inject, onMounted, ref } from 'vue';

const healthUrl = inject('healthUrl');
const state = ref('loading');
const label = ref('Comprobando API v1…');

onMounted(async () => {
    try {
        const response = await fetch(healthUrl, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const payload = await response.json();
        const connected = payload?.status === 'ok' && payload?.database === 'connected';

        state.value = connected ? 'ok' : 'error';
        label.value = connected ? 'API v1 conectada' : 'API v1 con errores';
    } catch {
        state.value = 'error';
        label.value = 'API v1 sin conexión';
    }
});
</script>

<template>
    <span
        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm"
        :data-state="state"
    >
        <span
            aria-hidden="true"
            class="h-2 w-2 rounded-full"
            :class="{
                'animate-pulse bg-indigo-400': state === 'loading',
                'bg-emerald-500': state === 'ok',
                'bg-rose-500': state === 'error',
            }"
        ></span>
        {{ label }}
    </span>
</template>
