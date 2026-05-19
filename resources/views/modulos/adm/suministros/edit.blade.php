@extends('layouts.clinical')
@section('title', 'Editar Artículo')
@section('page-title', 'Catálogo de Suministros')

@section('content')
<div class="page-header">
  <div>
    <h1>Editar: {{ $suministro->nombre }}</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Suministros.index') }}">Suministros</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<!-- Cajas de alerta removidas para usar Toasts globales -->

<div class="row g-3">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('ADM.Suministros.update', $suministro) }}" class="mk-form">
      @csrf @method('PUT')
      <div class="content-card">
        <div class="card-header-custom"><h5><i class="fas fa-box me-2 text-muted"></i>Datos del Artículo</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Clave *</label>
              <input type="text" name="clave" class="form-control @error('clave') is-invalid @enderror"
                     value="{{ old('clave', $suministro->clave) }}" required maxlength="30"
                     style="text-transform:uppercase;">
              @error('clave')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
              <label class="form-label">Nombre *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                     value="{{ old('nombre', $suministro->nombre) }}" required>
              @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Categoría *</label>
              <input type="text" name="categoria" list="listaCategorias"
                     class="form-control @error('categoria') is-invalid @enderror"
                     value="{{ old('categoria', $suministro->categoria) }}" required>
              <datalist id="listaCategorias">
                @foreach($categorias as $cat)<option value="{{ $cat }}">@endforeach
              </datalist>
              @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Unidad *</label>
              <input type="text" name="unidad" list="listaUnidades"
                     class="form-control @error('unidad') is-invalid @enderror"
                     value="{{ old('unidad', $suministro->unidad) }}" required>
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
                       value="{{ old('precio_referencia', $suministro->precio_referencia) }}"
                       step="0.01" min="0">
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $suministro->descripcion) }}</textarea>
            </div>
          </div>
        </div>
        <div class="card-footer d-flex gap-2 justify-content-between">
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-mk"><i class="fas fa-save me-1"></i>Guardar Cambios</button>
            <a href="{{ route('ADM.Suministros.index') }}" class="btn btn-outline-secondary">Cancelar</a>
          </div>
          <form method="POST" action="{{ route('ADM.Suministros.destroy', $suministro) }}"
                onsubmit="event.preventDefault(); window.doubleConfirmForm(this, '¿Está seguro de eliminar este artículo de forma permanente del catálogo?', 'Eliminar Artículo');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash me-1"></i>Eliminar</button>
          </form>
        </div>
      </div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Clave:</td><td><code>{{ $suministro->clave }}</code></td></tr>
          <tr><td class="text-muted">Estado:</td>
            <td><span class="badge bg-{{ $suministro->activo ? 'success' : 'secondary' }}">{{ $suministro->activo ? 'Activo' : 'Inactivo' }}</span></td>
          </tr>
          <tr><td class="text-muted">Requisiciones:</td><td>{{ $suministro->articulosRequisicion()->count() }}</td></tr>
        </table>
        <hr>
        <form method="POST" action="{{ route('ADM.Suministros.toggleActivo', $suministro) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
            <i class="fas fa-{{ $suministro->activo ? 'eye-slash' : 'eye' }} me-1"></i>
            {{ $suministro->activo ? 'Desactivar artículo' : 'Activar artículo' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
