@php($viaje = $viaje ?? null)
@php($editing = $viaje !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('viajes.update', $viaje) : route('viajes.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="origen" class="mb-1 block text-sm font-medium text-slate-700">Origen</label>
            <input id="origen" name="origen" type="text" value="{{ old('origen', $viaje?->origen) }}" required maxlength="100"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="destino" class="mb-1 block text-sm font-medium text-slate-700">Destino</label>
            <input id="destino" name="destino" type="text" value="{{ old('destino', $viaje?->destino) }}" required maxlength="100"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="fecha_partida" class="mb-1 block text-sm font-medium text-slate-700">Fecha de partida</label>
            <input id="fecha_partida" name="fecha_partida" type="date"
                   value="{{ old('fecha_partida', $viaje ? \Carbon\Carbon::parse($viaje->fecha_partida)->format('Y-m-d') : '') }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="hora_salida" class="mb-1 block text-sm font-medium text-slate-700">Hora de salida</label>
            <input id="hora_salida" name="hora_salida" type="time"
                   value="{{ old('hora_salida', $viaje?->hora_salida ? substr($viaje->hora_salida, 0, 5) : '') }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="fecha_llegada" class="mb-1 block text-sm font-medium text-slate-700">Fecha de llegada</label>
            <input id="fecha_llegada" name="fecha_llegada" type="date"
                   value="{{ old('fecha_llegada', $viaje?->fecha_llegada ? \Carbon\Carbon::parse($viaje->fecha_llegada)->format('Y-m-d') : '') }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="hora_llegada" class="mb-1 block text-sm font-medium text-slate-700">Hora de llegada</label>
            <input id="hora_llegada" name="hora_llegada" type="time"
                   value="{{ old('hora_llegada', $viaje?->hora_llegada ? substr($viaje->hora_llegada, 0, 5) : '') }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="sm:col-span-2">
            <label for="placa" class="mb-1 block text-sm font-medium text-slate-700">Bus</label>
            <select id="placa" name="placa" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un bus</option>
                @foreach ($buses as $bus)
                    <option value="{{ $bus->placa }}" @selected(old('placa', $viaje?->placa) === $bus->placa)>
                        {{ $bus->placa }} — {{ $bus->tipo_bus }} ({{ $bus->capacidad }} asientos) · {{ $bus->empresa?->nombre_empresa }}
                    </option>
                @endforeach
            </select>
            @if ($buses->isEmpty())
                <p class="mt-2 text-sm text-amber-700">
                    Primero debes <a href="{{ route('buses.create') }}" class="font-semibold underline">registrar un bus</a>.
                </p>
            @endif
        </div>

        <div class="sm:col-span-2">
            <label for="estado" class="mb-1 block text-sm font-medium text-slate-700">Estado</label>
            <select id="estado" name="estado" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @foreach (['PROGRAMADO', 'EN_CURSO', 'FINALIZADO', 'CANCELADO'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $viaje?->estado ?? 'PROGRAMADO') === $estado)>
                        {{ $estado }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar viaje' : 'Guardar viaje' }}
            </button>
            <a href="{{ route('viajes.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
