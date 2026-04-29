@extends('layouts.clinical')
@section('title', 'Nuevo Plan de Tratamiento')
@section('page-title', 'Plan de Tratamiento')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nuevo Plan de Tratamiento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('CLI.Planes.index') }}">Planes</a></li>
          <li class="breadcrumb-item active">Nuevo</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

@if($errors->any())
  <div class="alert alert-danger mb-3">
    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<form method="POST" action="{{ route('CLI.Planes.store') }}">
@csrf

<div class="content-card mb-4">
  <div class="card-body p-4">

    {{-- Paciente + Fecha + Estancia --}}
    <div class="row g-3 mb-4 pb-4" style="border-bottom:1px solid #F0F0F0;">
      <div class="col-md-6">
        <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Paciente</label>
        <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
          <option value="">— Seleccionar paciente —</option>
          @foreach($patients as $p)
            <option value="{{ $p->id }}" {{ old('patient_id', $selectedPatientId) == $p->id ? 'selected' : '' }}>
              {{ $p->full_name }}
            </option>
          @endforeach
        </select>
        @error('patient_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Fecha del Plan</label>
        <input type="date" name="plan_date" class="form-control @error('plan_date') is-invalid @enderror"
               value="{{ old('plan_date', now()->format('Y-m-d')) }}"
               min="{{ now()->format('Y-m-d') }}" required>
        @error('plan_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Estancia Est. (días)</label>
        <input type="number" name="estimated_stay_days" class="form-control @error('estimated_stay_days') is-invalid @enderror"
               value="{{ old('estimated_stay_days') }}" min="1" placeholder="—">
        @error('estimated_stay_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Diagnóstico --}}
    <div class="mb-4">
      <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Resumen Diagnóstico</label>
      <textarea name="diagnosis_summary" rows="4"
                class="form-control @error('diagnosis_summary') is-invalid @enderror"
                placeholder="Descripción del diagnóstico principal y comorbilidades..."
                required>{{ old('diagnosis_summary') }}</textarea>
      @error('diagnosis_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Objetivos --}}
    <div class="mb-0">
      <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Objetivos del Tratamiento</label>
      <textarea name="treatment_objectives" rows="4"
                class="form-control @error('treatment_objectives') is-invalid @enderror"
                placeholder="Metas terapéuticas y criterios de egreso..."
                required>{{ old('treatment_objectives') }}</textarea>
      @error('treatment_objectives')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

  </div>
</div>

{{-- ── Planes por área ── --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Planes por Área</h6>

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small">Plan Farmacológico</label>
        <textarea name="pharmacological_plan" rows="3"
                  class="form-control @error('pharmacological_plan') is-invalid @enderror"
                  placeholder="Medicamentos, dosis y seguimiento médico...">{{ old('pharmacological_plan') }}</textarea>
        @error('pharmacological_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label small">Plan Psicológico</label>
        <textarea name="psychological_plan" rows="3"
                  class="form-control @error('psychological_plan') is-invalid @enderror"
                  placeholder="Intervenciones psicoterapéuticas planificadas...">{{ old('psychological_plan') }}</textarea>
        @error('psychological_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label small">Plan de Enfermería</label>
        <textarea name="nursing_plan" rows="3"
                  class="form-control @error('nursing_plan') is-invalid @enderror"
                  placeholder="Cuidados de enfermería y monitoreo...">{{ old('nursing_plan') }}</textarea>
        @error('nursing_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label small">Plan Nutricional</label>
        <textarea name="nutritional_plan" rows="3"
                  class="form-control @error('nutritional_plan') is-invalid @enderror"
                  placeholder="Dieta y objetivos nutricionales...">{{ old('nutritional_plan') }}</textarea>
        @error('nutritional_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label small">Plan de Trabajo Social</label>
        <textarea name="social_work_plan" rows="3"
                  class="form-control @error('social_work_plan') is-invalid @enderror"
                  placeholder="Intervención familiar y reintegración social...">{{ old('social_work_plan') }}</textarea>
        @error('social_work_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>
</div>

{{-- ── Revisión Programada ── --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Revisión Programada</h6>
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label small">Fecha de Próxima Revisión</label>
        <input type="date" name="next_review_date" class="form-control @error('next_review_date') is-invalid @enderror"
               value="{{ old('next_review_date') }}"
               min="{{ now()->format('Y-m-d') }}">
        @error('next_review_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-8">
        <p class="text-muted mb-0" style="font-size:12px;">El plan se guardará como <strong>Borrador</strong> hasta que sea aprobado por el médico responsable.</p>
      </div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-3">
  <a href="{{ route('CLI.Planes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar como Borrador
  </button>
</div>

</form>
@endsection
