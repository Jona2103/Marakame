@extends('layouts.clinical')

@section('title', 'Dashboard')
@section('page-title', 'Panel Principal')

@section('content')
<!-- Page Header -->
<div class="page-header">
  <h1>Panel Principal</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </nav>
</div>

<!-- KPI Row -->
<div class="row g-3 mb-4">
  <div class="col-xl-3 col-md-6">
    <div class="kpi-card animate-in">
      <div class="kpi-icon icon-primary"><i class="fas fa-bed-pulse"></i></div>
      <div class="kpi-value">{{ $stats['active_patients'] }}</div>
      <div class="kpi-label">Pacientes Activos</div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="kpi-card animate-in animate-delay-1">
      <div class="kpi-icon icon-accent"><i class="fas fa-door-open"></i></div>
      <div class="kpi-value">{{ $stats['active_admissions'] }}</div>
      <div class="kpi-label">Internados</div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="kpi-card animate-in animate-delay-2">
      <div class="kpi-icon icon-danger"><i class="fas fa-file-pen"></i></div>
      <div class="kpi-value">{{ $stats['unsigned_notes'] }}</div>
      <div class="kpi-label">Notas Sin Firmar</div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="kpi-card animate-in animate-delay-3">
      <div class="kpi-icon icon-success"><i class="fas fa-calendar-check"></i></div>
      <div class="kpi-value">{{ $stats['today_sessions'] }}</div>
      <div class="kpi-label">Sesiones Hoy</div>
    </div>
  </div>
</div>

<!-- Quick Actions + Upcoming Sessions -->
<div class="row g-3 mb-4">
  <div class="col-lg-4">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-bolt me-2 text-muted"></i>Acciones Rápidas</h5>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6"><a href="{{ route('admissions.create') }}" class="quick-action"><i class="fas fa-user-plus"></i><span>Nuevo Ingreso</span></a></div>
          <div class="col-6"><a href="{{ route('sessions.create') }}" class="quick-action"><i class="fas fa-notes-medical"></i><span>Nueva Sesión</span></a></div>
          <div class="col-6"><a href="{{ route('vitals.create') }}" class="quick-action"><i class="fas fa-heartbeat"></i><span>Signos Vitales</span></a></div>
          <div class="col-6"><a href="{{ route('notes.create') }}" class="quick-action"><i class="fas fa-file-medical"></i><span>Nota Evolución</span></a></div>
          <div class="col-6"><a href="{{ route('receipts.create') }}" class="quick-action"><i class="fas fa-file-invoice-dollar"></i><span>Nuevo Recibo</span></a></div>
          <div class="col-6"><a href="{{ route('patients.create') }}" class="quick-action"><i class="fas fa-user-injured"></i><span>Nuevo Paciente</span></a></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-calendar-day me-2 text-muted"></i>Próximas Sesiones</h5>
        <a href="{{ route('sessions.index', ['status' => 'scheduled']) }}" class="btn btn-sm btn-outline-mk">Ver todas</a>
      </div>
      <div class="card-body p-0">
        @if($stats['upcoming_sessions']->count() > 0)
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead>
              <tr><th>Hora</th><th>Paciente</th><th>Tipo</th><th>Terapeuta</th><th>Estado</th></tr>
            </thead>
            <tbody>
              @foreach($stats['upcoming_sessions'] as $session)
              <tr>
                <td><span class="text-muted">{{ $session->session_date->format('H:i') }}</span></td>
                <td>{{ $session->patient->full_name }}</td>
                <td>{{ ucfirst($session->session_type) }}</td>
                <td>{{ $session->therapist->name }}</td>
                <td><span class="badge badge-status badge-pending">Programada</span></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="text-center py-4 text-muted">
          <i class="fas fa-calendar-check fa-2x mb-2"></i>
          <p>No hay sesiones programadas próximamente.</p>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Recent Notes + Finance Summary -->
<div class="row g-3">
  <div class="col-lg-8">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-timeline me-2 text-muted"></i>Últimas Notas de Evolución</h5>
        <a href="{{ route('notes.index') }}" class="btn btn-sm btn-outline-mk">Ver todo</a>
      </div>
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead>
              <tr><th>Fecha</th><th>Paciente</th><th>Tipo</th><th>Autor</th><th>Estado</th></tr>
            </thead>
            <tbody>
              @foreach($stats['recent_notes'] as $note)
              <tr>
                <td><span class="text-muted">{{ $note->note_date->format('d/m H:i') }}</span></td>
                <td><a href="{{ route('patients.show', $note->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $note->patient->full_name }}</a></td>
                <td>{{ ucfirst(str_replace('_', ' ', $note->note_type)) }}</td>
                <td>{{ $note->author->name }}</td>
                <td>
                  @if($note->is_signed)
                    <span class="badge badge-status badge-active"><i class="fas fa-lock me-1"></i>Firmada</span>
                  @else
                    <span class="badge badge-status badge-pending">Pendiente</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-coins me-2 text-muted"></i>Resumen Financiero</h5>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded" style="background:rgba(25,135,84,0.06);">
          <div>
            <div style="font-size:12px;color:var(--mk-text-secondary);">RECIBOS PENDIENTES</div>
            <div style="font-size:24px;font-weight:800;color:var(--mk-text);">{{ $stats['pending_receipts'] }}</div>
          </div>
          <i class="fas fa-file-invoice text-success fa-2x" style="opacity:0.4;"></i>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background:rgba(var(--mk-primary-rgb),0.06);">
          <div>
            <div style="font-size:12px;color:var(--mk-text-secondary);">MONTO PENDIENTE</div>
            <div style="font-size:24px;font-weight:800;color:var(--mk-primary);">${{ number_format($stats['pending_amount'], 0) }}</div>
          </div>
          <i class="fas fa-dollar-sign fa-2x" style="color:var(--mk-primary);opacity:0.4;"></i>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
