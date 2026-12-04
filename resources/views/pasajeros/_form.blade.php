@php($pasajero = $pasajero ?? null)
@php($editing = $pasajero !== null)

<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $editing ? route('pasajeros.update', $pasajero->ci_pasajero) : route('pasajeros.store') }}"
          method="POST" data-validate class="grid gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="ci_pasajero" class="mb-1 block text-sm font-medium text-slate-700">CI</label>
            @if ($editing)
                <input id="ci_pasajero" type="text" value="{{ $pasajero->ci_pasajero }}" disabled
                       class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
            @else
                <input id="ci_pasajero" name="ci_pasajero" type="text" value="{{ old('ci_pasajero') }}" required
                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @endif
        </div>

        <div>
            <label for="edad" class="mb-1 block text-sm font-medium text-slate-700">Edad</label>
            <input id="edad" name="edad" type="number" min="1" max="120" value="{{ old('edad', $pasajero?->edad) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="nombres" class="mb-1 block text-sm font-medium text-slate-700">Nombres</label>
            <input id="nombres" name="nombres" type="text" value="{{ old('nombres', $pasajero?->nombres) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="apellidos" class="mb-1 block text-sm font-medium text-slate-700">Apellidos</label>
            <input id="apellidos" name="apellidos" type="text" value="{{ old('apellidos', $pasajero?->apellidos) }}" required
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="telefono" class="mb-1 block text-sm font-medium text-slate-700">Teléfono</label>
            <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $pasajero?->telefono) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div>
            <label for="genero" class="mb-1 block text-sm font-medium text-slate-700">Género</label>
            <select id="genero" name="genero"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Seleccione</option>
                @foreach (['Masculino', 'Femenino', 'Otro'] as $genero)
                    <option value="{{ $genero }}" @selected(old('genero', $pasajero?->genero) === $genero)>
                        {{ $genero }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="procedencia" class="mb-1 block text-sm font-medium text-slate-700">Procedencia</label>
            <input id="procedencia" name="procedencia" type="text" value="{{ old('procedencia', $pasajero?->procedencia) }}"
                   class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex items-center gap-3 sm:col-span-2">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                {{ $editing ? 'Actualizar pasajero' : 'Guardar pasajero' }}
            </button>
            <a href="{{ route('pasajeros.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Cancelar
            </a>
        </div>
    </form>
</div>
