@extends('layouts.app')

@section('title', 'Consulta API - Capital Uncia')
@section('heading', 'Consulta en vivo')
@section('subheading', 'Isla Vue 3 que consume la API v1 con fetch')

@section('actions')
    <a href="{{ url('/api/v1/salud') }}"
       class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
        Ver /api/v1/salud
    </a>
@endsection

@section('content')
    <div id="consulta-app"
         data-endpoint="{{ url('/api/v1/pasajeros') }}"
         data-edit-base="{{ url('/pasajeros') }}"
         data-health-url="{{ url('/api/v1/salud') }}">
        <p class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-500 shadow-sm">
            Cargando el buscador…
        </p>
    </div>

    <noscript>
        <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
            Activa JavaScript para usar el buscador en vivo. La API sigue disponible en
            <a href="{{ url('/api/v1/pasajeros') }}" class="font-semibold underline">/api/v1/pasajeros</a>.
        </p>
    </noscript>
@endsection

@push('scripts')
    @vite('resources/js/vue/main.js')
@endpush
