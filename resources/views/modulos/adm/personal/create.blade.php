@extends('layouts.clinical')
@section('title', 'Nuevo Registro de Personal')
@section('page-title', 'Nuevo Registro de Personal')

@section('content')
<div class="page-header">
  <div>
    <h1>Nuevo Registro de Personal</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Personal.index') }}">Personal</a></li>
      <li class="breadcrumb-item active">Nuevo</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Personal.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-12">

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user-plus me-2 text-muted"></i>Vinculación con Usuario del Sistema</h5></div>
        <div class="card-body">
          <div class="col-12 mb-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" role="switch" id="crear_usuario" name="crear_usuario" value="1" {{ old('crear_usuario') ? 'checked' : '' }} onchange="toggleUserFields()">
              <label class="form-check-label fw-bold" for="crear_usuario">Es usuario de sistema (crear acceso)</label>
            </div>
            <div class="form-text">Active esto si el empleado necesitará iniciar sesión en la plataforma.</div>
          </div>
          
          <div id="user_fields" style="{{ old('crear_usuario') ? '' : 'display: none;' }}">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Correo Electrónico (Usuario) *</label>
                <input type="email" name="correo" id="correo_input" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo') }}" autocomplete="new-email">
                @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6">
                <label class="form-label">Contraseña *</label>
                <div class="input-group">
                  <input type="password" name="password" id="password_input" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_input', this)"><i class="fas fa-eye"></i></button>
                </div>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Mínimo 6 caracteres.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-toggle-on me-2 text-muted"></i>Estatus Operativo</h5></div>
        <div class="card-body">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1" {{ old('activo', '1') == '1' ? 'checked' : '' }}>
            <label class="form-check-label fw-bold" for="activo">Personal Activo</label>
          </div>
          <div class="form-text">Desactive esto si el empleado ya no labora en la institución.</div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre(s) *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
              @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellido(s) *</label>
              <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido') }}" required>
              @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">RFC *</label>
              <input type="text" name="rfc" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc') }}" maxlength="13" minlength="13" style="text-transform:uppercase;" required placeholder="XAXX010101000">
              @error('rfc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}" maxlength="10" minlength="10" pattern="\d{10}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Registro Patronal IMSS</label>
              <input type="text" name="reg_pat_imss" class="form-control" value="{{ old('reg_pat_imss') }}" maxlength="11" minlength="11" pattern="\d{11}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha de Ingreso *</label>
              <input type="date" name="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso') }}" required>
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
                <option value="">Seleccionar área...</option>
                @foreach($areas as $a)
                  <option value="{{ $a->id }}" data-nombre="{{ strtolower($a->nombre) }}" {{ old('id_area') == $a->id ? 'selected' : '' }}>{{ $a->nombre }}</option>
                @endforeach
              </select>
              @error('id_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Puesto *</label>
              <select name="puesto" id="puesto" class="form-select @error('puesto') is-invalid @enderror" required>
                <option value="">Seleccionar puesto...</option>
                @foreach($puestos as $key => $label)
                  <option value="{{ $key }}" data-key="{{ $key }}" {{ old('puesto') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              @error('puesto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Sueldo Mensual *</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="sueldo" class="form-control @error('sueldo') is-invalid @enderror" value="{{ old('sueldo') }}" step="0.01" min="0" required>
              </div>
              @error('sueldo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div class="content-card mb-3 bg-light border-0">
    <div class="card-body py-3">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <p class="text-muted small mb-0"><i class="fas fa-info-circle me-1"></i> El registro de personal almacena datos de nómina y RRHH vinculados al usuario del sistema.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('ADM.Personal.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
          <button type="submit" class="btn btn-primary-mk px-4"><i class="fas fa-save me-2"></i>Guardar Registro</button>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  function toggleUserFields() {
    const isChecked = document.getElementById('crear_usuario').checked;
    const userFields = document.getElementById('user_fields');
    const correo = document.getElementById('correo_input');
    const password = document.getElementById('password_input');
    
    if (isChecked) {
      userFields.style.display = 'block';
      correo.required = true;
      password.required = true;
    } else {
      userFields.style.display = 'none';
      correo.required = false;
      password.required = false;
      correo.value = '';
      password.value = '';
    }
  }

  function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }

  function filterPuestos() {
    const areaSelect = document.getElementById('id_area');
    const puestoSelect = document.getElementById('puesto');
    const selectedOption = areaSelect.options[areaSelect.selectedIndex];
    
    if (!selectedOption || selectedOption.value === "") {
      // Show all if no area selected
      Array.from(puestoSelect.options).forEach(opt => opt.style.display = '');
      return;
    }
    
    const areaName = selectedOption.getAttribute('data-nombre');
    
    Array.from(puestoSelect.options).forEach(opt => {
      if (opt.value === "") return; // Always show default option
      
      const key = opt.getAttribute('data-key');
      let show = false;
      
      // Mapeo lógico de áreas a puestos
      if (areaName.includes('médica') || areaName.includes('medica') || areaName.includes('clinica') || areaName.includes('clínica')) {
        if (['doctor', 'nurse', 'nutritionist', 'psychologist', 'social_worker'].includes(key)) show = true;
      } else if (areaName.includes('admin') || areaName.includes('direc')) {
        if (['director', 'admin', 'finance', 'legal', 'receptionist'].includes(key)) show = true;
      } else if (areaName.includes('finan')) {
        if (['finance', 'admin'].includes(key)) show = true;
      } else {
        // Fallback: show all if area is unknown
        show = true;
      }
      
      opt.style.display = show ? '' : 'none';
    });
    
    // Auto-select empty if currently selected option is hidden
    if (puestoSelect.selectedIndex > 0) {
      if (puestoSelect.options[puestoSelect.selectedIndex].style.display === 'none') {
        puestoSelect.value = '';
      }
    }
  }

  // Initialize on load
  document.addEventListener('DOMContentLoaded', () => {
    toggleUserFields();
    filterPuestos();
  });
</script>
@endsection
