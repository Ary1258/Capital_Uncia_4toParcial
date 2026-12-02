@extends('layouts.app')

@section('title', 'Editar asiento - Capital Uncia')
@section('heading', 'Editar asiento')
@section('subheading', 'Asiento ' . $asiento->nro_asiento . ' del bus ' . $asiento->placa)

@section('content')
    @include('asientos._form')
@endsection
