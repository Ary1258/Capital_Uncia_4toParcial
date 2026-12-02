@extends('layouts.app')

@section('title', 'Editar boleto - Capital Uncia')
@section('heading', 'Editar boleto')
@section('subheading', 'N° ' . $boleto->nro_control)

@section('content')
    @include('boletos._form')
@endsection
