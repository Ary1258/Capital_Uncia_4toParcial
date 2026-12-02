@extends('layouts.app')

@section('title', 'Nuevo viaje - Capital Uncia')
@section('heading', 'Nuevo viaje')
@section('subheading', 'Programa una nueva salida')

@section('content')
    @include('viajes._form')
@endsection
