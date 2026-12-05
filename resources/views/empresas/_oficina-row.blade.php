<div class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-3" data-office-row>
    <label class="block">
        <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Ciudad</span>
        <input type="text" name="oficinas[{{ $index }}][ciudad]"
               value="{{ $oficina['ciudad'] ?? '' }}" required maxlength="100"
               placeholder="Ej. Uncia"
               class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </label>

    <label class="block">
        <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Dirección</span>
        <input type="text" name="oficinas[{{ $index }}][direccion]"
               value="{{ $oficina['direccion'] ?? '' }}" maxlength="150"
               placeholder="Ej. Terminal de buses, oficina 4"
               class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </label>

    <label class="block">
        <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Teléfono</span>
        <input type="tel" name="oficinas[{{ $index }}][telefono]"
               value="{{ $oficina['telefono'] ?? '' }}" maxlength="20"
               placeholder="Ej. 71234567"
               class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </label>

    <div class="flex justify-end sm:col-span-3">
        <button type="button" data-remove-office
                class="text-sm font-medium text-rose-600 hover:text-rose-800"
                @if ($isOnly) hidden @endif>
            Quitar oficina
        </button>
    </div>
</div>
