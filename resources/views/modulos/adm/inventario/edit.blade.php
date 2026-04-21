@extends('layouts.clinical')
@section('title', 'Editar ' . $inventario->nombre)
@section('page-title', 'Editar Artículo')

@section('content')
<div class="page-header">
  <div>
    <h1>Editar: {{ $inventario->nombre }}</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Inventario.index') }}">Inventario</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Inventario.show', $inventario) }}">{{ $inventario->sku }}</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Inventario.update', $inventario) }}" class="mk-form">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">SKU</label>
              <input type="text" class="form-control" value="{{ $inventario->sku }}" readonly disabled>
            </div>
            <div class="col-md-8">
              <label class="form-label">Nombre *</label>
              <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $inventario->nombre) }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Categoría *</label>
              <input type="text" name="categoria" class="form-control" value="{{ old('categoria', $inventario->categoria) }}" required list="listCategorias">
              <datalist id="listCategorias">@foreach($categorias as $cat)<option value="{{ $cat }}">@endforeach</datalist>
            </div>
            <div class="col-md-6">
              <label class="form-label">Unidad *</label>
              <input type="text" name="unidad" class="form-control" value="{{ old('unidad', $inventario->unidad) }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Stock Mínimo *</label>
              <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', $inventario->stock_minimo) }}" min="0" required>
            </div>
            <div class="col-md-8">
              <label class="form-label">Ubicación</label>
              <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion', $inventario->ubicacion) }}">
            </div>
            <div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $inventario->descripcion) }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar</button>
        <a href="{{ route('ADM.Inventario.show', $inventario) }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
