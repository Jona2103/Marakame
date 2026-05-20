@extends('layouts.clinical')
@section('title', 'Nueva Nota de Bitácora')
@section('page-title', 'Bitácora Médica')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Nueva Nota de Bitácora</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Nota médica separada de evolución clínica (NOM-004-SSA3 §8.2)
      </p>
    </div>
    <a href="{{ route('MED.BitacoraMedica.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-arrow-left me-2"></i>Regresar
    </a>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
  <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('MED.BitacoraMedica.store') }}" method="POST">
@csrf

<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-user me-2" style="color:var(--mk-primary);"></i>Datos del Registro</h5>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-5">
        <label class="form-label fw-semibold" style="font-size:13px;">Paciente <span class="text-danger">*</span></label>
        <select name="patient_id" class="form-select" required style="font-size:13px;">
          <option value="">— Seleccionar paciente —</option>
          @foreach($pacientes as $p)
            <option value="{{ $p->id }}"
              {{ old('patient_id', $patient?->id) == $p->id ? 'selected' : '' }}>
              {{ $p->full_name }} ({{ $p->folio }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Tipo <span class="text-danger">*</span></label>
        <select name="tipo" class="form-select" required style="font-size:13px;">
          @foreach(\App\Models\BitacoraMedica::$tipos as $key => $label)
            <option value="{{ $key }}" {{ old('tipo') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:13px;">Fecha <span class="text-danger">*</span></label>
        <input type="date" name="fecha" class="form-control" required
               value="{{ old('fecha', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" style="font-size:13px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:13px;">Hora <span class="text-danger">*</span></label>
        <input type="time" name="hora" class="form-control" required
               value="{{ old('hora', date('H:i')) }}" style="font-size:13px;">
      </div>
    </div>
  </div>
</div>

<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-pen me-2" style="color:var(--mk-primary);"></i>Nota</h5>
  </div>
  <div class="card-body">
    <textarea name="descripcion" class="form-control" rows="8" required maxlength="5000"
              placeholder="Describa la observación, incidencia o nota médica..."
              style="font-size:13px;">{{ old('descripcion') }}</textarea>
    <div class="text-end mt-1" style="font-size:11px; color:var(--mk-text-secondary);">Máx. 5,000 caracteres</div>
  </div>
</div>

<div class="d-flex gap-3 justify-content-end mb-5">
  <a href="{{ route('MED.BitacoraMedica.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar Nota
  </button>
</div>

</form>
@endsection
