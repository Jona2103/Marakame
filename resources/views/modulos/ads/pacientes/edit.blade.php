@extends('layouts.clinical')
@section('title', 'Editar — ' . $patient->full_name)
@section('page-title', 'Editar Paciente')
@section('content')
@include('modulos.ads.pacientes.create', ['patient' => $patient])
@endsection
