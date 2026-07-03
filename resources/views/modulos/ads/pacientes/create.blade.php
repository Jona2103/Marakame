@extends('layouts.clinical')
@section('title', isset($patient) ? 'Editar Paciente' : 'Nuevo Paciente')
@section('page-title', isset($patient) ? 'Editar Paciente' : 'Registro de Paciente')

@push('styles')
<style>
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px);
  margin: 0 -24px 20px;
}
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div class="wx-stripe"></div>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Pacientes.index') }}">Pacientes</a></li>
          <li class="breadcrumb-item active">{{ isset($patient) ? 'Editar' : 'Nuevo' }}</li>
        </ol>
      </nav>
      <h1>
        {{ isset($patient) ? 'Editar Paciente' : 'Registro de Nuevo Paciente' }}
        <span class="wx-diamond" aria-hidden="true"></span>
      </h1>
    </div>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
  <i class="fas fa-exclamation-triangle me-2"></i><strong>Errores de validacion:</strong>
  <ul class="mb-0 mt-1">
    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
  </ul>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@isset($prefill)
<div class="alert mb-3" style="background:rgba(13,110,253,.07);border:1px solid rgba(13,110,253,.2);border-radius:10px;">
  <div class="d-flex align-items-center gap-2">
    <i class="fas fa-link" style="color:#0d6efd;font-size:16px;"></i>
    <div>
      <strong style="color:#0d6efd;">Pre-cargado del expediente de admisiones</strong><br>
      <span style="font-size:13px;color:#555;">
        Datos del aspirante <strong>{{ $prefill['nombre_original'] }}</strong>.
        Revisa y completa los campos antes de guardar — especialmente nombre y apellidos.
      </span>
    </div>
  </div>
</div>
@endisset

