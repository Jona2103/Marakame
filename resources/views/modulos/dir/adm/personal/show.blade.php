@extends('layouts.clinical')
@section('title', $personal->nombre . ' ' . $personal->apellido)
@section('page-title', 'Detalle de Personal')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $personal->nombre }} {{ $personal->apellido }}</h1>
      <p class="text-muted small">
        {{ config('roles.labels')[$personal->puesto] ?? $personal->puesto }}
        · {{ $personal->areaRelation?->nombre ?? 'Sin Área' }}
      </p>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('DIR.Personal.index') }}">Personal</a></li>
        <li class="breadcrumb-item active">{{ $personal->nombre }}</li>
      </ol></nav>
    </div>
    <div>
      @if($personal->activo)
        <span class="badge" style="background:rgba(22,163,74,.12);color:#16A34A;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;">
          <i class="fas fa-check-circle me-1"></i>Activo
        </span>
      @else
        <span class="badge" style="background:#F5F5F5;color:#6B7280;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;">
          <i class="fas fa-times-circle me-1"></i>Inactivo
        </span>
      @endif
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif

<div class="row g-3">
  <div class="col-lg-4">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="45%">Nombre completo</td>
              <td><strong>{{ $personal->nombre }} {{ $personal->apellido }}</strong></td></tr>
          <tr><td class="text-muted">RFC</td>
              <td><code>{{ $personal->rfc ?? '—' }}</code></td></tr>
          <tr><td class="text-muted">Teléfono</td>
              <td>{{ $personal->telefono ?? '—' }}</td></tr>
          <tr><td class="text-muted">Reg. IMSS</td>
              <td>{{ $personal->reg_pat_imss ?? '—' }}</td></tr>
          <tr><td class="text-muted">Fecha ingreso</td>
              <td>{{ $personal->fecha_ingreso?->format('d/m/Y') ?? '—' }}</td></tr>
        </table>
      </div>
    </div>

    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Laborales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="45%">Área</td>
              <td>{{ $personal->areaRelation?->nombre ?? 'Sin Área' }}</td></tr>
          <tr><td class="text-muted">Puesto</td>
              <td>{{ config('roles.labels')[$personal->puesto] ?? $personal->puesto }}</td></tr>
          <tr><td class="text-muted">Sueldo mensual</td>
              <td><strong style="color:var(--mk-primary);">${{ number_format((float)$personal->sueldo, 2) }}</strong></td></tr>
          <tr><td class="text-muted">Quincena ref.</td>
              <td>${{ number_format((float)$personal->sueldo / 2, 2) }}</td></tr>
        </table>
      </div>
    </div>

    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-user-circle me-2 text-muted"></i>Usuario del Sistema</h5></div>
      <div class="card-body">
        @if($personal->usuario)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="45%">Correo</td>
                <td>{{ $personal->usuario->correo }}</td></tr>
            <tr><td class="text-muted">Rol</td>
                <td><code>{{ $personal->usuario->role ?? $personal->puesto }}</code></td></tr>
          </table>
        @else
          <p class="text-muted mb-0 small">
            <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Sin usuario del sistema vinculado.
          </p>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <a href="{{ route('DIR.IncidenciasADM.index', ['personal_id' => $personal->id]) }}"
           class="content-card d-block text-decoration-none" style="border-left:3px solid #DC2626;">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background:rgba(239,68,68,.1);color:#DC2626;">
              <i class="fas fa-user-times"></i>
            </div>
            <div>
              <div style="font-weight:700;font-size:15px;color:#DC2626;">Incidencias</div>
              <div style="font-size:12px;color:var(--mk-text-secondary);">Ver retardos y faltas</div>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-6">
        <a href="{{ route('DIR.Permisos.index', ['personal_id' => $personal->id]) }}"
           class="content-card d-block text-decoration-none" style="border-left:3px solid #2563EB;">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background:rgba(37,99,235,.12);color:#2563EB;">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div>
              <div style="font-weight:700;font-size:15px;color:#2563EB;">Permisos</div>
              <div style="font-size:12px;color:var(--mk-text-secondary);">Ver permisos y vacaciones</div>
            </div>
          </div>
        </a>
      </div>
    </div>

    @if(!$personal->activo)
    <div class="content-card mb-3">
      <div class="card-body text-center py-4">
        <i class="fas fa-user-slash fa-2x mb-2 text-muted"></i>
        <p class="text-muted mb-0 small">Este empleado está dado de baja.</p>
      </div>
    </div>
    @endif

    @if($personal->id_usuario)
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-file-invoice-dollar me-2 text-muted"></i>Nómina</h5>
      </div>
      <div class="card-body">
        <p class="text-muted small mb-3">Consulte el historial de nóminas del empleado en el módulo de Nómina.</p>
        <a href="{{ route('DIR.Nomina.index') }}" class="btn btn-sm btn-outline-mk">
          <i class="fas fa-external-link-alt me-2"></i>Ir a Nómina
        </a>
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
