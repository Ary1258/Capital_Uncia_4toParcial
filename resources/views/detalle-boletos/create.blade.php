@extends('layouts.app')

@section('title', 'Nuevo detalle de boleto - Capital Uncia')
@section('heading', 'Nuevo detalle de boleto')
@section('subheading', 'Asigna un pasajero y un asiento a un boleto')

@section('content')
    @include('detalle-boletos._form')
@endsection
