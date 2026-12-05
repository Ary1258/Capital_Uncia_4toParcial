@php
    $empresa = $empresa ?? null;
    $editing = $empresa !== null;
@endphp

@php
    $oficinas = old('oficinas');

    if ($oficinas === null) {
        $oficinas = $empresa?->oficinas?->map(fn ($oficina) => [
            'ciudad' => $oficina->ciudad,
            'direccion' => $oficina->direccion,
            'telefono' => $oficina->telefono,
        ])->all() ?? [];
    }

    if ($oficinas === []) {
        $oficinas = [['ciudad' => '', 'direccion' => '', 'telefono' => '']];
    }

    $oficinas = array_values($oficinas);
    $oficinasCount = count($oficinas);
@endphp

<div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('empresas.update', $empresa) : route('empresas.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="sm:col-span-2">
            <label for="nombre_empresa" class="mb-1 block text-sm font-medium text-slate-700">Nombre de la empresa</label>
            <input id="nombre_empresa" name="nombre_empresa" type="text"
                   value="{{ old('nombre_empresa', $empresa?->nombre_empresa) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="sm:col-span-2">
            <label for="telefono" class="mb-1 block text-sm font-medium text-slate-700">Teléfono de la empresa</label>
            <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $empresa?->telefono) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <fieldset class="sm:col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-4" data-office-fields>
            <legend class="px-1 text-sm font-semibold text-slate-800">Oficinas</legend>
            <p class="text-xs text-slate-500">
                Registra cada ciudad donde la empresa tiene atención al público.
            </p>

            <div class="mt-4 space-y-3" data-office-list aria-live="polite">
                @foreach ($oficinas as $index => $oficina)
                    @include('empresas._oficina-row', [
                        'index' => $index,
                        'oficina' => $oficina,
                        'isOnly' => $oficinasCount === 1,
                    ])
                @endforeach
            </div>

            <template data-office-template>
                @include('empresas._oficina-row', [
                    'index' => '__INDEX__',
                    'oficina' => ['ciudad' => '', 'direccion' => '', 'telefono' => ''],
                    'isOnly' => false,
                ])
            </template>

            <button type="button" data-add-office
                    class="mt-4 inline-flex items-center rounded-md border border-indigo-200 bg-white px-3 py-2 text-sm font-semibold text-indigo-700 shadow-sm hover:bg-indigo-50">
                + Agregar oficina
            </button>
        </fieldset>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar empresa' : 'Guardar empresa' }}
            </button>
            <a href="{{ route('empresas.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
