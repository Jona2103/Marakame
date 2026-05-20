@extends('layouts.clinical')
@section('title', 'Historias Clínicas')
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Historias Clínicas</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Historias Clínicas</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.HistoriaClinica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva historia clínica
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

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
          <thead>
            <tr>
              <th>Fecha</th>
              <th>Paciente</th>
              <th>Admisión</th>
              <th>Diagnóstico principal</th>
              <th>Médico</th>
              <th style="width:110px;text-align:center;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($historias as $hc)
            @php $dx = $hc->diagnosticos_array[0] ?? null; @endphp
            <tr class="vf-data-row"
                data-fecha="{{ $hc->fecha->format('Y-m-d') }}"
                x-show="visible('{{ $hc->fecha->format('Y-m-d') }}')">
              <td>{{ $hc->fecha->format('d/m/Y') }}</td>
              <td>
                <a href="{{ route('ADS.Pacientes.show', $hc->patient) }}"
                   style="color:var(--mk-primary);text-decoration:none;">
                  {{ $hc->patient->full_name }}
                </a>
              </td>
              <td>
                @if($hc->admission_id)
                  <span style="font-size:12px;">
                    {{ $hc->admission?->admission_date?->format('d/m/Y') ?? '#'.$hc->admission_id }}
                  </span>
                @else
                  <span class="text-muted" style="font-size:12px;">—</span>
                @endif
              </td>
              <td class="text-truncate" style="max-width:220px;">
                @if($dx)
                  <span style="font-size:12px;background:var(--mk-light);color:var(--mk-primary);padding:2px 8px;border-radius:10px;">
                    {{ $dx['codigo'] ?? '' }}
                  </span>
                  {{ Str::limit($dx['descripcion'] ?? '', 40) }}
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>{{ $hc->medico->name ?? '—' }}</td>
              <td>
                <div class="act-row">
                  <a href="{{ route('MED.HistoriaClinica.show', $hc) }}"
                     class="act-btn" title="Ver historia clínica"><i class="fas fa-eye"></i></a>
                  @canWrite
                  <a href="{{ route('MED.HistoriaClinica.edit', $hc) }}"
                     class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
                  @endcanWrite
                  <a href="{{ route('MED.HistoriaClinica.pdf', $hc) }}" target="_blank"
                     class="act-btn ab-pdf" title="Descargar PDF"><i class="fas fa-file-pdf"></i></a>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">Sin historias clínicas registradas.</td>
            </tr>
            @endforelse

            @if($historias->isNotEmpty())
            <tr x-show="visibleCount === 0" x-cloak>
              <td colspan="6" class="text-center py-4 text-muted" style="font-size:13px;">Sin historias clínicas para el período seleccionado.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-center mt-4">
    {{ $historias->withQueryString()->links() }}
  </div>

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

  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
  tr:hover .act-row { opacity: 1; }
  .act-btn { width: 30px; height: 30px; border-radius: 8px; background: transparent; border: 1px solid #E2E2E2; display: inline-flex; align-items: center; justify-content: center; color: var(--mk-text-secondary); cursor: pointer; transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0; }
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
  .act-btn.ab-pdf:hover  { border-color: #dc3545; color: #dc3545; background: rgba(220,53,69,.05); }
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
        visibleCount: {{ $historias->count() }},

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
