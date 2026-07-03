@extends('layouts.clinical')
@section('title', 'Editar Proveedor')
@section('page-title', 'Editar Proveedor')

@section('content')
<div class="page-header">
  <div>
    <h1>Editar: {{ $proveedor->nombre }}</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Proveedores.index') }}">Proveedores</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Proveedores.show', $proveedor) }}">{{ $proveedor->nombre }}</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Proveedores.update', $proveedor) }}" class="mk-form">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-lg-8">

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Generales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label">Razón Social *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $proveedor->nombre) }}" required>
              @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
              <label class="form-label">Nombre Comercial</label>
              <input type="text" name="nombre_comercial" class="form-control" value="{{ old('nombre_comercial', $proveedor->nombre_comercial) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">RFC *</label>
              <input type="text" name="rfc" class="form-control @error('rfc') is-invalid @enderror" value="{{ old('rfc', $proveedor->rfc) }}" maxlength="13" style="text-transform:uppercase;" required>
              @error('rfc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono" class="form-control" value="{{ old('telefono', $proveedor->telefono) }}" maxlength="15">
            </div>
            <div class="col-md-4">
              <label class="form-label">Correo electrónico</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', $proveedor->email) }}">
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-map-marker-alt me-2 text-muted"></i>Dirección</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Dirección</label>
              <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $proveedor->direccion) }}">
            </div>
            <div class="col-md-5">
              <label class="form-label">Ciudad</label>
              <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $proveedor->ciudad) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <input type="text" name="estado" class="form-control" value="{{ old('estado', $proveedor->estado) }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">C.P.</label>
              <input type="text" name="cp" class="form-control" value="{{ old('cp', $proveedor->cp) }}" maxlength="5">
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user-tie me-2 text-muted"></i>Contacto</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre del contacto</label>
              <input type="text" name="contacto_nombre" class="form-control" value="{{ old('contacto_nombre', $proveedor->contacto_nombre) }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono del contacto</label>
              <input type="tel" name="contacto_telefono" class="form-control" value="{{ old('contacto_telefono', $proveedor->contacto_telefono) }}" maxlength="15">
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-university me-2 text-muted"></i>Datos Bancarios</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Banco</label>
              <input type="text" name="banco" class="form-control" value="{{ old('banco', $proveedor->banco) }}">
            </div>
            <div class="col-md-5">
              <label class="form-label">CLABE Interbancaria</label>
              <input type="text" name="clabe" class="form-control" value="{{ old('clabe', $proveedor->clabe) }}" maxlength="18">
            </div>
            <div class="col-md-3">
              <label class="form-label">No. Cuenta</label>
              <input type="text" name="cuenta_bancaria" class="form-control" value="{{ old('cuenta_bancaria', $proveedor->cuenta_bancaria) }}" maxlength="20">
            </div>
            <div class="col-12">
              <label class="form-label">Notas</label>
              <textarea name="notas" class="form-control" rows="2">{{ old('notas', $proveedor->notas) }}</textarea>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-toggle-on me-2 text-muted"></i>Estado</h5></div>
        <div class="card-body">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $proveedor->activo) ? 'checked' : '' }}>
            <label class="form-check-label" for="activo">Proveedor activo</label>
          </div>
          <small class="text-muted">Los proveedores inactivos no aparecerán en selectores de nuevos documentos.</small>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar Cambios</button>
        <a href="{{ route('ADM.Proveedores.show', $proveedor) }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
      <div class="content-card mt-3">
        <div class="card-body">
          <form method="POST" action="{{ route('ADM.Proveedores.destroy', $proveedor) }}" onsubmit="event.preventDefault(); window.doubleConfirmForm(this, '¿Está seguro de eliminar este proveedor de forma permanente del catálogo?', 'Eliminar Proveedor');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100 btn-sm"><i class="fas fa-trash me-2"></i>Eliminar Proveedor</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
