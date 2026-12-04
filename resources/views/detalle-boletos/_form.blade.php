@php($detalle = $detalle ?? null)
@php($editing = $detalle !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('detalle-boletos.update', $detalle) : route('detalle-boletos.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="sm:col-span-2">
            <label for="id_boleto" class="mb-1 block text-sm font-medium text-slate-700">Boleto</label>
            <select id="id_boleto" name="id_boleto" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un boleto</option>
                @foreach ($boletos as $boleto)
                    <option value="{{ $boleto->id_boleto }}"
                        @selected((string) old('id_boleto', $detalle?->id_boleto ?? request('id_boleto')) === (string) $boleto->id_boleto)>
                        {{ $boleto->nro_control }} — Bs {{ number_format((float) $boleto->monto_total, 2) }} ({{ $boleto->estado }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="ci_pasajero" class="mb-1 block text-sm font-medium text-slate-700">Pasajero</label>
            <select id="ci_pasajero" name="ci_pasajero" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un pasajero</option>
                @foreach ($pasajeros as $pasajero)
                    <option value="{{ $pasajero->ci_pasajero }}"
                        @selected(old('ci_pasajero', $detalle?->ci_pasajero) === $pasajero->ci_pasajero)>
                        {{ $pasajero->ci_pasajero }} — {{ $pasajero->nombres }} {{ $pasajero->apellidos }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="id_viaje" class="mb-1 block text-sm font-medium text-slate-700">Viaje</label>
            <select id="id_viaje" name="id_viaje" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un viaje</option>
                @foreach ($viajes as $viaje)
                    <option value="{{ $viaje->id_viaje }}"
                        @selected((string) old('id_viaje', $detalle?->id_viaje) === (string) $viaje->id_viaje)>
                        {{ $viaje->origen }} → {{ $viaje->destino }}
                        · {{ \Carbon\Carbon::parse($viaje->fecha_partida)->format('d/m/Y') }}
                        · {{ $viaje->placa }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="id_asiento" class="mb-1 block text-sm font-medium text-slate-700">Asiento</label>
            <select id="id_asiento" name="id_asiento" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione un asiento</option>
                @foreach ($asientos as $asiento)
                    <option value="{{ $asiento->id_asiento }}"
                        @selected((string) old('id_asiento', $detalle?->id_asiento) === (string) $asiento->id_asiento)>
                        {{ $asiento->placa }} · N° {{ $asiento->nro_asiento }} — {{ $asiento->ubicacion }} (piso {{ $asiento->piso }})
                    </option>
                @endforeach
            </select>
            <p class="mt-2 text-xs text-slate-500">
                El asiento debe pertenecer al bus del viaje seleccionado.
            </p>
        </div>

        <div class="sm:col-span-2">
            <label for="monto" class="mb-1 block text-sm font-medium text-slate-700">Monto (Bs)</label>
            <input id="monto" name="monto" type="number" step="0.01" min="0"
                   value="{{ old('monto', $detalle?->monto) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar detalle' : 'Guardar detalle' }}
            </button>
            <a href="{{ route('detalle-boletos.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
