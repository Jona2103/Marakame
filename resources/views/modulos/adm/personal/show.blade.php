@extends('layouts.clinical')
@section('title', $personal->nombre . ' ' . $personal->apellido)
@section('page-title', 'Detalle de Personal')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $personal->nombre }} {{ $personal->apellido }}</h1>
      <p class="text-muted small">{{ $personal->puesto }} · {{ $personal->area }}</p>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADM.Personal.index') }}">Personal</a></li>
        <li class="breadcrumb-item active">{{ $personal->nombre }}</li>
      </ol></nav>
    </div>
    <a href="{{ route('ADM.Personal.edit', $personal) }}" class="btn btn-outline-secondary"><i class="fas fa-pen me-2"></i>Editar</a>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="row g-3">
  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Nombre completo</td><td><strong>{{ $personal->nombre }} {{ $personal->apellido }}</strong></td></tr>
          <tr><td class="text-muted">RFC</td><td><code>{{ $personal->rfc }}</code></td></tr>
          <tr><td class="text-muted">Teléfono</td><td>{{ $personal->telefono ?? '—' }}</td></tr>
          <tr><td class="text-muted">Reg. Patronal IMSS</td><td>{{ $personal->reg_pat_imss ?? '—' }}</td></tr>
          <tr><td class="text-muted">Fecha de ingreso</td><td>{{ $personal->fecha_ingreso?->format('d/m/Y') ?? '—' }}</td></tr>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Laborales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Área</td><td>{{ $personal->area }}</td></tr>
          <tr><td class="text-muted">Puesto</td><td>{{ $personal->puesto }}</td></tr>
          <tr><td class="text-muted">Sueldo mensual</td><td><strong style="color:var(--mk-primary);">${{ number_format((float)$personal->sueldo, 2) }}</strong></td></tr>
          <tr><td class="text-muted">Quincena referencia</td><td>${{ number_format((float)$personal->sueldo / 2, 2) }}</td></tr>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-user-circle me-2 text-muted"></i>Usuario del Sistema</h5></div>
      <div class="card-body">
        @if($personal->usuario)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="20%">Nombre</td><td>{{ $personal->usuario->name }}</td></tr>
            <tr><td class="text-muted">Email</td><td>{{ $personal->usuario->email }}</td></tr>
            <tr><td class="text-muted">Rol</td><td><span class="badge badge-status badge-active">{{ $personal->usuario->role }}</span></td></tr>
          </table>
        @else
          <p class="text-muted mb-0"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Sin usuario del sistema vinculado.</p>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
