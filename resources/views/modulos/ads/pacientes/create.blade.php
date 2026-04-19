@extends('layouts.clinical')

@section('title', isset($patient) ? 'Editar Paciente' : 'Nuevo Paciente')
@section('page-title', isset($patient) ? 'Editar Paciente' : 'Registro de Paciente')

@section('content')
<div class="page-header">
  <h1>{{ isset($patient) ? 'Editar Paciente' : 'Registro de Nuevo Paciente' }}</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADS.Pacientes.index') }}">Pacientes</a></li>
      <li class="breadcrumb-item active">{{ isset($patient) ? 'Editar' : 'Nuevo' }}</li>
    </ol>
  </nav>
</div>

<form method="POST" action="{{ isset($patient) ? route('ADS.Pacientes.update', $patient) : route('ADS.Pacientes.store') }}" class="mk-form">
  @csrf
  @if(isset($patient)) @method('PUT') @endif

  <div class="row g-3">
    <!-- Datos Personales -->
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user me-2 text-muted"></i>Datos Personales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Nombre(s) *</label>
              <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $patient->first_name ?? '') }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Apellido Paterno *</label>
              <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $patient->last_name ?? '') }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Apellido Materno</label>
              <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $patient->middle_name ?? '') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha Nacimiento *</label>
              <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date', isset($patient) ? $patient->birth_date->format('Y-m-d') : '') }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Género *</label>
              <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                <option value="">Seleccionar...</option>
                <option value="M" {{ old('gender', $patient->gender ?? '') === 'M' ? 'selected' : '' }}>Masculino</option>
                <option value="F" {{ old('gender', $patient->gender ?? '') === 'F' ? 'selected' : '' }}>Femenino</option>
                <option value="NB" {{ old('gender', $patient->gender ?? '') === 'NB' ? 'selected' : '' }}>No binario</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">CURP</label>
              <input type="text" name="curp" class="form-control @error('curp') is-invalid @enderror" value="{{ old('curp', $patient->curp ?? '') }}" maxlength="18" style="text-transform:uppercase;">
            </div>
            <div class="col-md-3">
              <label class="form-label">Tipo Sangre</label>
              <select name="blood_type" class="form-select">
                <option value="">—</option>
                @foreach(['O+','O-','A+','A-','B+','B-','AB+','AB-'] as $bt)
                  <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type ?? '') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="phone" class="form-control" value="{{ old('phone', $patient->phone ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Alergias</label>
              <input type="text" name="allergies" class="form-control" value="{{ old('allergies', $patient->allergies ?? '') }}" placeholder="Ej: Penicilina, Sulfas...">
            </div>
          </div>
        </div>
      </div>

      <!-- Dirección -->
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-map-marker-alt me-2 text-muted"></i>Dirección</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Dirección</label>
              <input type="text" name="address" class="form-control" value="{{ old('address', $patient->address ?? '') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Ciudad</label>
              <input type="text" name="city" class="form-control" value="{{ old('city', $patient->city ?? 'Guadalajara') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <input type="text" name="state" class="form-control" value="{{ old('state', $patient->state ?? 'Jalisco') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">C.P.</label>
              <input type="text" name="zip" class="form-control" value="{{ old('zip', $patient->zip ?? '') }}" maxlength="10">
            </div>
          </div>
        </div>
      </div>

      <!-- Diagnóstico -->
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-stethoscope me-2 text-muted"></i>Diagnóstico</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Diagnóstico Primario (CIE-10)</label>
              <input type="text" name="primary_diagnosis_cie10" class="form-control" value="{{ old('primary_diagnosis_cie10', $patient->primary_diagnosis_cie10 ?? '') }}" placeholder="Ej: F10.2">
            </div>
            <div class="col-md-6">
              <label class="form-label">Diagnóstico Secundario (CIE-10)</label>
              <input type="text" name="secondary_diagnosis_cie10" class="form-control" value="{{ old('secondary_diagnosis_cie10', $patient->secondary_diagnosis_cie10 ?? '') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Notas Pre-diagnóstico</label>
              <textarea name="pre_diagnosis_notes" class="form-control" rows="4">{{ old('pre_diagnosis_notes', $patient->pre_diagnosis_notes ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar: Emergency Contact + Status -->
    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-phone-alt me-2 text-muted"></i>Contacto Emergencia</h5></div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $patient->emergency_contact_name ?? '') }}">
          </div>
          <div class="mb-3">
            <label class="form-label">Parentesco</label>
            <input type="text" name="emergency_contact_relationship" class="form-control" value="{{ old('emergency_contact_relationship', $patient->emergency_contact_relationship ?? '') }}">
          </div>
          <div>
            <label class="form-label">Teléfono</label>
            <input type="tel" name="emergency_phone" class="form-control" value="{{ old('emergency_phone', $patient->emergency_phone ?? '') }}">
          </div>
        </div>
      </div>

      @if(isset($patient))
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-info-circle me-2 text-muted"></i>Estatus</h5></div>
        <div class="card-body">
          <select name="status" class="form-select" required>
            @foreach(['lead' => 'Prospecto', 'scheduled' => 'Programado', 'active' => 'Activo', 'discharged' => 'Alta', 'follow_up' => 'Seguimiento'] as $val => $lbl)
              <option value="{{ $val }}" {{ old('status', $patient->status) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
      </div>
      @endif

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg">
          <i class="fas fa-save me-2"></i>{{ isset($patient) ? 'Actualizar Paciente' : 'Registrar Paciente' }}
        </button>
        <a href="{{ route('ADS.Pacientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
