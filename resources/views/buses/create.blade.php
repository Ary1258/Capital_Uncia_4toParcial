@extends('layouts.app')

@section('title', 'Nuevo bus - Capital Uncia')
@section('heading', 'Nuevo bus')
@section('subheading', 'Registra un bus en la flota')

@section('content')
    @include('buses._form')
@endsection
