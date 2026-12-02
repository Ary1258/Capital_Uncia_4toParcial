@extends('layouts.app')

@section('title', 'Editar pasajero - Capital Uncia')
@section('heading', 'Editar pasajero')
@section('subheading', 'CI ' . $pasajero->ci_pasajero)

@section('content')
    @include('pasajeros._form')
@endsection
