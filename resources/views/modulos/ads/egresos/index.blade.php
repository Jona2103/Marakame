@extends('layouts.clinical')
@section('title', 'Egresos')
@section('page-title', 'Egresos de Pacientes')

@push('styles')
<style>
/* ── Stats header ── */
.egr-stat-pill {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 5px 14px; border-radius: 20px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
}
.egr-stat-pill .snum { font-size: 17px; font-weight: 800; color: var(--mk-text); line-height: 1; }
.egr-stat-pill.sp-success { background: rgba(62,142,94,.07); border-color: rgba(62,142,94,.2); }
.egr-stat-pill.sp-success .snum { color: var(--mk-success); }
.egr-stat-pill.sp-warning { background: rgba(200,138,58,.07); border-color: rgba(200,138,58,.22); }
.egr-stat-pill.sp-warning .snum { color: var(--mk-warning); }

/* ── Bed map ── */
.bed-map-section { margin-bottom: 28px; }
.bed-map-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(88px, 1fr));
  gap: 10px;
  margin-top: 12px;
}
.bed-card {
  border-radius: 10px; border: 1.5px solid #E2E2E2;
  padding: 10px 8px; text-align: center; cursor: pointer;
  transition: all .15s; font-size: 12px;
  background: var(--mk-bg);
}
.bed-card .bed-num { font-size: 15px; font-weight: 800; color: var(--mk-text); display: block; }
.bed-card .bed-dorm { font-size: 10px; color: var(--mk-text-light); margin-top: 1px; }
.bed-card .bed-status { font-size: 10px; font-weight: 600; margin-top: 4px; text-transform: uppercase; letter-spacing: .4px; }

.bed-card.libre       { border-color: rgba(62,142,94,.35); background: rgba(62,142,94,.05); }
.bed-card.libre .bed-status { color: var(--mk-success); }
.bed-card.ocupada     { border-color: rgba(139,26,43,.3); background: rgba(139,26,43,.05); }
.bed-card.ocupada .bed-status { color: var(--mk-primary); }
.bed-card.en_limpieza { border-color: rgba(200,138,58,.35); background: rgba(200,138,58,.06); }
.bed-card.en_limpieza .bed-status { color: var(--mk-warning); }
.bed-card.reservada   { border-color: rgba(13,110,253,.3); background: rgba(13,110,253,.05); }
.bed-card.reservada .bed-status { color: #0d6efd; }

.bed-legend { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 10px; }
.bed-legend-item { display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); }
.bed-legend-dot { width: 10px; height: 10px; border-radius: 50%; }
.dot-libre       { background: var(--mk-success); }
.dot-ocupada     { background: var(--mk-primary); }
.dot-en_limpieza { background: var(--mk-warning); }
.dot-reservada   { background: #0d6efd; }

/* ── Action buttons ── */
.act-row { display: flex; gap: 4px; opacity: 1; justify-content: center; }
.act-btn {
  width: 30px; height: 30px; border-radius: 8px; background: transparent;
  border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
  justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
  transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
}
.act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }

