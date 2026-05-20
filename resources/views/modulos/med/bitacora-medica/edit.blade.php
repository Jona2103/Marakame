@extends('layouts.clinical')
@section('title', 'Editar Nota de Bitácora')
@section('page-title', 'Bitácora Médica')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Editar Nota #{{ $bitacoraMedica->id }}</h1>
    </div>
    <a href="{{ route('MED.BitacoraMedica.show', $bitacoraMedica->id) }}" class="btn btn-outline-mk">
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

<form action="{{ route('MED.BitacoraMedica.update', $bitacoraMedica->id) }}" method="POST">
@csrf
@method('PUT')

<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-pen me-2" style="color:var(--mk-primary);"></i>Datos del registro</h5>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-5">
        <label class="form-label fw-semibold" style="font-size:13px;">Paciente</label>
        <input type="text" class="form-control" readonly
               value="{{ $bitacoraMedica->patient?->full_name ?? '—' }}"
               style="font-size:13px; background:#F8F8F8; color:var(--mk-text-secondary);">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Tipo <span class="text-danger">*</span></label>
        <select name="tipo" class="form-select" required style="font-size:13px;">
          @foreach(\App\Models\BitacoraMedica::$tipos as $key => $label)
            <option value="{{ $key }}" {{ old('tipo', $bitacoraMedica->tipo) === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:13px;">Fecha <span class="text-danger">*</span></label>
        <input type="date" name="fecha" class="form-control" required
               value="{{ old('fecha', $bitacoraMedica->fecha?->format('Y-m-d')) }}"
               max="{{ date('Y-m-d') }}" style="font-size:13px;">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:13px;">Hora <span class="text-danger">*</span></label>
        <input type="time" name="hora" class="form-control" required
               value="{{ old('hora', substr($bitacoraMedica->hora, 0, 5)) }}" style="font-size:13px;">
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
              style="font-size:13px;">{{ old('descripcion', $bitacoraMedica->descripcion) }}</textarea>
  </div>
</div>

<div class="d-flex gap-3 justify-content-end mb-5">
  <a href="{{ route('MED.BitacoraMedica.show', $bitacoraMedica->id) }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar cambios
  </button>
</div>

</form>
@endsection
