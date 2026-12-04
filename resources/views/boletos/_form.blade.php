@php($boleto = $boleto ?? null)
@php($editing = $boleto !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('boletos.update', $boleto) : route('boletos.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="nro_control" class="mb-1 block text-sm font-medium text-slate-700">N° de control</label>
            <input id="nro_control" name="nro_control" type="text" value="{{ old('nro_control', $boleto?->nro_control) }}"
                   required maxlength="30"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 font-mono text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="fecha_compra" class="mb-1 block text-sm font-medium text-slate-700">Fecha de compra</label>
            <input id="fecha_compra" name="fecha_compra" type="datetime-local"
                   value="{{ old('fecha_compra', $boleto?->fecha_compra ? \Carbon\Carbon::parse($boleto->fecha_compra)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="monto_total" class="mb-1 block text-sm font-medium text-slate-700">Monto total (Bs)</label>
            <input id="monto_total" name="monto_total" type="number" step="0.01" min="0"
                   value="{{ old('monto_total', $boleto?->monto_total) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="estado" class="mb-1 block text-sm font-medium text-slate-700">Estado</label>
            <select id="estado" name="estado" required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @foreach (['PAGADO', 'RESERVADO', 'ANULADO'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $boleto?->estado ?? 'PAGADO') === $estado)>
                        {{ $estado }}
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
                        @selected((string) old('id_viaje', $boleto?->id_viaje) === (string) $viaje->id_viaje)>
                        {{ $viaje->origen }} → {{ $viaje->destino }}
                        · {{ \Carbon\Carbon::parse($viaje->fecha_partida)->format('d/m/Y') }}
                        {{ substr($viaje->hora_salida, 0, 5) }}
                        · {{ $viaje->placa }}
                    </option>
                @endforeach
            </select>
            @if ($viajes->isEmpty())
                <p class="mt-2 text-sm text-amber-700">
                    Primero debes <a href="{{ route('viajes.create') }}" class="font-semibold underline">programar un viaje</a>.
                </p>
            @endif
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar boleto' : 'Guardar boleto' }}
            </button>
            <a href="{{ route('boletos.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
