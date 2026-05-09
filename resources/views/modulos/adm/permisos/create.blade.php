@extends('layouts.clinical')
@section('title', 'Nuevo Permiso')
@section('page-title', 'Recursos Humanos — Nuevo Permiso')

@section('content')

<div class="page-header">
  <div>
    <h1>Solicitar Permiso</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Permisos.index') }}">Permisos</a></li>
      <li class="breadcrumb-item active">Nuevo</li>
    </ol></nav>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('ADM.Permisos.store') }}" class="mk-form">
      @csrf

      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-calendar-check me-2 text-muted"></i>Datos del Permiso</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">

            <div class="col-12">
              <label class="form-label">Empleado *</label>
              <select name="personal_id" class="form-select @error('personal_id') is-invalid @enderror" required>
                <option value="">Seleccionar empleado...</option>
                @foreach($empleados as $emp)
                  <option value="{{ $emp->id }}" {{ old('personal_id') == $emp->id ? 'selected' : '' }}>
                    {{ $emp->apellido }}, {{ $emp->nombre }}
                  </option>
                @endforeach
              </select>
              @error('personal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
              <label class="form-label">Tipo de Permiso *</label>
              <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                <option value="">Seleccionar tipo...</option>
                @foreach($tipos as $key => $label)
                  <option value="{{ $key }}" {{ old('tipo') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Fecha de Inicio *</label>
              <input type="date" name="fecha_inicio" id="fecha_inicio"
                     class="form-control @error('fecha_inicio') is-invalid @enderror"
                     value="{{ old('fecha_inicio') }}" required>
              @error('fecha_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Fecha de Fin *</label>
              <input type="date" name="fecha_fin" id="fecha_fin"
                     class="form-control @error('fecha_fin') is-invalid @enderror"
                     value="{{ old('fecha_fin') }}" required>
              @error('fecha_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Días Solicitados</label>
              <input type="text" id="dias_display" class="form-control" readonly
                     value="{{ old('fecha_inicio') && old('fecha_fin') ? '' : '—' }}"
                     style="background:var(--mk-bg);font-weight:700;color:var(--mk-primary);">
            </div>

            <div class="col-12">
              <label class="form-label">Motivo *</label>
              <textarea name="motivo" class="form-control @error('motivo') is-invalid @enderror"
                        rows="3" maxlength="500" required
                        placeholder="Describa el motivo del permiso...">{{ old('motivo') }}</textarea>
              @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

          </div>
        </div>
      </div>

      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('ADM.Permisos.index') }}" class="btn btn-outline-mk">Cancelar</a>
        <button type="submit" class="btn btn-primary-mk">
          <i class="fas fa-save me-2"></i>Guardar Solicitud
        </button>
      </div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-header-custom">
        <h6><i class="fas fa-info-circle me-2 text-muted"></i>Tipos de Permiso</h6>
      </div>
      <div class="card-body">
        <ul class="list-unstyled mb-0" style="font-size:13px;">
          <li class="mb-2"><strong>Permiso Económico</strong> — Asunto personal urgente.</li>
          <li class="mb-2"><strong>Permiso Médico</strong> — Cita o incapacidad médica.</li>
          <li class="mb-2"><strong>Vacaciones</strong> — Período vacacional ordinario.</li>
          <li class="mb-2"><strong>Licencia sin Goce de Sueldo</strong> — Ausencia prolongada sin percepción.</li>
          <li><strong>Otro</strong> — Cualquier otro tipo de permiso.</li>
        </ul>
        <hr>
        <p class="text-muted small mb-0">
          <i class="fas fa-info-circle me-1"></i>
          La solicitud quedará en estatus <strong>Pendiente</strong> hasta que sea revisada por RH o Administración.
        </p>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function calcDias() {
  const inicio = document.getElementById('fecha_inicio').value;
  const fin    = document.getElementById('fecha_fin').value;
  const display = document.getElementById('dias_display');

  if (inicio && fin) {
    const d1 = new Date(inicio);
    const d2 = new Date(fin);
    if (d2 >= d1) {
      const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
      display.value = diff + (diff === 1 ? ' día' : ' días');
    } else {
      display.value = 'Rango inválido';
    }
  } else {
    display.value = '—';
  }
}

document.getElementById('fecha_inicio').addEventListener('change', calcDias);
document.getElementById('fecha_fin').addEventListener('change', calcDias);

// Inicializar si hay valores old
document.addEventListener('DOMContentLoaded', calcDias);
</script>
@endpush
