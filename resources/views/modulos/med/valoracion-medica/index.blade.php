@extends('layouts.clinical')
@section('title', 'Valoraciones Médicas')
@section('page-title', 'Valoraciones Médicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Valoraciones Médicas</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Valoraciones Médicas</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.ValoracionMedica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva valoración
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- Alpine envuelve filtro + tabla para estado compartido --}}
<div x-data="filtroValoraciones()" x-init="init()">

  <div class="content-card">

    {{-- ── Barra de filtros ──────────────────────────────── --}}
    <div class="vf-filter-bar">

      <span class="vf-filter-label">Período</span>

      <div class="vf-pills" role="group" aria-label="Filtro por período">
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'todos' }" @click="modo = 'todos'">Todos</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'hoy' }"   @click="modo = 'hoy'">Hoy</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'dia' }"   @click="modo = 'dia'">Día</button>
        <button type="button" class="vf-pill" :class="{ 'vf-pill--active': modo === 'rango' }" @click="modo = 'rango'">Rango</button>
      </div>

      <div class="vf-divider" x-show="modo === 'dia' || modo === 'rango'" x-cloak></div>

      {{-- Día específico --}}
      <div x-show="modo === 'dia'" x-cloak class="vf-inputs-row">
        <input type="date" x-model="fecha" class="vf-date-input" :max="hoy">
      </div>

      {{-- Rango --}}
      <div x-show="modo === 'rango'" x-cloak class="vf-inputs-row">
        <input type="date" x-model="desde" class="vf-date-input" :max="hoy">
        <span class="vf-range-dash">—</span>
        <input type="date" x-model="hasta" class="vf-date-input" :min="desde" :max="hoy">
      </div>

      {{-- Chip limpiar --}}
      <template x-if="modo !== 'todos'">
        <button type="button" @click="modo = 'todos'; fecha = ''; desde = ''; hasta = ''" class="vf-clear-chip">
          <svg width="9" height="9" viewBox="0 0 9 9" fill="none" aria-hidden="true">
            <path d="M1 1l7 7M8 1L1 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          Limpiar filtro
        </button>
      </template>

      {{-- Contador de resultados --}}
      <span class="vf-count" x-show="modo !== 'todos' || filtroApto !== 'todos'" x-cloak>
        <span x-text="visibleCount"></span> resultado<span x-show="visibleCount !== 1">s</span>
      </span>

      {{-- ── Filtro Apto (derecha) ──────────────────────────── --}}
      <div class="vf-apto-group">
        <span class="vf-filter-label">Aptitud</span>
        <div class="vf-pills" role="group" aria-label="Filtro por aptitud">
          <button type="button" class="vf-pill" :class="{ 'vf-pill--active': filtroApto === 'todos' }"      @click="filtroApto = 'todos'">Todos</button>
          <button type="button" class="vf-pill vf-pill--success" :class="{ 'vf-pill--active': filtroApto === 'apto' }"       @click="filtroApto = 'apto'">
            <i class="fas fa-check" style="font-size:10px;"></i> Apto
          </button>
          <button type="button" class="vf-pill vf-pill--danger"  :class="{ 'vf-pill--active': filtroApto === 'no_apto' }"    @click="filtroApto = 'no_apto'">
            <i class="fas fa-times" style="font-size:10px;"></i> No apto
          </button>
          <button type="button" class="vf-pill" :class="{ 'vf-pill--active': filtroApto === 'pendiente' }"  @click="filtroApto = 'pendiente'">Pendiente</button>
        </div>
      </div>

    </div>

    {{-- ── Tabla ─────────────────────────────────────────── --}}
    <div class="card-body p-0">
      <div class="table-container">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>Fecha</th>
              <th>Paciente</th>
              <th>Tipo</th>
              <th>T.A.</th>
              <th>F.C.</th>
              <th>Temp.</th>
              <th>Diagnóstico</th>
              <th>Apto</th>
              <th>Médico</th>
              <th style="width:70px;text-align:center;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($valoraciones as $val)
            @php
              $aptoVal = is_null($val->apto) ? 'pendiente' : ($val->apto ? 'apto' : 'no_apto');
            @endphp
            <tr class="vf-data-row"
                data-fecha="{{ $val->fecha_hora->format('Y-m-d') }}"
                x-show="visible('{{ $val->fecha_hora->format('Y-m-d') }}', '{{ $aptoVal }}')">
              <td>{{ $val->fecha_hora->format('d/m/Y H:i') }}</td>
              <td>
                @if($val->patient)
                <a href="{{ route('ADS.Pacientes.show', $val->patient) }}"
                   style="color:var(--mk-primary);text-decoration:none;">
                  {{ $val->patient->full_name }}
                </a>
                @else<span class="text-muted">—</span>@endif
              </td>
              <td>
                <span class="badge" style="background:{{ $val->tipo_valoracion === 'presencial' ? 'var(--mk-light)' : '#f0f4ff' }};color:{{ $val->tipo_valoracion === 'presencial' ? 'var(--mk-primary)' : '#3b5bdb' }};font-size:11px;border-radius:12px;padding:3px 10px;">
                  {{ ucfirst($val->tipo_valoracion) }}
                </span>
              </td>
              <td>{{ $val->ta_sistolica && $val->ta_diastolica ? "{$val->ta_sistolica}/{$val->ta_diastolica}" : '—' }}</td>
              <td>{{ $val->frecuencia_cardiaca ? $val->frecuencia_cardiaca.' bpm' : '—' }}</td>
              <td>{{ $val->temperatura ? $val->temperatura.'°C' : '—' }}</td>
              <td class="text-truncate" style="max-width:160px;" title="{{ $val->diagnostico }}">
                {{ Str::limit($val->diagnostico, 40) ?: '—' }}
              </td>
              <td>
                @if(is_null($val->apto))
                  <span class="text-muted" style="font-size:12px;">Pendiente</span>
                @elseif($val->apto)
                  <i class="fas fa-check-circle text-success"></i>
                @else
                  <i class="fas fa-times-circle text-danger"></i>
                @endif
              </td>
              <td>{{ $val->medico->name ?? '—' }}</td>
              <td>
                <div class="act-row">
                  <a href="{{ route('MED.ValoracionMedica.show', $val) }}"
                     class="act-btn" title="Ver valoración"><i class="fas fa-eye"></i></a>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="10" class="text-center py-4 text-muted">Sin valoraciones registradas.</td>
            </tr>
            @endforelse

            {{-- Fila vacía cuando el filtro no devuelve resultados --}}
            @if($valoraciones->isNotEmpty())
            <tr x-show="visibleCount === 0" x-cloak>
              <td colspan="10" class="text-center py-4 text-muted" style="font-size:13px;">
                Sin valoraciones para el período seleccionado.
              </td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>

  </div>{{-- .content-card --}}
