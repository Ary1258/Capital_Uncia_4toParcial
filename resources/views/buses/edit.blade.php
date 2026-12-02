@extends('layouts.app')

@section('title', 'Editar bus - Capital Uncia')
@section('heading', 'Editar bus')
@section('subheading', 'Placa ' . $bus->placa)

@section('content')
    @include('buses._form')
@endsection
