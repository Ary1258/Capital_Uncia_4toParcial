@php($asiento = $asiento ?? null)
@php($editing = $asiento !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('asientos.update', $asiento) : route('asientos.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="sm:col-span-2">
            <label for="placa" class="mb-1 block text-sm font-medium text-slate-700">Bus</label>
            <select id="placa" name="placa" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un bus</option>
                @foreach ($buses as $bus)
                    <option value="{{ $bus->placa }}" @selected(old('placa', $asiento?->placa) === $bus->placa)>
                        {{ $bus->placa }} — {{ $bus->tipo_bus }} ({{ $bus->empresa?->nombre_empresa }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="nro_asiento" class="mb-1 block text-sm font-medium text-slate-700">N° de asiento</label>
            <input id="nro_asiento" name="nro_asiento" type="number" min="1"
                   value="{{ old('nro_asiento', $asiento?->nro_asiento) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="piso" class="mb-1 block text-sm font-medium text-slate-700">Piso</label>
            <input id="piso" name="piso" type="number" min="1" max="2"
                   value="{{ old('piso', $asiento?->piso ?? 1) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="sm:col-span-2">
            <label for="ubicacion" class="mb-1 block text-sm font-medium text-slate-700">Ubicación</label>
            <input id="ubicacion" name="ubicacion" type="text" value="{{ old('ubicacion', $asiento?->ubicacion) }}"
                   placeholder="Ej. Ventana izquierda, Pasillo" required maxlength="30"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar asiento' : 'Guardar asiento' }}
            </button>
            <a href="{{ route('asientos.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