</div>{{-- x-data --}}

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
  .vf-apto-group { display:flex; align-items:center; gap:10px; margin-left:auto; }
  .vf-pill--success.vf-pill--active { background:#198754; }
  .vf-pill--success:hover:not(.vf-pill--active) { background:rgba(25,135,84,.07); color:#198754; }
  .vf-pill--danger.vf-pill--active { background:#DC3545; }
  .vf-pill--danger:hover:not(.vf-pill--active) { background:rgba(220,53,69,.07); color:#DC3545; }

  .act-row { display:flex; gap:4px; opacity:.45; transition:opacity .15s; justify-content:center; }
  tr:hover .act-row { opacity:1; }
  .act-btn { width:30px; height:30px; border-radius:8px; background:transparent; border:1px solid #E2E2E2; display:inline-flex; align-items:center; justify-content:center; color:var(--mk-text-secondary); cursor:pointer; transition:all .15s; text-decoration:none; font-size:12px; flex-shrink:0; }
  .act-btn:hover { border-color:var(--mk-primary); color:var(--mk-primary); background:rgba(139,26,43,.05); }
</style>
@endpush

@push('scripts')
<script>
function filtroValoraciones() {
    return {
        modo: 'todos',
        fecha: '',
        desde: '',
        hasta: '',
        filtroApto: 'todos',
        hoy: new Date().toISOString().slice(0, 10),
        visibleCount: {{ $valoraciones->count() }},

        init() {
            ['modo', 'fecha', 'desde', 'hasta', 'filtroApto'].forEach(
                k => this.$watch(k, () => this.recalcular())
            );
        },

        visible(fechaFila, aptoFila) {
            let pasaFecha;
            switch (this.modo) {
                case 'hoy':   pasaFecha = fechaFila === this.hoy; break;
                case 'dia':   pasaFecha = this.fecha ? fechaFila === this.fecha : true; break;
                case 'rango':
                    pasaFecha = (!this.desde || !this.hasta)
                        ? true
                        : fechaFila >= this.desde && fechaFila <= this.hasta;
                    break;
                default: pasaFecha = true;
            }
            const pasaApto = this.filtroApto === 'todos' || aptoFila === this.filtroApto;
            return pasaFecha && pasaApto;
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
