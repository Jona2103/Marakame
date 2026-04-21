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
      <li class="breadcrumb-item"><a href="{{ route('ADM.Personal.show', $personal) }}">{{ $personal->nombre }}</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Personal.update', $personal) }}" class="mk-form">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-lg-8">

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user-circle me-2 text-muted"></i>Usuario Vinculado</h5></div>
        <div class="card-body">
          <p class="mb-0"><strong>{{ $personal->usuario?->name ?? 'Sin vincular' }}</strong> — {{ $personal->usuario?->email }}</p>
          <small class="text-muted">El usuario del sistema no se puede cambiar una vez creado el registro.</small>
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
              <input type="text" name="rfc" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc', $personal->rfc) }}" maxlength="13" style="text-transform:uppercase;" required>
              @error('rfc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" value="{{ old('telefono', $personal->telefono) }}" maxlength="15">
            </div>
            <div class="col-md-6">
              <label class="form-label">Registro Patronal IMSS</label>
              <input type="text" name="reg_pat_imss" class="form-control" value="{{ old('reg_pat_imss', $personal->reg_pat_imss) }}" maxlength="20">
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
              <select name="area" class="form-select @error('area') is-invalid @enderror" required>
                @foreach($areas as $a)
                  <option value="{{ $a }}" {{ old('area', $personal->area) === $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
              </select>
              @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Puesto *</label>
              <select name="puesto" class="form-select @error('puesto') is-invalid @enderror" required>
                @foreach($puestos as $pt)
                  <option value="{{ $pt }}" {{ old('puesto', $personal->puesto) === $pt ? 'selected' : '' }}>{{ $pt }}</option>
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

    </div>
    <div class="col-lg-4">
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar Cambios</button>
        <a href="{{ route('ADM.Personal.show', $personal) }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
      <div class="content-card mt-3">
        <div class="card-body">
          <form method="POST" action="{{ route('ADM.Personal.destroy', $personal) }}" onsubmit="return confirm('¿Eliminar este registro de personal?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100 btn-sm"><i class="fas fa-trash me-2"></i>Eliminar Registro</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
