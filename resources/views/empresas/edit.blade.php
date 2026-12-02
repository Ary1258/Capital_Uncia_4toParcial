@extends('layouts.app')

@section('title', 'Editar empresa - Capital Uncia')
@section('heading', 'Editar empresa')
@section('subheading', $empresa->nombre_empresa)

@section('content')
    @include('empresas._form')
@endsection
