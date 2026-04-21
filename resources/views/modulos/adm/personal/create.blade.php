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
    <div class="col-lg-8">

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user me-2 text-muted"></i>Vinculación con Usuario del Sistema</h5></div>
        <div class="card-body">
          <div class="col-12">
            <label class="form-label">Usuario del sistema *</label>
            <select name="id_usuario" class="form-select @error('id_usuario') is-invalid @enderror" required>
              <option value="">Seleccionar usuario...</option>
              @foreach($usuarios as $u)
                <option value="{{ $u->id }}" {{ old('id_usuario') == $u->id ? 'selected' : '' }}>
                  {{ $u->name }} — {{ $u->email }} ({{ $u->role }})
                </option>
              @endforeach
            </select>
            @error('id_usuario')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Solo se muestran usuarios activos sin registro de personal.</div>
          </div>
        </div>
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
              <input type="text" name="rfc" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc') }}" maxlength="13" style="text-transform:uppercase;" required placeholder="XAXX010101000">
              @error('rfc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}" maxlength="15">
            </div>
            <div class="col-md-6">
              <label class="form-label">Registro Patronal IMSS</label>
              <input type="text" name="reg_pat_imss" class="form-control" value="{{ old('reg_pat_imss') }}" maxlength="20">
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
              <select name="area" class="form-select @error('area') is-invalid @enderror" required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $a)
                  <option value="{{ $a }}" {{ old('area') === $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
              </select>
              @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Puesto *</label>
              <select name="puesto" class="form-select @error('puesto') is-invalid @enderror" required>
                <option value="">Seleccionar puesto...</option>
                @foreach($puestos as $pt)
                  <option value="{{ $pt }}" {{ old('puesto') === $pt ? 'selected' : '' }}>{{ $pt }}</option>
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
    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-info-circle me-2 text-muted"></i>Información</h5></div>
        <div class="card-body">
          <p class="text-muted small">El registro de personal almacena datos de nómina y RRHH vinculados al usuario del sistema.</p>
          <p class="text-muted small mb-0">El sueldo registrado aquí se usará como referencia al capturar nóminas quincenales.</p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar Registro</button>
        <a href="{{ route('ADM.Personal.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
