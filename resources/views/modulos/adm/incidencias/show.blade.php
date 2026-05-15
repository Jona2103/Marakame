@extends('layouts.clinical')
@section('title', 'Detalle Incidencia')
@section('page-title', 'Recursos Humanos — Incidencia')

@section('content')

@php
  $tipoInfo = match($incidencia->tipo) {
    'retardo'             => ['label' => 'Retardo',             'color' => '#D97706', 'bg' => 'rgba(245,158,11,.14)'],
    'falta_justificada'   => ['label' => 'Falta Justificada',   'color' => '#2563EB', 'bg' => 'rgba(37,99,235,.12)'],
    'falta_injustificada' => ['label' => 'Falta Injustificada', 'color' => '#DC2626', 'bg' => 'rgba(239,68,68,.12)'],
    'ausencia_temporal'   => ['label' => 'Ausencia Temporal',   'color' => '#EA580C', 'bg' => 'rgba(249,115,22,.14)'],
    default               => ['label' => $incidencia->tipo,     'color' => '#6B7280', 'bg' => '#F5F5F5'],
  };
@endphp

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Incidencia #{{ $incidencia->id }}</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADM.Incidencias.index') }}">Incidencias</a></li>
        <li class="breadcrumb-item active">#{{ $incidencia->id }}</li>
      </ol></nav>
    </div>
    <span style="display:inline-flex;align-items:center;gap:5px;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;
                 background:{{ $tipoInfo['bg'] }};color:{{ $tipoInfo['color'] }};">
      {{ $tipoInfo['label'] }}
    </span>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif

<div class="row g-3">
  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-calendar-day me-2 text-muted"></i>Detalle de la Incidencia</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Tipo</td>
              <td><span style="font-weight:700;color:{{ $tipoInfo['color'] }};">{{ $tipoInfo['label'] }}</span></td></tr>
          <tr><td class="text-muted">Fecha</td>
              <td><strong>{{ $incidencia->fecha?->format('d/m/Y') }}</strong></td></tr>
          <tr><td class="text-muted">Descripción</td>
              <td>{{ $incidencia->descripcion ?? '—' }}</td></tr>
          <tr><td class="text-muted">Registrado en</td>
              <td>{{ $incidencia->created_at?->format('d/m/Y H:i') }}</td></tr>
          <tr><td class="text-muted">Registrado por</td>
              <td>{{ $incidencia->registradoPor?->name ?? $incidencia->registradoPor?->correo ?? '—' }}</td></tr>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-user me-2 text-muted"></i>Datos del Empleado</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Nombre</td>
              <td><strong>{{ $incidencia->personal?->nombre }} {{ $incidencia->personal?->apellido }}</strong></td></tr>
          <tr><td class="text-muted">Puesto</td>
              <td>{{ config('roles.labels')[$incidencia->personal?->puesto] ?? $incidencia->personal?->puesto ?? '—' }}</td></tr>
          <tr><td class="text-muted">RFC</td>
              <td><code>{{ $incidencia->personal?->rfc ?? '—' }}</code></td></tr>
        </table>
        @if($incidencia->personal)
        <div class="mt-3">
          <a href="{{ route('ADM.Personal.show', $incidencia->personal->id) }}" class="btn btn-sm btn-outline-mk">
            <i class="fas fa-user me-1"></i>Ver expediente
          </a>
        </div>
        @endif
      </div>
    </div>

    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-tools me-2 text-muted"></i>Acciones</h5>
      </div>
      <div class="card-body">
        @canWrite
        <form method="POST" action="{{ route('ADM.Incidencias.destroy', $incidencia) }}"
              onsubmit="return confirm('¿Está seguro de eliminar esta incidencia? Esta acción no se puede deshacer.')">
          @csrf @method('DELETE')
          <button type="submit" class="btn w-100" style="border:1px solid #DC2626;color:#DC2626;border-radius:8px;">
            <i class="fas fa-trash me-2"></i>Eliminar Incidencia
          </button>
        </form>
        @endcanWrite
      </div>
    </div>
  </div>
</div>

@endsection
