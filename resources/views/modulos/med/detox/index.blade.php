@extends('layouts.clinical')
@section('title', 'Protocolo de Desintoxicación')
@section('page-title', 'Departamento Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Protocolos de Desintoxicación</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}">Médico</a></li>
          <li class="breadcrumb-item active">Desintoxicación</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.Detox.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Iniciar protocolo
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- ── Activos (sin filtro de fecha: son pacientes actuales) ── --}}
<div class="content-card mb-4">
  <div class="mk-section-header"><span class="mk-dot"></span>Pacientes en Dtox ahora</div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Paciente</th>
            <th>Unidad / Cama</th>
            <th>Inicio</th>
            <th>Horas</th>
            <th>Sustancias</th>
            <th>Nicotina</th>
            <th style="width:80px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($protocolos as $p)
          @php
            $horas = $p->horas_transcurridas;
            $cls   = $horas >= 24 ? 'text-success fw-bold' : ($horas >= 18 ? 'text-warning fw-semibold' : '');
          @endphp
          <tr>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $p->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;font-weight:500;">
                {{ $p->patient->full_name }}
              </a>
              <div style="font-size:11px;color:#888;">Folio: {{ $p->patient->folio }}</div>
            </td>
            <td>
              <span class="unidad-badge">{{ \App\Models\ProtocoloDesintoxicacion::UNIDADES[$p->unidad] }}</span>
              @if($p->cama)<div style="font-size:11px;color:#888;">Cama: {{ $p->cama }}</div>@endif
            </td>
            <td style="font-size:12px;">
              {{ $p->inicio_detox->format('d/m/Y') }}<br>
              <span class="text-muted">{{ $p->inicio_detox->format('H:i') }}</span>
            </td>
            <td class="{{ $cls }}">
              {{ number_format($horas, 1) }} h
              @if($horas >= 24)
                <i class="fas fa-check-circle text-success ms-1" title="Supera 24 horas"></i>
              @endif
            </td>
            <td style="font-size:11px;max-width:160px;">
              {{ $p->sustancias_texto }}
            </td>
            <td class="text-center">
              @if($p->nicotina_contrato)
                <i class="fas fa-file-signature text-success" title="Contrato firmado"></i>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.Detox.show', $p) }}" class="act-btn" title="Ver protocolo">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">
              <i class="fas fa-bed me-2"></i>No hay pacientes activos en Dtox.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ── Recientes completados (con filtro de fecha) ──────────── --}}
@if($completados->isNotEmpty())
<div x-data="filtroDetoxCompletados()" x-init="init()">

  <div class="content-card">
    <div class="mk-section-header"><span class="mk-dot"></span>Protocolos recientes cerrados</div>

    {{-- ── Barra de filtros ──────────────────────────────── --}}
    <div class="vf-filter-bar">
      <span class="vf-filter-label">Período</span>
      <div class="vf-pills" role="group">
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'todos' }" @click="modo = 'todos'">Todos</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'hoy' }"   @click="modo = 'hoy'">Hoy</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'dia' }"   @click="modo = 'dia'">Día</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'rango' }" @click="modo = 'rango'">Rango</button>
      </div>
      <div class="vf-divider" x-show="modo === 'dia' || modo === 'rango'" x-cloak></div>
      <div x-show="modo === 'dia'" x-cloak class="vf-inputs-row">
        <input type="date" x-model="fecha" class="vf-date-input" :max="hoy">
      </div>
      <div x-show="modo === 'rango'" x-cloak class="vf-inputs-row">
        <input type="date" x-model="desde" class="vf-date-input" :max="hoy">
        <span class="vf-range-dash">—</span>
        <input type="date" x-model="hasta" class="vf-date-input" :min="desde" :max="hoy">
      </div>
      <template x-if="modo !== 'todos'">
        <button type="button" @click="modo = 'todos'; fecha = ''; desde = ''; hasta = ''" class="vf-clear-chip">
          <svg width="9" height="9" viewBox="0 0 9 9" fill="none" aria-hidden="true"><path d="M1 1l7 7M8 1L1 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
          Limpiar filtro
        </button>
      </template>
      <span class="vf-count" x-show="modo !== 'todos'" x-cloak>
        <span x-text="visibleCount"></span> resultado<span x-show="visibleCount !== 1">s</span>
      </span>
    </div>

    <div class="card-body p-0">
      <div class="table-container">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>Paciente</th>
              <th>Inicio</th>
              <th>Cierre</th>
              <th>Horas</th>
              <th>Estado</th>
              <th style="width:80px;text-align:center;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach($completados as $p)
            <tr class="vf-data-row"
                data-fecha="{{ $p->inicio_detox->format('Y-m-d') }}"
                x-show="visible('{{ $p->inicio_detox->format('Y-m-d') }}')">
              <td>
                <a href="{{ route('ADS.Pacientes.show', $p->patient) }}"
                   style="color:var(--mk-primary);text-decoration:none;">
                  {{ $p->patient->full_name }}
                </a>
              </td>
              <td style="font-size:12px;">{{ $p->inicio_detox->format('d/m/Y H:i') }}</td>
              <td style="font-size:12px;">{{ $p->fin_detox?->format('d/m/Y H:i') ?? '—' }}</td>
              <td>{{ number_format($p->horas_transcurridas, 1) }} h</td>
              <td>
                <span class="estado-badge estado-{{ $p->estado }}">{{ $p->etiqueta_estado }}</span>
              </td>
              <td>
                <div class="act-row">
                  <a href="{{ route('MED.Detox.show', $p) }}" class="act-btn" title="Ver protocolo">
                    <i class="fas fa-eye"></i>
                  </a>
                </div>
              </td>
            </tr>
            @endforeach
            <tr x-show="visibleCount === 0" x-cloak>
              <td colspan="6" class="text-center py-4 text-muted" style="font-size:13px;">Sin protocolos para el período seleccionado.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endif

