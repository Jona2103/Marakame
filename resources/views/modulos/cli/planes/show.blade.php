@extends('layouts.clinical')
@section('title', 'Plan de Tratamiento')
@section('page-title', 'Plan de Tratamiento')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h1>Plan de Tratamiento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('CLI.Planes.index') }}">Planes</a></li>
          <li class="breadcrumb-item active">{{ $plan->patient?->full_name ?? 'Plan' }}</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      @if($plan->status === 'draft')
        <form method="POST" action="{{ route('CLI.Planes.approve', ['plane' => $plan->id]) }}">
          @csrf
          <button type="submit" class="btn btn-success btn-sm">
            <i class="fas fa-check me-1"></i>Aprobar Plan
          </button>
        </form>
      @endif
      <a href="{{ route('CLI.Planes.edit', ['plane' => $plan->id]) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-pen me-1"></i>Editar
      </a>
      <a href="{{ route('CLI.Planes.pdf', ['plane' => $plan->id]) }}" target="_blank" class="btn btn-outline-danger btn-sm">
        <i class="fas fa-file-pdf me-1"></i>PDF
      </a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

<div class="row g-4">

  {{-- ── Columna principal ── --}}
  <div class="col-lg-8">

    {{-- Estado + info general --}}
    <div class="content-card mb-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h5 class="fw-bold mb-1" style="font-size:16px;">
              {{ $plan->patient?->full_name ?? '—' }}
            </h5>
            <span class="text-muted" style="font-size:12px;">
              Plan del {{ $plan->plan_date->format('d/m/Y') }}
            </span>
          </div>
          @switch($plan->status)
            @case('active')
              <span class="badge badge-status badge-active fs-6">Activo</span>@break
            @case('draft')
              <span class="badge badge-status badge-pending fs-6">Borrador</span>@break
            @case('completed')
              <span class="badge badge-status badge-discharged fs-6">Completado</span>@break
            @default
              <span class="badge bg-secondary fs-6">{{ ucfirst($plan->status) }}</span>
          @endswitch
        </div>

        <div class="row g-3 pt-3" style="border-top:1px solid #F0F0F0;">
          <div class="col-sm-4">
            <span class="d-block" style="font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);margin-bottom:4px;">Creado por</span>
            <span style="font-size:14px;">{{ $plan->createdBy?->name ?? '—' }}</span>
          </div>
          <div class="col-sm-4">
            <span class="d-block" style="font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);margin-bottom:4px;">Aprobado por</span>
            <span style="font-size:14px;">{{ $plan->approvedBy?->name ?? '— Pendiente' }}</span>
          </div>
          <div class="col-sm-4">
            <span class="d-block" style="font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);margin-bottom:4px;">Estancia Est.</span>
            <span style="font-size:14px;">{{ $plan->estimated_stay_days ? $plan->estimated_stay_days . ' días' : '—' }}</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Diagnóstico y Objetivos --}}
    <div class="content-card mb-4">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Resumen Diagnóstico</h6>
        <p style="font-size:14px;line-height:1.7;white-space:pre-wrap;margin-bottom:0;">{{ $plan->diagnosis_summary }}</p>
      </div>
    </div>

    <div class="content-card mb-4">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Objetivos del Tratamiento</h6>
        <p style="font-size:14px;line-height:1.7;white-space:pre-wrap;margin-bottom:0;">{{ $plan->treatment_objectives }}</p>
      </div>
    </div>

    {{-- Planes por área --}}
    @php
      $areas = [
        'pharmacological_plan' => ['Farmacológico', 'fa-pills'],
        'psychological_plan'   => ['Psicológico',   'fa-brain'],
        'nursing_plan'         => ['Enfermería',     'fa-stethoscope'],
        'nutritional_plan'     => ['Nutricional',    'fa-apple-alt'],
        'social_work_plan'     => ['Trabajo Social', 'fa-hands-helping'],
      ];
    @endphp

    @foreach($areas as $field => [$label, $icon])
      @if($plan->$field)
        <div class="content-card mb-4">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">
              <i class="fas {{ $icon }} me-1" style="color:var(--mk-primary);"></i> Plan {{ $label }}
            </h6>
            <p style="font-size:14px;line-height:1.7;white-space:pre-wrap;margin-bottom:0;">{{ $plan->$field }}</p>
          </div>
        </div>
      @endif
    @endforeach

  </div>

  {{-- ── Panel lateral ── --}}
  <div class="col-lg-4">
    <div class="content-card" style="position:sticky;top:80px;">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Revisión</h6>

        @if($plan->next_review_date)
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-calendar-check" style="color:var(--mk-primary);"></i>
            <span style="font-size:14px;">{{ $plan->next_review_date->format('d/m/Y') }}</span>
          </div>
          @if($plan->needs_review)
            <div class="alert alert-warning py-2 px-3 mb-3" style="font-size:12px;">
              <i class="fas fa-exclamation-triangle me-1"></i> Revisión vencida
            </div>
          @endif
        @else
          <p class="text-muted" style="font-size:13px;">Sin fecha de revisión programada.</p>
        @endif

        <hr class="my-3">

        @if($plan->patient)
          <a href="{{ route('ADS.Pacientes.show', $plan->patient) }}" class="btn btn-outline-mk btn-sm w-100 mb-2">
            <i class="fas fa-user me-1"></i>Ver expediente
          </a>
        @endif
        <a href="{{ route('CLI.Planes.edit', ['plane' => $plan->id]) }}" class="btn btn-outline-secondary btn-sm w-100 mb-2">
          <i class="fas fa-pen me-1"></i>Editar plan
        </a>
        <a href="{{ route('CLI.Planes.pdf', ['plane' => $plan->id]) }}" target="_blank" class="btn btn-outline-danger btn-sm w-100">
          <i class="fas fa-file-pdf me-1"></i>Descargar PDF
        </a>
      </div>
    </div>
  </div>

</div>
@endsection
