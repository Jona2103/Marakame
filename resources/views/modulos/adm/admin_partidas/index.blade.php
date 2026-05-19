@extends('layouts.clinical')
@section('title', 'Catálogo de Partidas')
@section('page-title', 'Catálogo de Partidas POA')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Catálogo de Partidas</h1>
      <p class="text-muted mb-0">Gestión y control de conceptos presupuestarios del sistema médico</p>
    </div>
    @canWrite
    <button type="button" class="btn btn-primary-mk" data-bs-toggle="modal" data-bs-target="#modalCrear">
      <i class="fas fa-plus me-2"></i>Agregar nueva partida
    </button>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="content-card">
  <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
    <h5 class="fw-bold mb-0">Listado de Conceptos</h5>
    <div class="d-flex align-items-center gap-2">
      <form method="GET" action="{{ route('ADM.AdminPartidas.index') }}">
        <div class="input-group" style="width:280px;">
          <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
          <input type="text" name="q" class="form-control" placeholder="Buscar partidas…" value="{{ request('q') }}">
        </div>
      </form>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Partida</th>
            <th>Presupuesto</th>
            <th>Descripción</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($partidas ?? [] as $p)
          <tr>
            <td><span class="badge" style="background:rgba(139,26,43,.1);color:var(--mk-primary);font-size:12px;">{{ $p->partida }}</span></td>
            <td><strong>${{ number_format($p->presupuesto ?? 0, 2) }}</strong></td>
            <td class="text-muted">{{ $p->descripcion ?? '—' }}</td>
            <td class="text-end">
              @canWrite
              <div class="act-row justify-content-end">
                <button type="button" class="act-btn" title="Editar"
                        data-bs-toggle="modal" data-bs-target="#modalEditar"
                        data-id="{{ $p->id }}"
                        data-partida="{{ $p->partida }}"
                        data-presupuesto="{{ $p->presupuesto }}"
                        data-descripcion="{{ $p->descripcion }}">
                  <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="act-btn" title="Eliminar" style="color:#dc2626;border-color:#fecaca;"
                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                        data-id="{{ $p->id }}"
                        data-partida="{{ $p->partida }}">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
              @endcanWrite
            </td>
          </tr>
          @empty
          <tr><td colspan="4" class="text-center py-4 text-muted">No se encontraron partidas con el criterio de búsqueda.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center py-2 px-4">
    <p class="text-muted mb-0" style="font-size:12px;">Mostrando {{ ($partidas ?? collect())->count() }} partidas</p>
  </div>
</div>

{{-- Info cards --}}
<div class="row g-3 mt-3">
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <i class="fas fa-info-circle" style="color:var(--mk-primary);"></i>
          <h6 class="fw-bold mb-0">Guía de Clasificación</h6>
        </div>
        <p class="text-muted mb-0" style="font-size:13px;">Las partidas deben seguir el estándar de contabilidad gubernamental vigente para el sector salud.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <i class="fas fa-history" style="color:var(--mk-secondary);"></i>
          <h6 class="fw-bold mb-0">Última Actualización</h6>
        </div>
        <p class="text-muted mb-0" style="font-size:13px;">
          @if(isset($latestFecha))
            Última modificación registrada el {{ $latestFecha }}.
          @else
            No se han registrado cambios aún.
          @endif
        </p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <i class="fas fa-lock" style="color:#92400e;"></i>
          <h6 class="fw-bold mb-0">Control de Acceso</h6>
        </div>
        <p class="text-muted mb-0" style="font-size:13px;">Solo el usuario 'Dirección General' puede agregar o editar conceptos de esta lista.</p>
      </div>
    </div>
  </div>
</div>

@if(isset($partidas) && method_exists($partidas, 'links'))
<div class="d-flex justify-content-center mt-4">{{ $partidas->links() }}</div>
@endif

{{-- Modal Crear --}}
@canWrite
<div class="modal fade" id="modalCrear" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Agregar nueva partida</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form method="POST" action="{{ route('ADM.AdminPartidas.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Partida</label>
            <input type="text" name="partida" class="form-control @error('partida') is-invalid @enderror" value="{{ old('partida') }}" required autofocus>
            @error('partida')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Presupuesto</label>
            <input type="number" name="presupuesto" class="form-control @error('presupuesto') is-invalid @enderror" step="0.01" min="0" value="{{ old('presupuesto') }}" required>
            @error('presupuesto')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Descripción</label>
            <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion') }}</textarea>
            @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary-mk">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Editar --}}
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Editar partida</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form method="POST" id="formEditar" action="">
        @csrf @method('PATCH')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Partida</label>
            <input type="text" name="partida" id="editPartida" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Presupuesto</label>
            <input type="number" name="presupuesto" id="editPresupuesto" class="form-control" step="0.01" min="0" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Descripción</label>
            <textarea name="descripcion" id="editDescripcion" class="form-control" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary-mk">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Eliminar --}}
<div class="modal fade" id="modalEliminar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Eliminar partida</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form method="POST" id="formEliminar" action="">
        @csrf @method('DELETE')
        <div class="modal-body">
          <p id="eliminarTexto" class="text-muted"></p>
          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Confirma tu contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            @error('password')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Eliminar partida</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endcanWrite
@endsection

@push('styles')
<style>
  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: flex-end; }
  tr:hover .act-row { opacity: 1; }
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; font-size: 12px; flex-shrink: 0;
  }
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
</style>
@endpush

@push('scripts')
<script>
  document.getElementById('modalEditar').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id = btn.dataset.id;
    document.getElementById('editPartida').value = btn.dataset.partida;
    document.getElementById('editPresupuesto').value = btn.dataset.presupuesto;
    document.getElementById('editDescripcion').value = btn.dataset.descripcion;
    document.getElementById('formEditar').action = '/ADM/AdminPartidas/' + id;
  });
  document.getElementById('modalEliminar').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id = btn.dataset.id;
    document.getElementById('eliminarTexto').textContent =
      'Estás a punto de eliminar la partida "' + btn.dataset.partida + '". Esta acción no se puede deshacer.';
    document.getElementById('formEliminar').action = '/ADM/AdminPartidas/' + id;
  });
</script>
@endpush
