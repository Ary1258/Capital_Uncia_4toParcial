@extends('layouts.app')

@section('title', 'Editar detalle de boleto - Capital Uncia')
@section('heading', 'Editar detalle de boleto')
@section('subheading', 'Boleto #' . $detalle->id_boleto)

@section('content')
    @include('detalle-boletos._form')
@endsection
