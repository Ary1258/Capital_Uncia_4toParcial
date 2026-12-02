@extends('layouts.app')

@section('title', 'Nuevo boleto - Capital Uncia')
@section('heading', 'Nuevo boleto')
@section('subheading', 'Registra la venta de un boleto')

@section('content')
    @include('boletos._form')
@endsection
