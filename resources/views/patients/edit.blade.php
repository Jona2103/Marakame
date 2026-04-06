@extends('layouts.clinical')
@section('title', 'Editar — ' . $patient->full_name)
@section('page-title', 'Editar Paciente')
@section('content')
@include('patients.create', ['patient' => $patient])
@endsection
