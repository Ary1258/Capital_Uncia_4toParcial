@extends('layouts.app')

@section('title', 'Editar viaje - Capital Uncia')
@section('heading', 'Editar viaje')
@section('subheading', $viaje->origen . ' → ' . $viaje->destino)

@section('content')
    @include('viajes._form')
@endsection
