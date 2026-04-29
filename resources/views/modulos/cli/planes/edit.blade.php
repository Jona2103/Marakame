@extends('layouts.clinical')
@section('title', 'Editar Plan de Tratamiento')
@section('page-title', 'Plan de Tratamiento')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Editar Plan de Tratamiento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('CLI.Planes.index') }}">Planes</a></li>
          <li class="breadcrumb-item"><a href="{{ route('CLI.Planes.show', ['plane' => $plan->id]) }}">{{ $plan->patient->full_name ?? 'Plan' }}</a></li>
          <li class="breadcrumb-item active">Editar</li>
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

<form method="POST" action="{{ route('CLI.Planes.update', ['plane' => $plan->id]) }}">
@csrf @method('PUT')

<div class="row g-4 align-items-start">

  {{-- ── Formulario principal ── --}}
  <div class="col-lg-8">
    <div class="content-card mb-4">
      <div class="card-body p-4">

        {{-- Paciente (solo lectura) + Fecha + Estancia --}}
        <div class="row g-3 mb-4 pb-4" style="border-bottom:1px solid #F0F0F0;">
          <div class="col-md-6">
            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Paciente</label>
            <input type="text" class="form-control" value="{{ $plan->patient->full_name ?? '—' }}" disabled>
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Fecha del Plan</label>
            <input type="text" class="form-control" value="{{ $plan->plan_date->format('d/m/Y') }}" disabled>
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Estancia Est. (días)</label>
            <input type="number" name="estimated_stay_days" class="form-control @error('estimated_stay_days') is-invalid @enderror"
                   value="{{ old('estimated_stay_days', $plan->estimated_stay_days) }}" min="1" placeholder="—">
            @error('estimated_stay_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        {{-- Diagnóstico --}}
        <div class="mb-4">
          <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Resumen Diagnóstico</label>
          <textarea name="diagnosis_summary" rows="4"
                    class="form-control @error('diagnosis_summary') is-invalid @enderror"
                    required>{{ old('diagnosis_summary', $plan->diagnosis_summary) }}</textarea>
          @error('diagnosis_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Objetivos --}}
        <div class="mb-4">
          <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:.7px;font-size:10px;color:var(--mk-text-secondary);">Objetivos del Tratamiento</label>
          <textarea name="treatment_objectives" rows="4"
                    class="form-control @error('treatment_objectives') is-invalid @enderror"
                    required>{{ old('treatment_objectives', $plan->treatment_objectives) }}</textarea>
          @error('treatment_objectives')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>
    </div>

    {{-- ── Planes por área ── --}}
    <div class="content-card mb-4">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Planes por Área</h6>

        <div class="mb-3">
          <label class="form-label small">Plan Farmacológico</label>
          <textarea name="pharmacological_plan" rows="3"
                    class="form-control @error('pharmacological_plan') is-invalid @enderror">{{ old('pharmacological_plan', $plan->pharmacological_plan) }}</textarea>
          @error('pharmacological_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label small">Plan Psicológico</label>
          <textarea name="psychological_plan" rows="3"
                    class="form-control @error('psychological_plan') is-invalid @enderror">{{ old('psychological_plan', $plan->psychological_plan) }}</textarea>
          @error('psychological_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label small">Plan de Enfermería</label>
          <textarea name="nursing_plan" rows="3"
                    class="form-control @error('nursing_plan') is-invalid @enderror">{{ old('nursing_plan', $plan->nursing_plan) }}</textarea>
          @error('nursing_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label small">Plan Nutricional</label>
          <textarea name="nutritional_plan" rows="3"
                    class="form-control @error('nutritional_plan') is-invalid @enderror">{{ old('nutritional_plan', $plan->nutritional_plan) }}</textarea>
          @error('nutritional_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-0">
          <label class="form-label small">Plan de Trabajo Social</label>
          <textarea name="social_work_plan" rows="3"
                    class="form-control @error('social_work_plan') is-invalid @enderror">{{ old('social_work_plan', $plan->social_work_plan) }}</textarea>
          @error('social_work_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-3">
      <a href="{{ route('CLI.Planes.show', ['plane' => $plan->id]) }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary-mk">
        <i class="fas fa-save me-2"></i>Guardar Cambios
      </button>
    </div>
  </div>

  {{-- ── Panel lateral ── --}}
  <div class="col-lg-4">
    <div class="content-card" style="position:sticky;top:80px;">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-3" style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:var(--mk-text-secondary);">Estado y Revisión</h6>

        <div class="mb-3">
          <label class="form-label small">Estado</label>
          <select name="status" class="form-select @error('status') is-invalid @enderror">
            @php $currentStatus = old('status', $plan->status) @endphp
            <option value="draft"     {{ $currentStatus === 'draft'     ? 'selected' : '' }}>Borrador</option>
            <option value="active"    {{ $currentStatus === 'active'    ? 'selected' : '' }}>Activo</option>
            <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completado</option>
            <option value="revised"   {{ $currentStatus === 'revised'   ? 'selected' : '' }}>Revisado</option>
          </select>
          @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label small">Próxima Revisión</label>
          <input type="date" name="next_review_date"
                 class="form-control @error('next_review_date') is-invalid @enderror"
                 value="{{ old('next_review_date', $plan->next_review_date?->format('Y-m-d')) }}"
                 min="{{ now()->addDay()->format('Y-m-d') }}">
          @error('next_review_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <hr class="my-3">

        <a href="{{ route('CLI.Planes.show', ['plane' => $plan->id]) }}" class="btn btn-outline-mk btn-sm w-100">
          <i class="fas fa-eye me-1"></i>Ver plan completo
        </a>
      </div>
    </div>
  </div>

</div>
</form>
@endsection
