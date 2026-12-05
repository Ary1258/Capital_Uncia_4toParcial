@php($bus = $bus ?? null)
@php($editing = $bus !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('buses.update', $bus) : route('buses.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="placa" class="mb-1 block text-sm font-medium text-slate-700">Placa</label>
            @if ($editing)
                <input id="placa" type="text" value="{{ $bus->placa }}" disabled
                       class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 font-mono text-sm text-slate-500">
            @else
                <input id="placa" name="placa" type="text" value="{{ old('placa') }}" required maxlength="15"
                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 font-mono text-sm uppercase shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @endif
        </div>

        <div>
            <label for="capacidad" class="mb-1 block text-sm font-medium text-slate-700">Capacidad</label>
            <input id="capacidad" name="capacidad" type="number" min="1" max="80"
                   value="{{ old('capacidad', $bus?->capacidad) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="propietario" class="mb-1 block text-sm font-medium text-slate-700">Propietario</label>
            <input id="propietario" name="propietario" type="text" value="{{ old('propietario', $bus?->propietario) }}" required
                   placeholder="Ej. Juan Pérez Mamani"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            <p class="mt-1 text-xs text-slate-500">Nombre completo de la persona propietaria del bus.</p>
        </div>

        <div>
            <label for="tipo_bus" class="mb-1 block text-sm font-medium text-slate-700">Tipo de bus</label>
            <input id="tipo_bus" name="tipo_bus" type="text" value="{{ old('tipo_bus', $bus?->tipo_bus) }}" required
                   placeholder="Ej. Flota, Ejecutivo, Doble piso"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="sm:col-span-2">
            <label for="id_empresa" class="mb-1 block text-sm font-medium text-slate-700">Empresa</label>
            <select id="id_empresa" name="id_empresa" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione una empresa</option>
                @foreach ($empresas as $empresa)
                    <option value="{{ $empresa->id_empresa }}"
                        @selected((string) old('id_empresa', $bus?->id_empresa) === (string) $empresa->id_empresa)>
                        {{ $empresa->nombre_empresa }}
                    </option>
                @endforeach
            </select>
            @if ($empresas->isEmpty())
                <p class="mt-2 text-sm text-amber-700">
                    Primero debes <a href="{{ route('empresas.create') }}" class="font-semibold underline">registrar una empresa</a>.
                </p>
            @endif
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar bus' : 'Guardar bus' }}
            </button>
            <a href="{{ route('buses.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
