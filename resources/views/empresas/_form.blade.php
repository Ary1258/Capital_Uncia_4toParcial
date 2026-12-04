@php($empresa = $empresa ?? null)
@php($editing = $empresa !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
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

        <div>
            <label for="oficina" class="mb-1 block text-sm font-medium text-slate-700">Oficina</label>
            <input id="oficina" name="oficina" type="text" value="{{ old('oficina', $empresa?->oficina) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="telefono" class="mb-1 block text-sm font-medium text-slate-700">Teléfono</label>
            <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $empresa?->telefono) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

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
