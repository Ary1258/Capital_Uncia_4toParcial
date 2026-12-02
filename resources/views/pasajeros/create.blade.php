@extends('layouts.app')

@section('title', 'Nuevo pasajero - Capital Uncia')
@section('heading', 'Nuevo pasajero')
@section('subheading', 'Completa los datos del pasajero')

@section('content')
    @include('pasajeros._form')
@endsection