/* ── Tipo badge ── */
.tipo-badge {
  display: inline-block; padding: 2px 9px; border-radius: 20px;
  font-size: 11px; font-weight: 600;
}
.tipo-alta_medica     { background: rgba(62,142,94,.1); color: var(--mk-success); }
.tipo-alta_voluntaria { background: rgba(13,110,253,.1); color: #0d6efd; }
.tipo-transferencia   { background: rgba(200,138,58,.1); color: var(--mk-warning); }
.tipo-defuncion       { background: rgba(108,117,125,.1); color: #6c757d; }
.tipo-desercion       { background: rgba(139,26,43,.1); color: var(--mk-primary); }
.tipo-fuga            { background: rgba(220,53,69,.1); color: #dc3545; }
</style>
@endpush

@section('content')
<div class="container-fluid">

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Header ──────────────────────────────────────────────── --}}
  <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <span class="egr-stat-pill">
        <span class="snum">{{ $totalCamas }}</span> Camas totales
      </span>
      <span class="egr-stat-pill sp-success">
        <span class="snum">{{ $camasLibres }}</span> Libres
      </span>
      <span class="egr-stat-pill sp-warning">
        <span class="snum">{{ $camasOcupadas }}</span> Ocupadas
      </span>
    </div>
    @canWrite
    <a href="{{ route('ADS.Egresos.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
      <i class="fas fa-sign-out-alt"></i> Registrar Egreso
    </a>
    @endcanWrite
  </div>

  {{-- Mapa de Camas ───────────────────────────────────────── --}}
  <div class="bed-map-section">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h6 class="fw-bold mb-0" style="font-size:13px;">Mapa de Camas</h6>
      <div class="bed-legend">
        <span class="bed-legend-item"><span class="bed-legend-dot dot-libre"></span> Libre</span>
        <span class="bed-legend-item"><span class="bed-legend-dot dot-ocupada"></span> Ocupada</span>
        <span class="bed-legend-item"><span class="bed-legend-dot dot-en_limpieza"></span> En limpieza</span>
        <span class="bed-legend-item"><span class="bed-legend-dot dot-reservada"></span> Reservada</span>
      </div>
    </div>

    @if($camas->isEmpty())
      <p class="text-muted small">No hay camas registradas. Agréguelas desde la base de datos.</p>
    @else
      <div class="bed-map-grid">
        @foreach($camas as $cama)
          <div class="bed-card {{ $cama->estado }}"
               data-cama="{{ $cama->id_cama }}"
               data-estado="{{ $cama->estado }}"
               title="Cambiar estado — {{ $cama->clave_dormitorio }} cama {{ $cama->numero ?? $cama->id_cama }}">
            <span class="bed-num">{{ $cama->numero ?? $cama->id_cama }}</span>
            <span class="bed-dorm">{{ $cama->clave_dormitorio }}</span>
            <span class="bed-status">{{ str_replace('_', ' ', $cama->estado) }}</span>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Lista de egresos ────────────────────────────────────── --}}
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h6 class="fw-bold mb-0" style="font-size:13px;">Egresos Recientes</h6>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:13px;">
      <thead>
        <tr>
          <th style="width:90px">Fecha</th>
          <th>Paciente</th>
          <th>Folio</th>
          <th>Tipo de Egreso</th>
          <th>Registrado por</th>
          <th style="width:70px;text-align:center;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($egresos as $egreso)
          <tr>
            <td>{{ $egreso->fecha_egreso->format('d/m/Y') }}</td>
            <td>{{ $egreso->patient->full_name }}</td>
            <td><span style="font-family:monospace;font-size:11px;">{{ $egreso->patient->folio }}</span></td>
            <td>
              <span class="tipo-badge tipo-{{ $egreso->tipo_egreso }}">
                {{ $egreso->tipo_label }}
              </span>
            </td>
            <td>{{ $egreso->egresadoPor?->name ?? '—' }}</td>
            <td class="text-center">
              <div class="act-row">
                <a href="{{ route('ADS.Egresos.show', $egreso) }}" class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4" style="font-size:13px;">
              No hay egresos registrados.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $egresos->links() }}

</div>

{{-- Modal cambio de estado de cama ──────────────────────── --}}
<div class="modal fade" id="camaEstadoModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0">Estado de la cama</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted small mb-3" id="camaModalSubtitle"></p>
        <div class="d-grid gap-2">
          <button class="btn btn-outline-success btn-sm cama-estado-btn" data-estado="libre">Libre</button>
          <button class="btn btn-outline-danger btn-sm cama-estado-btn" data-estado="ocupada">Ocupada</button>
          <button class="btn btn-outline-warning btn-sm cama-estado-btn" data-estado="en_limpieza">En limpieza</button>
          <button class="btn btn-outline-primary btn-sm cama-estado-btn" data-estado="reservada">Reservada</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  let activeCamaId = null;
  let activeCamaCard = null;

  document.querySelectorAll('.bed-card').forEach(card => {
    card.addEventListener('click', () => {
      activeCamaId   = card.dataset.cama;
      activeCamaCard = card;
      const dorm = card.querySelector('.bed-dorm').textContent;
      const num  = card.querySelector('.bed-num').textContent;
      document.getElementById('camaModalSubtitle').textContent = `${dorm} — Cama ${num}`;
      new bootstrap.Modal(document.getElementById('camaEstadoModal')).show();
    });
  });

  document.querySelectorAll('.cama-estado-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const estado = btn.dataset.estado;
      try {
        const resp = await fetch(`/ADS/Egresos/camas/${activeCamaId}/estado`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify({ estado }),
        });
        if (!resp.ok) throw new Error('Error al actualizar');

        // Update card visually
        const estados = ['libre', 'ocupada', 'en_limpieza', 'reservada'];
        estados.forEach(e => activeCamaCard.classList.remove(e));
        activeCamaCard.classList.add(estado);
        activeCamaCard.querySelector('.bed-status').textContent = estado.replace('_', ' ');
        activeCamaCard.dataset.estado = estado;

        bootstrap.Modal.getInstance(document.getElementById('camaEstadoModal')).hide();
      } catch (e) {
        alert('No se pudo actualizar el estado de la cama.');
      }
    });
  });
})();
</script>
@endpush