@endsection

@push('styles')
<style>
  [x-cloak] { display: none !important; }
  .vf-filter-bar { display:flex; flex-wrap:wrap; align-items:center; gap:10px; padding:14px 20px; border-bottom:1px solid #F0F0F0; }
  .vf-filter-label { font-size:12px; font-weight:600; color:#6C757D; letter-spacing:.2px; white-space:nowrap; }
  .vf-pills { display:flex; border:1.5px solid #DEE2E6; border-radius:8px; overflow:hidden; }
  .vf-pill { background:transparent; border:none; border-right:1.5px solid #DEE2E6; padding:5px 14px; font-size:13px; font-weight:500; color:#6C757D; cursor:pointer; line-height:1.5; transition:background .18s,color .18s; white-space:nowrap; }
  .vf-pill:last-child { border-right:none; }
  .vf-pill:hover:not(.vf-pill--active) { background:rgba(139,26,43,.05); color:#8B1A2B; }
  .vf-pill--active { background:#8B1A2B; color:#fff; font-weight:600; }
  .vf-divider { width:1px; height:22px; background:#DEE2E6; flex-shrink:0; }
  .vf-inputs-row { display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
  .vf-date-input { border:1.5px solid #DEE2E6; border-radius:8px; padding:5px 10px; font-size:13px; color:#212529; background:#fff; outline:none; transition:border-color .2s,box-shadow .2s; cursor:pointer; }
  .vf-date-input:focus { border-color:#8B1A2B; box-shadow:0 0 0 3px rgba(139,26,43,.12); }
  .vf-range-dash { color:#ADB5BD; font-size:13px; font-weight:500; user-select:none; }
  .vf-clear-chip { display:inline-flex; align-items:center; gap:5px; background:transparent; border:1.5px solid #DEE2E6; border-radius:20px; color:#6C757D; font-size:12px; font-weight:500; padding:4px 12px; cursor:pointer; line-height:1.5; transition:border-color .18s,color .18s,background .18s; white-space:nowrap; }
  .vf-clear-chip:hover { border-color:#8B1A2B; color:#8B1A2B; background:rgba(139,26,43,.04); }
  .vf-count { font-size:12px; font-weight:500; color:#ADB5BD; margin-left:2px; }

  .mk-section-header { background:var(--mk-primary);color:#fff;padding:0.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-table th, .mk-table td { border:0.5px solid rgba(123,28,46,0.1);padding:7px 10px;vertical-align:middle;font-size:13px; }
  .mk-table thead th { border-bottom:1px solid rgba(123,28,46,0.2); }
  .unidad-badge { display:inline-block;font-size:11px;padding:2px 8px;border-radius:10px;background:var(--mk-light);color:var(--mk-primary);font-weight:500; }
  .estado-badge { display:inline-block;font-size:11px;padding:2px 9px;border-radius:12px;font-weight:600; }
  .estado-completado  { background:#e8f5e9;color:#2e7d32; }
  .estado-complicado  { background:#fce4ec;color:#c62828; }
  .estado-transferido { background:#fff8e1;color:#f57f17; }
  .act-row { display:flex;gap:4px;opacity:.45;transition:opacity .15s;justify-content:center; }
  tr:hover .act-row { opacity:1; }
  .act-btn { width:30px;height:30px;border-radius:8px;background:transparent;border:1px solid #E2E2E2;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);cursor:pointer;transition:all .15s;text-decoration:none;font-size:12px; }
  .act-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.05); }
</style>
@endpush

@push('scripts')
<script>
function filtroDetoxCompletados() {
    return {
        modo: 'todos',
        fecha: '',
        desde: '',
        hasta: '',
        hoy: new Date().toISOString().slice(0, 10),
        visibleCount: {{ $completados->count() }},

        init() {
            ['modo', 'fecha', 'desde', 'hasta'].forEach(k => this.$watch(k, () => this.recalcular()));
        },

        visible(fechaFila) {
            if (this.modo === 'todos') return true;
            if (!fechaFila) return false;
            switch (this.modo) {
                case 'hoy':   return fechaFila === this.hoy;
                case 'dia':   return this.fecha ? fechaFila === this.fecha : true;
                case 'rango': return (!this.desde || !this.hasta) ? true : fechaFila >= this.desde && fechaFila <= this.hasta;
            }
        },

        recalcular() {
            this.$nextTick(() => {
                const filas = this.$el.querySelectorAll('.vf-data-row');
                this.visibleCount = [...filas].filter(f => f.style.display !== 'none').length;
            });
        },
    };
}
</script>
@endpush
