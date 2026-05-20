@extends('layouts.clinical')
@section('title', 'Signos Vitales')
@section('page-title', 'Monitor de Signos Vitales')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Monitor de Signos Vitales</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Signos Vitales</li></ol></nav>
    </div>
    @canWrite
    <a href="{{ route('MED.SignosVitales.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Registrar</a>
    @endcanWrite
  </div>
</div>

<div x-data="filtroFechas()" x-init="init()">

  <div class="content-card">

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
          <thead><tr><th>Fecha</th><th>Paciente</th><th>Temp</th><th>PA</th><th>FC</th><th>FR</th><th>SpO2</th><th>Peso</th><th>Glucosa</th><th>Alerta</th><th>Registró</th></tr></thead>
          <tbody>
            @forelse($vitalSigns as $vs)
            <tr class="vf-data-row {{ $vs->is_alert_triggered ? 'table-danger' : '' }}"
                data-fecha="{{ $vs->recorded_at->format('Y-m-d') }}"
                x-show="visible('{{ $vs->recorded_at->format('Y-m-d') }}')">
              <td>{{ $vs->recorded_at->format('d/m H:i') }}</td>
              <td>@if($vs->patient)<a href="{{ route('ADS.Pacientes.show', $vs->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $vs->patient->full_name }}</a>@else<span class="text-muted">—</span>@endif</td>
              <td>{{ $vs->temperature }}°C</td>
              <td>{{ $vs->blood_pressure ?? '—' }}</td>
              <td>{{ $vs->heart_rate }} bpm</td>
              <td>{{ $vs->respiratory_rate }} rpm</td>
              <td>{{ $vs->oxygen_saturation }}%</td>
              <td>{{ $vs->weight }} kg</td>
              <td>{{ $vs->glucose_level }} mg/dL</td>
              <td>@if($vs->is_alert_triggered)<i class="fas fa-triangle-exclamation text-danger"></i>@else<i class="fas fa-check text-success"></i>@endif</td>
              <td>{{ $vs->recordedBy->name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="11" class="text-center py-4 text-muted">Sin registros.</td></tr>
            @endforelse

            @if($vitalSigns->isNotEmpty())
            <tr x-show="visibleCount === 0" x-cloak>
              <td colspan="11" class="text-center py-4 text-muted" style="font-size:13px;">Sin registros para el período seleccionado.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-center mt-4">{{ $vitalSigns->withQueryString()->links() }}</div>

</div>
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
</style>
@endpush

@push('scripts')
<script>
function filtroFechas() {
    return {
        modo: 'todos',
        fecha: '',
        desde: '',
        hasta: '',
        hoy: new Date().toISOString().slice(0, 10),
        visibleCount: {{ $vitalSigns->count() }},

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