<form method="POST"
      action="{{ isset($patient) ? route('ADS.Pacientes.update', $patient) : route('ADS.Pacientes.store') }}"
      class="mk-form">
  @csrf
  @if(isset($patient)) @method('PUT') @endif
  @isset($prefill)
    <input type="hidden" name="id_aspirante" value="{{ $prefill['id_aspirante'] }}">
  @endisset

  <div class="row g-3">

    {{-- Main column --}}
    <div class="col-lg-8">

      {{-- Datos personales --}}
      <div class="content-card mb-3 animate-in">
        <div class="card-header-custom">
          <h5><i class="fas fa-user me-2 text-muted"></i>Datos Personales</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Nombre(s) <span class="text-danger">*</span></label>
              <input type="text" name="first_name"
                     class="form-control @error('first_name') is-invalid @enderror"
                     value="{{ old('first_name', $patient->first_name ?? ($prefill['first_name'] ?? '')) }}" required>
              @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Apellido Paterno <span class="text-danger">*</span></label>
              <input type="text" name="last_name"
                     class="form-control @error('last_name') is-invalid @enderror"
                     value="{{ old('last_name', $patient->last_name ?? ($prefill['last_name'] ?? '')) }}" required>
              @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Apellido Materno</label>
              <input type="text" name="middle_name" class="form-control"
                     value="{{ old('middle_name', $patient->middle_name ?? ($prefill['middle_name'] ?? '')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
              <input type="date" name="birth_date"
                     class="form-control @error('birth_date') is-invalid @enderror"
                     value="{{ old('birth_date', isset($patient) ? ($patient->birth_date?->format('Y-m-d') ?? '') : ($prefill['birth_date'] ?? '')) }}"
                     required>
              @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Género <span class="text-danger">*</span></label>
              @php $genderVal = old('gender', $patient->gender ?? ($prefill['gender'] ?? '')); @endphp
              <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                <option value="">Seleccionar...</option>
                <option value="M"  {{ $genderVal === 'M'  ? 'selected' : '' }}>Masculino</option>
                <option value="F"  {{ $genderVal === 'F'  ? 'selected' : '' }}>Femenino</option>
                <option value="NB" {{ $genderVal === 'NB' ? 'selected' : '' }}>No binario</option>
              </select>
              @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">CURP</label>
              <input type="text" name="curp"
                     class="form-control @error('curp') is-invalid @enderror"
                     value="{{ old('curp', $patient->curp ?? '') }}"
                     maxlength="18" style="text-transform:uppercase;">
              @error('curp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
              <label class="form-label">Tipo de Sangre</label>
              <select name="blood_type" class="form-select">
                <option value="">--</option>
                @foreach(['O+','O-','A+','A-','B+','B-','AB+','AB-'] as $bt)
                  <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type ?? '') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="phone" class="form-control"
                     value="{{ old('phone', $patient->phone ?? ($prefill['phone'] ?? '')) }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Alergias</label>
              <input type="text" name="allergies" class="form-control"
                     value="{{ old('allergies', $patient->allergies ?? '') }}"
                     placeholder="Ej: Penicilina, Sulfas...">
            </div>
          </div>
        </div>
      </div>

      {{-- Dirección --}}
      <div class="content-card mb-3 animate-in animate-delay-1">
        <div class="card-header-custom">
          <h5><i class="fas fa-map-marker-alt me-2 text-muted"></i>Dirección</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Dirección</label>
              <input type="text" name="address" class="form-control"
                     value="{{ old('address', $patient->address ?? ($prefill['address'] ?? '')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Ciudad</label>
              <input type="text" name="city" class="form-control"
                     value="{{ old('city', $patient->city ?? ($prefill['city'] ?? 'Guadalajara')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <input type="text" name="state" class="form-control"
                     value="{{ old('state', $patient->state ?? ($prefill['state'] ?? 'Jalisco')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">C.P.</label>
              <input type="text" name="zip" class="form-control"
                     value="{{ old('zip', $patient->zip ?? ($prefill['zip'] ?? '')) }}" maxlength="10">
            </div>
          </div>
        </div>
      </div>

      {{-- Diagnóstico --}}
      <div class="content-card mb-3 animate-in animate-delay-1">
        <div class="card-header-custom">
          <h5><i class="fas fa-stethoscope me-2 text-muted"></i>Diagnóstico</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Diagnóstico Primario (CIE-10)</label>
              <input type="text" name="primary_diagnosis_cie10" class="form-control"
                     value="{{ old('primary_diagnosis_cie10', $patient->primary_diagnosis_cie10 ?? '') }}"
                     placeholder="Ej: F10.2">
            </div>
            <div class="col-md-6">
              <label class="form-label">Diagnóstico Secundario (CIE-10)</label>
              <input type="text" name="secondary_diagnosis_cie10" class="form-control"
                     value="{{ old('secondary_diagnosis_cie10', $patient->secondary_diagnosis_cie10 ?? '') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Notas Pre-diagnostico</label>
              <textarea name="pre_diagnosis_notes" class="form-control" rows="4"
                >{{ old('pre_diagnosis_notes', $patient->pre_diagnosis_notes ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">

      {{-- Contacto de emergencia --}}
      <div class="content-card mb-3 animate-in">
        <div class="card-header-custom">
          <h5><i class="fas fa-phone-alt me-2 text-muted"></i>Contacto de Emergencia</h5>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="emergency_contact_name" class="form-control"
                   value="{{ old('emergency_contact_name', $patient->emergency_contact_name ?? '') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Parentesco</label>
            <input type="text" name="emergency_contact_relationship" class="form-control"
                   value="{{ old('emergency_contact_relationship', $patient->emergency_contact_relationship ?? '') }}">
          </div>
          <div>
            <label class="form-label">Teléfono</label>
            <input type="tel" name="emergency_phone" class="form-control"
                   value="{{ old('emergency_phone', $patient->emergency_phone ?? '') }}">
          </div>
        </div>
      </div>

      @if(isset($patient))
      {{-- Estatus --}}
      <div class="content-card mb-3 animate-in animate-delay-1">
        <div class="card-header-custom">
          <h5><i class="fas fa-info-circle me-2 text-muted"></i>Estatus</h5>
        </div>
        <div class="card-body">
          <select name="status" class="form-select" required>
            @foreach(['lead' => 'Prospecto', 'scheduled' => 'Programado', 'active' => 'Activo', 'discharged' => 'Alta', 'follow_up' => 'Seguimiento'] as $val => $lbl)
              <option value="{{ $val }}" {{ old('status', $patient->status) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
      </div>
      @endif

      {{-- Acciones --}}
      <div class="d-grid gap-2 animate-in animate-delay-2">
        <button type="submit" class="btn btn-primary-mk btn-lg">
          <i class="fas fa-save me-2"></i>{{ isset($patient) ? 'Actualizar Paciente' : 'Registrar Paciente' }}
        </button>
        <a href="{{ route('ADS.Pacientes.index') }}" class="btn btn-outline-secondary">
          <i class="fas fa-times me-1"></i>Cancelar
        </a>
      </div>

    </div>
  </div>
</form>

@endsection
