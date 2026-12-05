@extends('layouts.app')

@section('title', 'Empresas - Capital Uncia')
@section('heading', 'Empresas')
@section('subheading', 'Empresas de transporte registradas')

@section('actions')
    <a href="{{ route('empresas.create') }}"
       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Nueva empresa
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <caption class="sr-only">Listado de empresas de transporte registradas</caption>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Empresa</th>
                    <th scope="col" class="px-4 py-3">Oficinas</th>
                    <th scope="col" class="px-4 py-3">Teléfono</th>
                    <th scope="col" class="px-4 py-3">Buses</th>
                    <th scope="col" class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($empresas as $empresa)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $empresa->nombre_empresa }}</td>
                        <td class="px-4 py-3">
                            @if ($empresa->oficinas->isEmpty())
                                <span class="text-slate-400">Sin oficinas</span>
                            @else
                                <ul class="flex flex-wrap gap-1.5">
                                    @foreach ($empresa->oficinas as $oficina)
                                        <li class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-200">
                                            {{ $oficina->ciudad }}
                                            @if ($oficina->direccion)
                                                <span class="sr-only"> — {{ $oficina->direccion }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $empresa->telefono ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                {{ $empresa->buses_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('empresas.edit', $empresa) }}"
                                   class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                <form action="{{ route('empresas.destroy', $empresa) }}" method="POST"
                                      data-confirm="¿Eliminar la empresa {{ $empresa->nombre_empresa }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 hover:text-rose-800">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                            No hay empresas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $empresas->links() }}</div>
@endsection
