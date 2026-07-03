@extends('layouts.clinical')
@section('title', 'Solicitar Transferencia')
@section('page-title', 'Solicitar Transferencia de Productos')

@section('content')
<div class="page-header">
  <div>
    <h1>Solicitar Transferencia</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.TransferenciasProducto.index') }}">Transferencias</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.TransferenciasProducto.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-boxes me-2 text-muted"></i>Artículo a Transferir</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Producto *</label>
              <select name="inventario_id" class="form-select @error('inventario_id') is-invalid @enderror"
                      required id="selProducto">
                <option value="">Seleccionar producto del inventario...</option>
                @foreach($items as $item)
                  <option value="{{ $item->id }}"
                    {{ old('inventario_id') == $item->id ? 'selected' : '' }}
                    data-unidad="{{ $item->unidad }}"
                    data-stock="{{ $item->stock_actual }}">
                    {{ $item->nombre }} · {{ $item->stock_actual }} {{ $item->unidad }} disponibles
                  </option>
                @endforeach
              </select>
              @error('inventario_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Cantidad *</label>
              <div class="input-group">
                <input type="number" name="cantidad" id="inpCantidad"
                       class="form-control @error('cantidad') is-invalid @enderror"
                       value="{{ old('cantidad', 1) }}" min="1" required>
                <span class="input-group-text" id="lblUnidad">—</span>
              </div>
              <div class="form-text" id="stockInfo"></div>
              @error('cantidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Área de Origen *</label>
              <select name="area_origen" class="form-select @error('area_origen') is-invalid @enderror" required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $area)
                  <option value="{{ $area }}" {{ old('area_origen') === $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
              </select>
              @error('area_origen')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Área de Destino *</label>
              <select name="area_destino" class="form-select @error('area_destino') is-invalid @enderror" required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $area)
                  <option value="{{ $area }}" {{ old('area_destino') === $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
              </select>
              @error('area_destino')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-12">
              <label class="form-label">Motivo / Justificación *</label>
              <textarea name="motivo" class="form-control @error('motivo') is-invalid @enderror"
                        rows="3" required placeholder="Describir la razón de la transferencia...">{{ old('motivo') }}</textarea>
              @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-body">
          <p class="text-muted small mb-2">
            <i class="fas fa-info-circle me-1"></i>
            La transferencia queda en estado <strong>Pendiente</strong> hasta que Almacén la confirme.
          </p>
          <p class="text-muted small mb-0">
            <i class="fas fa-history me-1"></i>
            El movimiento se registrará en el Kardex del artículo al completarse.
          </p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-paper-plane me-2"></i>Enviar Solicitud</button>
        <a href="{{ route('ADM.TransferenciasProducto.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
const selProducto = document.getElementById('selProducto');
const lblUnidad   = document.getElementById('lblUnidad');
const stockInfo   = document.getElementById('stockInfo');
const inpCantidad = document.getElementById('inpCantidad');

selProducto.addEventListener('change', function () {
  const opt = this.options[this.selectedIndex];
  if (opt.value) {
    lblUnidad.textContent = opt.dataset.unidad || '—';
    const stock = parseInt(opt.dataset.stock) || 0;
    inpCantidad.max = stock;
    stockInfo.textContent = `Existencia actual: ${stock} ${opt.dataset.unidad}`;
    stockInfo.style.color = stock > 0 ? '' : 'var(--mk-danger)';
  } else {
    lblUnidad.textContent = '—';
    stockInfo.textContent = '';
    inpCantidad.removeAttribute('max');
  }
});

// Si hay valor previo (old input), disparar el evento
if (selProducto.value) selProducto.dispatchEvent(new Event('change'));
</script>
@endpush
@endsection
