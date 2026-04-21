@extends('layouts.clinical')
@section('title', 'Nuevo Artículo')
@section('page-title', 'Nuevo Artículo de Inventario')

@section('content')
<div class="page-header">
  <div>
    <h1>Nuevo Artículo</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Inventario.index') }}">Inventario</a></li>
      <li class="breadcrumb-item active">Nuevo</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Inventario.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">SKU *</label>
              <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}" required style="text-transform:uppercase;" placeholder="Ej: JABON-001">
              @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
              <label class="form-label">Nombre *</label>
              <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Categoría *</label>
              <input type="text" name="categoria" class="form-control" value="{{ old('categoria') }}" required list="listCategorias" placeholder="Ej: Alimentos, Papelería, Aseo...">
              <datalist id="listCategorias">
                @foreach($categorias as $cat)<option value="{{ $cat }}">@endforeach
                <option value="Alimentos"><option value="Papelería"><option value="Limpieza"><option value="Medicamentos"><option value="Mantenimiento">
              </datalist>
            </div>
            <div class="col-md-6">
              <label class="form-label">Unidad *</label>
              <input type="text" name="unidad" class="form-control" value="{{ old('unidad') }}" required placeholder="Ej: Piezas, Cajas, Litros...">
            </div>
            <div class="col-md-4">
              <label class="form-label">Stock Inicial *</label>
              <input type="number" name="stock_actual" class="form-control" value="{{ old('stock_actual', 0) }}" min="0" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Stock Mínimo *</label>
              <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', 0) }}" min="0" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Ubicación</label>
              <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}" placeholder="Ej: Estante A-3">
            </div>
            <div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Registrar</button>
        <a href="{{ route('ADM.Inventario.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
