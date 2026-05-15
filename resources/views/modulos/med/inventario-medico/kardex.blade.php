@extends('layouts.clinical')
@section('title', 'Kardex - ' . $item->nombre)
@section('page-title', 'Inventario Médico')

@section('content')
<div class="page-header d-flex justify-content-between align-items-end mb-4">
  <div>
    <h1 class="fw-bold mb-1" style="color: var(--mk-primary-dark); letter-spacing: -0.5px;">{{ $item->nombre }}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}" class="text-decoration-none" style="color: var(--mk-accent);">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('MED.InventarioMedico.index') }}" class="text-decoration-none" style="color: var(--mk-accent);">Inventario Médico</a></li>
        <li class="breadcrumb-item active text-muted">Kardex</li>
      </ol>
    </nav>
  </div>
  @canWrite
  <a href="{{ route('MED.InventarioMedico.edit', $item) }}" class="btn btn-outline-mk shadow-sm px-4 rounded-pill">
    <i class="fas fa-pen me-2"></i>Editar Ítem
  </a>
  @endcanWrite
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 4px solid var(--mk-success) !important; background: rgba(25,135,84,0.05);">
  <i class="fas fa-check-circle me-2 text-success"></i>{{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 4px solid var(--mk-danger) !important; background: rgba(220,53,69,0.05);">
  <i class="fas fa-exclamation-circle me-2 text-danger"></i>{{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
  <!-- Left Column: Stats & Actions -->
  <div class="col-lg-4">
    
    <!-- Stock KPI -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--mk-radius-lg); border-left: 4px solid {{ $item->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }} !important;">
      <div class="card-body p-4 text-center">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 {{ $item->isBajoStock() ? 'bg-danger text-danger' : 'bg-success text-success' }}" style="width: 60px; height: 60px; background-opacity: 0.1; background-color: {{ $item->isBajoStock() ? 'rgba(220,53,69,0.1)' : 'rgba(25,135,84,0.1)' }};">
          <i class="fas {{ $item->tipo === 'medicamento' ? 'fa-pills' : 'fa-box-open' }} fa-2x"></i>
        </div>
        <h2 class="fw-bold mb-0" style="font-size: 2.5rem; color: {{ $item->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }};">
          {{ $item->stock_actual }}
        </h2>
        <p class="text-muted text-uppercase fw-bold mb-0" style="letter-spacing: 1px; font-size: 0.8rem;">En Existencia</p>
      </div>
    </div>

    <!-- Details -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--mk-radius-lg);">
      <div class="card-body p-4">
        <table class="table table-borderless table-sm mb-0">
          <tbody>
            <tr>
              <td class="text-muted fw-bold" style="font-size: 0.85rem;">Tipo:</td>
              <td class="text-end">
                @if($item->tipo === 'medicamento')
                  <span class="badge" style="background: rgba(var(--mk-primary-rgb), 0.15); color: var(--mk-primary-dark);">Medicamento</span>
                @else
                  <span class="badge bg-secondary bg-opacity-10 text-secondary">Material Médico</span>
                @endif
              </td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size: 0.85rem;">Presentación:</td>
              <td class="text-end fw-medium">{{ $item->presentacion ?: '—' }}</td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size: 0.85rem;">Conversión:</td>
              <td class="text-end fw-medium">{{ $item->cantidad_por_caja }} un/caja</td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size: 0.85rem;">Stock Mínimo:</td>
              <td class="text-end fw-bold text-dark">{{ $item->stock_minimo }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Movement Form -->
    <div class="card border-0 shadow-sm" style="border-radius: var(--mk-radius-lg);">
      <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
        <h6 class="fw-bold text-uppercase text-muted" style="letter-spacing: 0.5px;">Registrar Movimiento</h6>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('MED.InventarioMedico.movimiento.store', $item) }}">
          @csrf
          <div class="mb-3">
            <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Tipo *</label>
            <select name="tipo_movimiento" id="tipo_movimiento" class="form-select border-light bg-light shadow-none" required>
              <option value="entrada">Entrada (+)</option>
              <option value="salida">Salida (-)</option>
              <option value="ajuste">Ajuste de inventario (=)</option>
            </select>
          </div>

          <div class="mb-3" id="modo_ingreso_container" style="display: none;">
            <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Modo de Ingreso</label>
            <select name="modo_ingreso" id="modo_ingreso" class="form-select border-light bg-light shadow-none">
              <option value="unidades">Por Unidades</option>
              <option value="cajas">Por Caja(s)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;" id="lbl_cantidad">Cantidad *</label>
            <input type="number" name="cantidad" id="input_cantidad" class="form-control border-light bg-light shadow-none" min="1" placeholder="Ej. 10" required>
            <small class="text-muted" id="help_cantidad" style="display:none; font-size: 11px; margin-top: 5px;">
               <i class="fas fa-info-circle me-1"></i>Equivale a <span id="calc_unidades" class="fw-bold">0</span> unidades ({{ $item->cantidad_por_caja }} un/caja).
            </small>
          </div>
          <div class="mb-4">
            <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Notas</label>
            <input type="text" name="notas" class="form-control border-light bg-light shadow-none" placeholder="Motivo o detalle...">
          </div>
          <button type="submit" class="btn btn-primary-mk w-100 rounded-pill shadow-sm">
            <i class="fas fa-save me-2"></i>Registrar
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Column: Kardex Table -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm" style="border-radius: var(--mk-radius-lg); height: 100%;">
      <div class="card-header bg-white border-bottom pb-3 pt-4 d-flex align-items-center" style="border-color: rgba(var(--mk-primary-rgb), 0.1) !important;">
        <i class="fas fa-history text-muted me-2"></i>
        <h6 class="mb-0 fw-bold text-uppercase text-muted" style="letter-spacing: 0.5px;">Historial de Movimientos</h6>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 mk-table">
          <thead style="background: rgba(var(--mk-primary-rgb), 0.02);">
            <tr>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Fecha y Hora</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Tipo</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold text-center" style="font-size: 0.7rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Cantidad</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Detalle / Notas</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Usuario</th>
            </tr>
          </thead>
          <tbody>
            @forelse($movimientos as $mov)
            <tr style="transition: background-color 0.2s;">
              <td class="py-3 px-4 text-muted" style="font-size: 0.85rem; white-space: nowrap;">
                {{ $mov->created_at->format('d/m/Y') }} <br>
                <small>{{ $mov->created_at->format('H:i') }}</small>
              </td>
              <td class="py-3 px-4">
                @if($mov->tipo_movimiento === 'entrada')
                  <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill"><i class="fas fa-arrow-down me-1"></i>Entrada</span>
                @elseif($mov->tipo_movimiento === 'salida')
                  <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill"><i class="fas fa-arrow-up me-1"></i>Salida</span>
                @else
                  <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill"><i class="fas fa-exchange-alt me-1"></i>Ajuste</span>
                @endif
              </td>
              <td class="py-3 px-4 text-center">
                @if($mov->tipo_movimiento === 'ajuste')
                  <span class="text-secondary fw-bold" style="font-size: 1.1rem;">= {{ $mov->cantidad }}</span>
                @else
                  <span class="{{ $mov->tipo_movimiento === 'entrada' ? 'text-success' : 'text-danger' }} fw-bold" style="font-size: 1.1rem;">
                    {{ $mov->tipo_movimiento === 'salida' ? '-' : '+' }}{{ $mov->cantidad }}
                  </span>
                @endif
              </td>
              <td class="py-3 px-4">
                <div class="fw-medium text-dark" style="font-size: 0.85rem;">{{ $mov->tipo_referencia ?: 'Manual' }}</div>
                @if($mov->notas)
                  <div class="text-muted" style="font-size: 0.75rem;">{{ $mov->notas }}</div>
                @endif
              </td>
              <td class="py-3 px-4 text-muted" style="font-size: 0.85rem;">
                <i class="fas fa-user-circle me-1"></i>{{ $mov->creadoPor->personal->nombre . ' ' . $mov->creadoPor->personal->apellido ?? 'Sistema' }}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 60px; height: 60px;">
                  <i class="fas fa-clipboard-list text-muted fa-lg"></i>
                </div>
                <h6 class="text-dark fw-bold">Sin movimientos</h6>
                <p class="text-muted small mb-0">El historial está vacío para este ítem.</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($movimientos->hasPages())
      <div class="card-footer bg-white border-0 py-3">
        {{ $movimientos->links() }}
      </div>
      @endif
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const tipoSelect = document.getElementById('tipo_movimiento');
  const modoIngresoContainer = document.getElementById('modo_ingreso_container');
  const modoIngresoSelect = document.getElementById('modo_ingreso');
  const lblCantidad = document.getElementById('lbl_cantidad');
  const helpCantidad = document.getElementById('help_cantidad');
  const calcUnidades = document.getElementById('calc_unidades');
  const inputCantidad = document.getElementById('input_cantidad');

  const cantidadPorCaja = {{ $item->cantidad_por_caja }};

  function toggleModoIngreso() {
    if (tipoSelect.value === 'entrada') {
      modoIngresoContainer.style.display = 'block';
      actualizarModo();
    } else {
      modoIngresoContainer.style.display = 'none';
      modoIngresoSelect.value = 'unidades';
      actualizarModo();
    }
  }

  function actualizarModo() {
    if (modoIngresoSelect.value === 'cajas' && tipoSelect.value === 'entrada') {
      lblCantidad.textContent = 'Número de Cajas *';
      helpCantidad.style.display = 'block';
    } else {
      lblCantidad.textContent = 'Cantidad (Unidades) *';
      helpCantidad.style.display = 'none';
    }
    calcularUnidades();
  }

  function calcularUnidades() {
    const val = parseInt(inputCantidad.value) || 0;
    calcUnidades.textContent = val * cantidadPorCaja;
  }

  tipoSelect.addEventListener('change', toggleModoIngreso);
  modoIngresoSelect.addEventListener('change', actualizarModo);
  inputCantidad.addEventListener('input', calcularUnidades);

  // Inicializar
  toggleModoIngreso();
});
</script>
@endpush
