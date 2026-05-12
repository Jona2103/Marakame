@extends('layouts.clinical')
@section('title', 'Nuevo Ítem - Inventario Médico')
@section('page-title', 'Inventario Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nuevo Ítem</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.InventarioMedico.index') }}">Inventario Médico</a></li>
          <li class="breadcrumb-item active">Nuevo</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
</div>
@endif

<form method="POST" action="{{ route('MED.InventarioMedico.store') }}">
@csrf

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del Ítem</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <label class="mk-label">Tipo <span class="text-danger">*</span></label>
        <select name="tipo" id="tipo-select" class="form-select" required>
          <option value="medicamento" {{ old('tipo') === 'medicamento' ? 'selected' : '' }}>Medicamento</option>
          <option value="material_medico" {{ old('tipo') === 'material_medico' ? 'selected' : '' }}>Material Médico</option>
        </select>
      </div>

      <div class="col-md-8">
        <label class="mk-label">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre" class="form-control" maxlength="255"
          placeholder="Nombre genérico, comercial o descripción del material"
          value="{{ old('nombre') }}" required>
      </div>

      <div class="col-md-12">
        <label class="mk-label">Vincular con Almacén General (Opcional)</label>
        <select name="inventario_id" class="form-select">
          <option value="">-- Sin vinculación --</option>
          @foreach($almacenItems as $item)
            <option value="{{ $item->id }}" {{ old('inventario_id') == $item->id ? 'selected' : '' }}>
              {{ $item->sku }} - {{ $item->nombre }}
            </option>
          @endforeach
        </select>
        <small class="text-muted" style="font-size:10px;">Para convertir automáticamente piezas recibidas del almacén al inventario médico.</small>
      </div>

      <div class="col-md-12">
        <label class="mk-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2" placeholder="Detalles, gramaje, indicaciones...">{{ old('descripcion') }}</textarea>
      </div>

      <div class="col-md-4" id="presentacion-container">
        <label class="mk-label">Presentación (Dosis)</label>
        <select name="presentacion" id="presentacion-select" class="form-select">
          <option value="">-- Seleccionar --</option>
          @foreach($presentaciones as $p)
            <option value="{{ $p }}" {{ old('presentacion') === $p ? 'selected' : '' }}>
              {{ $p }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="mk-label">Conversión (Unidades/Caja) <span class="text-danger">*</span></label>
        <input type="number" name="cantidad_por_caja" class="form-control"
          min="1" step="1" placeholder="Ej. 20"
          value="{{ old('cantidad_por_caja', 1) }}" required>
          <small class="text-muted" style="font-size:10px;">¿Cuántas unidades se obtienen de un ítem del almacén general?</small>
      </div>

      <div class="col-md-2">
        <label class="mk-label">Stock Inicial <span class="text-danger">*</span></label>
        <input type="number" name="stock_actual" class="form-control"
          placeholder="0" value="{{ old('stock_actual', 0) }}" required>
      </div>

      <div class="col-md-2">
        <label class="mk-label">Stock Mínimo <span class="text-danger">*</span></label>
        <input type="number" name="stock_minimo" class="form-control"
          placeholder="0" value="{{ old('stock_minimo', 0) }}" required>
      </div>

    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.InventarioMedico.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar ítem
  </button>
</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px; letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #F4C0D1; flex-shrink: 0; display: inline-block;
  }
  .mk-label {
    display: block; font-size: 11px; color: #6B5555;
    margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em;
  }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipoSelect = document.getElementById('tipo-select');
    const presentacionContainer = document.getElementById('presentacion-container');
    const presentacionSelect = document.getElementById('presentacion-select');
    const inventarioSelect = document.querySelector('select[name="inventario_id"]');
    const cantidadCajaInput = document.querySelector('input[name="cantidad_por_caja"]');

    function togglePresentacion() {
        if (tipoSelect.value === 'material_medico') {
            presentacionContainer.style.display = 'none';
            presentacionSelect.value = '';
        } else {
            presentacionContainer.style.display = 'block';
        }
    }

    // Auto-extraer número de la opción seleccionada del almacén general
    if (inventarioSelect && cantidadCajaInput) {
        inventarioSelect.addEventListener('change', function() {
            if (this.value) {
                const selectedText = this.options[this.selectedIndex].text;
                // Buscar el primer número en el texto (ej: "SKU - 12 cápsulas" -> 12)
                const match = selectedText.match(/\b(\d+)\b/);
                if (match) {
                    cantidadCajaInput.value = match[1];
                    // Efecto visual para indicar que se auto-completó
                    cantidadCajaInput.style.backgroundColor = '#e8f0fe';
                    setTimeout(() => cantidadCajaInput.style.backgroundColor = '', 1000);
                }
            }
        });
    }

    tipoSelect.addEventListener('change', togglePresentacion);
    togglePresentacion(); // on load
});
</script>
@endpush
