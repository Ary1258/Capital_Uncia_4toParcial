@extends('layouts.app')

@section('title', 'Nuevo asiento - Capital Uncia')
@section('heading', 'Nuevo asiento')
@section('subheading', 'Agrega un asiento a un bus')

@section('content')
    @include('asientos._form')
@endsection
