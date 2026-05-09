@extends('layouts.clinical')
@section('title', 'Permiso #' . $permiso->id)
@section('page-title', 'Recursos Humanos — Detalle de Permiso')

@section('content')

@php
  $statusInfo = match($permiso->estatus) {
    'pendiente' => ['label' => 'Pendiente',  'color' => '#D97706', 'bg' => 'rgba(245,158,11,.14)'],
    'aprobado'  => ['label' => 'Aprobado',   'color' => '#16A34A', 'bg' => 'rgba(22,163,74,.12)'],
    'rechazado' => ['label' => 'Rechazado',  'color' => '#DC2626', 'bg' => 'rgba(239,68,68,.12)'],
    default     => ['label' => $permiso->estatus, 'color' => '#6B7280', 'bg' => '#F5F5F5'],
  };
  $tipoLabel = match($permiso->tipo) {
    'permiso_economico' => 'Permiso Económico',
    'permiso_medico'    => 'Permiso Médico',
    'vacaciones'        => 'Vacaciones',
    'licencia_sin_goce' => 'Licencia sin Goce de Sueldo',
    default             => 'Otro',
  };
@endphp

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Permiso #{{ $permiso->id }}</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADM.Permisos.index') }}">Permisos</a></li>
        <li class="breadcrumb-item active">#{{ $permiso->id }}</li>
      </ol></nav>
    </div>
    <span style="display:inline-flex;align-items:center;gap:5px;padding:5px 14px;border-radius:20px;
                 font-size:12px;font-weight:700;background:{{ $statusInfo['bg'] }};color:{{ $statusInfo['color'] }};">
      {{ $statusInfo['label'] }}
    </span>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
  </div>
@endif

<div class="row g-3">
  {{-- Columna izquierda: datos --}}
  <div class="col-lg-7">
    <div class="content-card mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-calendar-check me-2 text-muted"></i>Detalle del Permiso</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="35%">Empleado</td>
              <td><strong>{{ $permiso->personal?->nombre }} {{ $permiso->personal?->apellido }}</strong></td></tr>
          <tr><td class="text-muted">Puesto</td>
              <td>{{ config('roles.labels')[$permiso->personal?->puesto] ?? $permiso->personal?->puesto ?? '—' }}</td></tr>
          <tr><td class="text-muted">Tipo de permiso</td>
              <td><strong>{{ $tipoLabel }}</strong></td></tr>
          <tr><td class="text-muted">Fecha inicio</td>
              <td>{{ $permiso->fecha_inicio?->format('d/m/Y') }}</td></tr>
          <tr><td class="text-muted">Fecha fin</td>
              <td>{{ $permiso->fecha_fin?->format('d/m/Y') }}</td></tr>
          <tr><td class="text-muted">Días solicitados</td>
              <td><strong style="color:var(--mk-primary);font-size:16px;">{{ $permiso->dias_solicitados }}</strong> días</td></tr>
          <tr><td class="text-muted">Motivo</td>
              <td>{{ $permiso->motivo }}</td></tr>
          <tr><td class="text-muted">Solicitado por</td>
              <td>{{ $permiso->solicitadoPor?->name ?? $permiso->solicitadoPor?->correo ?? '—' }}</td></tr>
          <tr><td class="text-muted">Fecha solicitud</td>
              <td>{{ $permiso->created_at?->format('d/m/Y H:i') }}</td></tr>
        </table>
      </div>
    </div>

    @if($permiso->estatus !== 'pendiente')
    <div class="content-card">
      <div class="card-header-custom">
        <h5>
          @if($permiso->estatus === 'aprobado')
            <i class="fas fa-check-circle me-2" style="color:#16A34A;"></i>Aprobación
          @else
            <i class="fas fa-times-circle me-2" style="color:#DC2626;"></i>Rechazo
          @endif
        </h5>
      </div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="35%">Resuelto por</td>
              <td>{{ $permiso->aprobadoPor?->name ?? $permiso->aprobadoPor?->correo ?? '—' }}</td></tr>
          <tr><td class="text-muted">Fecha resolución</td>
              <td>{{ $permiso->aprobado_en?->format('d/m/Y H:i') ?? '—' }}</td></tr>
          @if($permiso->nota_rechazo)
          <tr><td class="text-muted">Nota de rechazo</td>
              <td style="color:#DC2626;">{{ $permiso->nota_rechazo }}</td></tr>
          @endif
        </table>
      </div>
    </div>
    @endif
  </div>

  {{-- Columna derecha: acciones --}}
  <div class="col-lg-5">
    @if($permiso->estatus === 'pendiente')

    {{-- Aprobar --}}
    <div class="content-card mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-check me-2 text-muted"></i>Aprobar Permiso</h5>
      </div>
      <div class="card-body">
        <p class="text-muted small mb-3">Al aprobar, se notificará al empleado y quedará registrado el responsable.</p>
        <form method="POST" action="{{ route('ADM.Permisos.aprobar', $permiso) }}"
              onsubmit="return confirm('¿Aprobar este permiso?')">
          @csrf
          <button type="submit" class="btn btn-success w-100">
            <i class="fas fa-check-circle me-2"></i>Aprobar Permiso
          </button>
        </form>
      </div>
    </div>

    {{-- Rechazar --}}
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-times me-2 text-muted"></i>Rechazar Permiso</h5>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Permisos.rechazar', $permiso) }}">
          @csrf
          <div class="mb-3">
            <label class="form-label small">Nota de Rechazo * <span class="text-muted">(máx. 300 caracteres)</span></label>
            <textarea name="nota_rechazo" class="form-control @error('nota_rechazo') is-invalid @enderror"
                      rows="3" maxlength="300" required
                      placeholder="Indique el motivo del rechazo...">{{ old('nota_rechazo') }}</textarea>
            @error('nota_rechazo')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <button type="submit" class="btn w-100" style="border:1px solid #DC2626;color:#DC2626;border-radius:8px;"
                  onclick="return confirm('¿Rechazar este permiso?')">
            <i class="fas fa-times-circle me-2"></i>Rechazar Permiso
          </button>
        </form>
      </div>
    </div>

    @else
    {{-- Permiso ya resuelto --}}
    <div class="content-card">
      <div class="card-body text-center py-4">
        @if($permiso->estatus === 'aprobado')
          <i class="fas fa-check-circle fa-3x mb-3" style="color:#16A34A;"></i>
          <h6 class="mb-1">Permiso Aprobado</h6>
          <p class="text-muted small mb-3">Este permiso fue aprobado el {{ $permiso->aprobado_en?->format('d/m/Y') }}.</p>
        @else
          <i class="fas fa-times-circle fa-3x mb-3" style="color:#DC2626;"></i>
          <h6 class="mb-1">Permiso Rechazado</h6>
          <p class="text-muted small mb-3">Este permiso fue rechazado el {{ $permiso->aprobado_en?->format('d/m/Y') }}.</p>
        @endif
        <a href="{{ route('ADM.Permisos.index') }}" class="btn btn-outline-mk">
          <i class="fas fa-arrow-left me-2"></i>Volver al listado
        </a>
      </div>
    </div>
    @endif

    @if($permiso->personal)
    <div class="mt-3">
      <a href="{{ route('ADM.Personal.show', $permiso->personal->id) }}" class="btn btn-outline-mk w-100">
        <i class="fas fa-user me-2"></i>Ver expediente del empleado
      </a>
    </div>
    @endif
  </div>
</div>

@endsection
