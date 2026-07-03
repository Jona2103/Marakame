@extends('layouts.clinical')
@section('title', 'Registrar Incidencia')
@section('page-title', $tituloArea . ' — Nueva Incidencia')

@section('content')

<div class="page-header">
  <div>
    <h1>Registrar Incidencia</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.index') }}">Incidencias</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>


<div class="row g-3">
  <div class="col-lg-7">
    <form method="POST" action="{{ route($routePrefix . '.store') }}" class="mk-form">
      @csrf

      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-user-times me-2 text-muted"></i>Datos de la Incidencia</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">

            <div class="col-12">
              <label class="form-label">Empleado de mi área *</label>
              <select name="personal_id" class="form-select @error('personal_id') is-invalid @enderror" required>
                <option value="">Seleccionar empleado...</option>
                @foreach($empleados as $emp)
                  @php
                    $puestoLabel = config('roles.labels')[$emp->rol_clave] ?? config('roles.labels')[$emp->puesto] ?? $emp->puesto;
                  @endphp
                  <option value="{{ $emp->id }}" {{ old('personal_id') == $emp->id ? 'selected' : '' }}>
                    {{ $emp->apellido }}, {{ $emp->nombre }}
                    @if($puestoLabel) — {{ $puestoLabel }} @endif
                    @if(! $emp->activo) (inactivo) @endif
                  </option>
                @endforeach
              </select>
              @error('personal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              @if($empleados->isEmpty())
                <small class="text-danger">No hay personal registrado para tu área.</small>
              @endif
            </div>

            <div class="col-md-6">
              <label class="form-label">Tipo de Incidencia *</label>
              <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                <option value="">Seleccionar tipo...</option>
                <option value="retardo" {{ old('tipo') === 'retardo' ? 'selected' : '' }}>Retardo</option>
                <option value="falta_justificada" {{ old('tipo') === 'falta_justificada' ? 'selected' : '' }}>Falta Justificada</option>
                <option value="falta_injustificada" {{ old('tipo') === 'falta_injustificada' ? 'selected' : '' }}>Falta Injustificada</option>
                <option value="ausencia_temporal" {{ old('tipo') === 'ausencia_temporal' ? 'selected' : '' }}>Ausencia Temporal</option>
              </select>
              @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Fecha *</label>
              <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror"
                     value="{{ old('fecha', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
              @error('fecha')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
              <label class="form-label">Descripción / Justificación <span class="text-muted">(opcional, máx. 500 caracteres)</span></label>
              <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                        rows="3" maxlength="500" placeholder="Detalle de la incidencia o justificación presentada...">{{ old('descripcion') }}</textarea>
              @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
              <div class="form-check form-switch" style="padding-left:3em;">
                <input class="form-check-input" type="checkbox" role="switch"
                       id="justificadaSwitch" name="justificada" value="1"
                       {{ old('justificada') ? 'checked' : '' }}
                       style="width:3em;height:1.6em;cursor:pointer;">
                <label class="form-check-label ms-2" for="justificadaSwitch" style="cursor:pointer;">
                  <strong style="color:#16A34A;">
                    <i class="fas fa-check-circle me-1"></i>Marcar como JUSTIFICADO
                  </strong>
                  <br>
                  <small class="text-muted">
                    Activa esta opción si apruebas la justificación de esta incidencia.
                  </small>
                </label>
              </div>
              <div id="justificadaSelfWarning" class="alert alert-warning mt-2 mb-0" style="display:none;font-size:12px;padding:8px 12px;">
                <i class="fas fa-exclamation-triangle me-1"></i>
                No puedes justificar tu propia incidencia. Otro responsable debe hacerlo.
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route($routePrefix . '.index') }}" class="btn btn-outline-mk">Cancelar</a>
        <button type="submit" class="btn btn-primary-mk">
          <i class="fas fa-save me-2"></i>Guardar Incidencia
        </button>
      </div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-header-custom">
        <h6><i class="fas fa-info-circle me-2 text-muted"></i>Tipos de Incidencia</h6>
      </div>
      <div class="card-body">
        <ul class="list-unstyled mb-0" style="font-size:13px;">
          <li class="mb-3">
            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#D97706;margin-right:8px;"></span>
            <strong>Retardo</strong><br>
            <span class="text-muted ms-4">Llegada tarde al turno establecido.</span>
          </li>
          <li class="mb-3">
            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#2563EB;margin-right:8px;"></span>
            <strong>Falta Justificada</strong><br>
            <span class="text-muted ms-4">Ausencia con justificante válido (médico, etc.).</span>
          </li>
          <li class="mb-3">
            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#DC2626;margin-right:8px;"></span>
            <strong>Falta Injustificada</strong><br>
            <span class="text-muted ms-4">Ausencia sin justificante ni aviso previo.</span>
          </li>
          <li>
            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#EA580C;margin-right:8px;"></span>
            <strong>Ausencia Temporal</strong><br>
            <span class="text-muted ms-4">Salida anticipada o ausencia parcial del turno.</span>
          </li>
        </ul>
        <hr>
        <p class="mb-0 text-muted" style="font-size:12px;">
          <i class="fas fa-shield-alt me-1"></i>
          Solo puedes registrar incidencias del personal activo de tu área.
          La encargada de Recursos Humanos verá estos registros para el cálculo de nómina.
        </p>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
(function() {
  const MI_PERSONAL_ID = @json(auth()->user()->personal?->id);
  if (!MI_PERSONAL_ID) return;

  const selEmpleado = document.querySelector('select[name="personal_id"]');
  const sw          = document.getElementById('justificadaSwitch');
  const warn        = document.getElementById('justificadaSelfWarning');
  if (!selEmpleado || !sw || !warn) return;

  function sync() {
    const esYo = String(selEmpleado.value) === String(MI_PERSONAL_ID);
    if (esYo) {
      sw.checked  = false;
      sw.disabled = true;
      warn.style.display = 'block';
    } else {
      sw.disabled = false;
      warn.style.display = 'none';
    }
  }

  selEmpleado.addEventListener('change', sync);
  sync();
})();
</script>
@endpush

@endsection
