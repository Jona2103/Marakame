@extends('layouts.clinical')
@section('title', 'Sesión de Terapia')
@section('page-title', 'Sesión de Terapia')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.Sesiones.index') }}">Sesiones</a></li>
          <li class="breadcrumb-item active">{{ strtoupper(substr($sesion->id, 0, 8)) }}</li>
        </ol>
      </nav>
      <h1>Sesión de Terapia</h1>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('CLI.Sesiones.pdf', $sesion) }}" target="_blank" class="btn btn-outline-mk">
        <i class="fas fa-file-pdf me-1"></i>PDF
      </a>
      <a href="{{ route('DIR.Sesiones.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Regresar
      </a>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">

    {{-- Info general --}}
    <div class="content-card mb-4">
      <div class="card-header-custom">
        <h5><i class="fas fa-info-circle me-2" style="color:var(--mk-primary);"></i>Información de la Sesión</h5>
        @switch($sesion->status)
          @case('completed') <span class="badge badge-status badge-active">Completada</span> @break
          @case('scheduled') <span class="badge badge-status badge-pending">Programada</span> @break
          @case('cancelled') <span class="badge badge-status badge-discharged">Cancelada</span> @break
          @default <span class="badge bg-secondary">{{ ucfirst($sesion->status) }}</span>
        @endswitch
      </div>
      <div class="card-body">
        <div class="row g-3" style="font-size:13px;">
          <div class="col-md-3">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Fecha</div>
            <div class="fw-semibold">{{ $sesion->session_date->format('d/m/Y') }}</div>
          </div>
          <div class="col-md-3">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Hora</div>
            <div class="fw-semibold">{{ $sesion->session_date->format('H:i') }}</div>
          </div>
          <div class="col-md-3">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Duración</div>
            <div class="fw-semibold">{{ $sesion->duration_minutes ?? '—' }} min</div>
          </div>
          <div class="col-md-3">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Modalidad</div>
            <div class="fw-semibold">{{ ucfirst($sesion->modality ?? '—') }}</div>
          </div>
          <div class="col-md-6">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Tipo de sesión</div>
            <div class="fw-semibold">{{ ucfirst($sesion->session_type ?? '—') }}</div>
          </div>
          <div class="col-md-6">
            <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Tema</div>
            <div class="fw-semibold">{{ $sesion->session_topic ?? '—' }}</div>
          </div>
        </div>
      </div>
    </div>

    @if($sesion->session_notes)
    <div class="content-card mb-4">
      <div class="card-header-custom"><h5><i class="fas fa-file-alt me-2" style="color:var(--mk-primary);"></i>Notas de Sesión</h5></div>
      <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $sesion->session_notes }}</div>
    </div>
    @endif

    @if($sesion->homework)
    <div class="content-card mb-4">
      <div class="card-header-custom"><h5><i class="fas fa-tasks me-2" style="color:var(--mk-primary);"></i>Tarea / Compromiso</h5></div>
      <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $sesion->homework }}</div>
    </div>
    @endif

    @if($sesion->next_session_plan)
    <div class="content-card mb-4">
      <div class="card-header-custom"><h5><i class="fas fa-calendar-plus me-2" style="color:var(--mk-primary);"></i>Plan para Próxima Sesión</h5></div>
      <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $sesion->next_session_plan }}</div>
    </div>
    @endif

  </div>

  <div class="col-lg-4">
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr>
            <td class="text-muted">Paciente:</td>
            <td>
              @if($sesion->patient)
                <a href="{{ route('DIR.Pacientes.show', $sesion->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
                  {{ $sesion->patient->full_name }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
          </tr>
          <tr>
            <td class="text-muted">Terapeuta:</td>
            <td>{{ $sesion->therapist->name ?? '—' }}</td>
          </tr>
          @if($sesion->patient_mood)
          <tr>
            <td class="text-muted">Estado ánimo:</td>
            <td>{{ ucfirst($sesion->patient_mood) }}</td>
          </tr>
          @endif
          @if($sesion->treatmentPlan)
          <tr>
            <td class="text-muted">Plan de trato.:</td>
            <td>
              <a href="{{ route('DIR.Planes.show', $sesion->treatmentPlan) }}" style="color:var(--mk-primary);text-decoration:none;font-size:12px;">
                <i class="fas fa-file-medical me-1"></i>Ver plan
              </a>
            </td>
          </tr>
          @endif
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
