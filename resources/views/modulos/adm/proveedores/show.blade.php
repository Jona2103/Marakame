@extends('layouts.clinical')
@section('title', $proveedor->nombre)
@section('page-title', 'Detalle de Proveedor')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $proveedor->nombre }}</h1>
      @if($proveedor->nombre_comercial)<p class="text-muted small">{{ $proveedor->nombre_comercial }}</p>@endif
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADM.Proveedores.index') }}">Proveedores</a></li>
        <li class="breadcrumb-item active">{{ $proveedor->nombre }}</li>
      </ol></nav>
    </div>
    <div class="d-flex gap-2 align-items-start">
      <span class="badge badge-status {{ $proveedor->activo ? 'badge-active' : 'badge-inactive' }} mt-1">
        {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
      </span>
      <a href="{{ route('ADM.Proveedores.edit', $proveedor) }}" class="btn btn-outline-secondary"><i class="fas fa-pen me-2"></i>Editar</a>
    </div>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="row g-3">
  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Generales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Razón social</td><td><strong>{{ $proveedor->nombre }}</strong></td></tr>
          @if($proveedor->nombre_comercial)
          <tr><td class="text-muted">Nombre comercial</td><td>{{ $proveedor->nombre_comercial }}</td></tr>
          @endif
          <tr><td class="text-muted">RFC</td><td><code>{{ $proveedor->rfc }}</code></td></tr>
          <tr><td class="text-muted">Teléfono</td><td>{{ $proveedor->telefono ?? '—' }}</td></tr>
          <tr><td class="text-muted">Email</td><td>{{ $proveedor->email ?? '—' }}</td></tr>
        </table>
      </div>
    </div>

    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-user-tie me-2 text-muted"></i>Contacto</h5></div>
      <div class="card-body">
        @if($proveedor->contacto_nombre || $proveedor->contacto_telefono)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="40%">Contacto</td><td>{{ $proveedor->contacto_nombre ?? '—' }}</td></tr>
            <tr><td class="text-muted">Teléfono</td><td>{{ $proveedor->contacto_telefono ?? '—' }}</td></tr>
          </table>
        @else
          <p class="text-muted mb-0">Sin datos de contacto registrados.</p>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-university me-2 text-muted"></i>Datos Bancarios</h5></div>
      <div class="card-body">
        @if($proveedor->banco || $proveedor->clabe)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="40%">Banco</td><td>{{ $proveedor->banco ?? '—' }}</td></tr>
            <tr><td class="text-muted">CLABE</td><td><code>{{ $proveedor->clabe ?? '—' }}</code></td></tr>
            <tr><td class="text-muted">No. Cuenta</td><td>{{ $proveedor->cuenta_bancaria ?? '—' }}</td></tr>
          </table>
        @else
          <p class="text-muted mb-0">Sin datos bancarios registrados.</p>
        @endif
      </div>
    </div>

    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-map-marker-alt me-2 text-muted"></i>Dirección</h5></div>
      <div class="card-body">
        @if($proveedor->direccion)
          <p class="mb-1">{{ $proveedor->direccion }}</p>
          <p class="mb-0 text-muted">{{ implode(', ', array_filter([$proveedor->ciudad, $proveedor->estado, $proveedor->cp])) }}</p>
        @else
          <p class="text-muted mb-0">Sin dirección registrada.</p>
        @endif
      </div>
    </div>

    @if($proveedor->notas)
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-sticky-note me-2 text-muted"></i>Notas</h5></div>
      <div class="card-body"><p class="mb-0">{{ $proveedor->notas }}</p></div>
    </div>
    @endif
  </div>
</div>
@endsection
