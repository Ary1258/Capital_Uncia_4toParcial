@extends('layouts.app')

@section('title', 'Nueva empresa - Capital Uncia')
@section('heading', 'Nueva empresa')
@section('subheading', 'Registra una empresa de transporte')

@section('content')
    @include('empresas._form')
@endsection
