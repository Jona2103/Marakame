@extends('layouts.clinical')
@section('title', 'Editar Personal')
@section('page-title', 'Editar Registro de Personal')

@section('content')
<div class="page-header">
  <div>
    <h1>Editar: {{ $personal->nombre }} {{ $personal->apellido }}</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Personal.index') }}">Personal</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Personal.show', $personal->id) }}">{{ $personal->nombre }}</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<div class="row g-3">
  <div class="col-12">
    <form method="POST" action="{{ route('ADM.Personal.update', $personal->id) }}" class="mk-form" id="update-form">
      @csrf @method('PUT')
<div class="content-card mb-3">
    <div class="card-header-custom">
        <h5><i class="fas fa-user-circle me-2 text-muted"></i>Usuario Vinculado</h5>
    </div>
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <p class="mb-0"><strong>{{ $personal->usuario?->correo ?? 'Sin vincular' }}</strong></p>
                <small class="text-muted">El usuario del sistema no se puede cambiar una vez creado el registro.</small>
            </div>

            <div class="col-md-4 border-start-md ps-md-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1" {{ old('activo', $personal->activo) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold" for="activo">Personal Activo</label>
                </div>
                <div class="form-text">Desactive esto si el empleado ya no labora en la institución.</div>
            </div>
        </div>
    </div>
</div>


      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre(s) *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $personal->nombre) }}" required>
              @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellido(s) *</label>
              <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido', $personal->apellido) }}" required>
              @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">RFC *</label>
              <input type="text" name="rfc" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc', $personal->rfc) }}" maxlength="13" minlength="13" style="text-transform:uppercase;" required>
              @error('rfc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" value="{{ old('telefono', $personal->telefono) }}" maxlength="10" minlength="10" pattern="\d{10}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Registro Patronal IMSS</label>
              <input type="text" name="reg_pat_imss" class="form-control" value="{{ old('reg_pat_imss', $personal->reg_pat_imss) }}" maxlength="11" minlength="11" pattern="\d{11}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha de Ingreso *</label>
              <input type="date" name="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso', $personal->fecha_ingreso?->format('Y-m-d')) }}" required>
              @error('fecha_ingreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Laborales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Área *</label>
              <select name="id_area" id="id_area" class="form-select @error('id_area') is-invalid @enderror" required onchange="filterPuestos()">
                @foreach($areas as $a)
                  <option value="{{ $a->id }}" data-nombre="{{ strtolower($a->nombre) }}" {{ old('id_area', $personal->id_area) == $a->id ? 'selected' : '' }}>{{ $a->nombre }}</option>
                @endforeach
              </select>
              @error('id_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Puesto *</label>
              <select name="puesto" id="puesto" class="form-select @error('puesto') is-invalid @enderror" required>
                @foreach($puestos as $key => $label)
                  <option value="{{ $key }}" data-key="{{ $key }}" {{ old('puesto', $personal->puesto) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              @error('puesto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Sueldo Mensual *</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="sueldo" class="form-control @error('sueldo') is-invalid @enderror" value="{{ old('sueldo', $personal->sueldo) }}" step="0.01" min="0" required>
              </div>
              @error('sueldo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

      </form>
  </div>
</div>

<div class="content-card mb-3 bg-light border-0 mt-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-center justify-content-between">
      <div>
        <p class="text-muted small mb-0"><i class="fas fa-info-circle me-1"></i> El registro de personal almacena datos de nómina y RRHH vinculados al usuario del sistema.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('ADM.Personal.show', $personal->id) }}" class="btn btn-outline-secondary px-4">Cancelar</a>
        <button type="submit" form="update-form" class="btn btn-primary-mk px-4"><i class="fas fa-save me-2"></i>Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
  function filterPuestos() {
    const areaSelect = document.getElementById('id_area');
    const puestoSelect = document.getElementById('puesto');
    const selectedOption = areaSelect.options[areaSelect.selectedIndex];
    
    if (!selectedOption || selectedOption.value === "") {
      Array.from(puestoSelect.options).forEach(opt => opt.style.display = '');
      return;
    }
    
    const areaName = selectedOption.getAttribute('data-nombre');
    
    Array.from(puestoSelect.options).forEach(opt => {
      if (opt.value === "") return;
      
      const key = opt.getAttribute('data-key');
      let show = false;
      
      if (areaName.includes('médica') || areaName.includes('medica') || areaName.includes('clinica') || areaName.includes('clínica')) {
        if (['doctor', 'nurse', 'nutritionist', 'psychologist', 'social_worker'].includes(key)) show = true;
      } else if (areaName.includes('admin') || areaName.includes('direc')) {
        if (['director', 'admin', 'finance', 'legal', 'receptionist'].includes(key)) show = true;
      } else if (areaName.includes('finan')) {
        if (['finance', 'admin'].includes(key)) show = true;
      } else {
        show = true;
      }
      
      opt.style.display = show ? '' : 'none';
    });
    
    if (puestoSelect.selectedIndex > 0) {
      if (puestoSelect.options[puestoSelect.selectedIndex].style.display === 'none') {
        puestoSelect.value = '';
      }
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    filterPuestos();
  });
</script>
@endsection
