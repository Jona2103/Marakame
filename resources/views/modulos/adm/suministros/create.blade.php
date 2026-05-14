@extends('layouts.clinical')
@section('title', 'Nuevo Artículo')
@section('page-title', 'Catálogo de Suministros')

@section('content')
<div class="page-header">
  <div>
    <h1>Nuevo Artículo</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Suministros.index') }}">Suministros</a></li>
      <li class="breadcrumb-item active">Nuevo</li>
    </ol></nav>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('ADM.Suministros.store') }}" class="mk-form">
      @csrf
      <div class="content-card">
        <div class="card-header-custom"><h5><i class="fas fa-box me-2 text-muted"></i>Datos del Artículo</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nombre *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                     value="{{ old('nombre') }}" required placeholder="Ej: Jabón antibacterial 1L">
              @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Categoría *</label>
              <input type="text" name="categoria" list="listaCategorias"
                     class="form-control @error('categoria') is-invalid @enderror"
                     value="{{ old('categoria') }}" required placeholder="Ej: Limpieza">
              <datalist id="listaCategorias">
                @foreach($categorias as $cat)<option value="{{ $cat }}">@endforeach
              </datalist>
              @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Unidad *</label>
              <input type="text" name="unidad" list="listaUnidades"
                     class="form-control @error('unidad') is-invalid @enderror"
                     value="{{ old('unidad') }}" required placeholder="Ej: Pieza, Litro, Caja">
              <datalist id="listaUnidades">
                <option value="Pieza"><option value="Litro"><option value="Kilogramo">
                <option value="Caja"><option value="Paquete"><option value="Rollo">
                <option value="Metro"><option value="Par"><option value="Juego">
                <option value="Frasco"><option value="Sobre"><option value="Bolsa">
              </datalist>
              @error('unidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Precio de Referencia</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="precio_referencia" class="form-control"
                       value="{{ old('precio_referencia') }}" step="0.01" min="0" placeholder="0.00">
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="2"
                        placeholder="Especificaciones adicionales, marca, presentación...">{{ old('descripcion') }}</textarea>
            </div>
          </div>
        </div>
        <div class="card-footer d-flex gap-2">
          <button type="submit" class="btn btn-primary-mk"><i class="fas fa-save me-1"></i>Guardar</button>
          <a href="{{ route('ADM.Suministros.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-info-circle me-2 text-muted"></i>Clave del artículo</h5></div>
      <div class="card-body">
        <p class="text-muted small mb-0">
          La clave se genera automáticamente según la categoría seleccionada
          con el formato <strong>PREFIJO-NNN</strong> (ej. <code>PAP-001</code>, <code>ALI-003</code>).
        </p>
      </div>
    </div>
  </div>
</div>
@endsection
