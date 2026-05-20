@extends('layouts.clinical')
@section('title', 'Planes de Tratamiento')
@section('page-title', 'Planes de Tratamiento')

@push('styles')
<style>
[x-cloak] { display: none !important; }
.tbl-toolbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid #F0F0F0; }
.tbl-search-wrap { position:relative; }
.tbl-search-wrap i { position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--mk-text-secondary);font-size:12px;pointer-events:none; }
.tbl-search { border:1px solid #E5E7EB;border-radius:10px;padding:7px 14px 7px 34px;font-size:13px;color:var(--mk-text);outline:none;transition:border-color .15s;background:#FAFAFA;width:260px; }
.tbl-search:focus { border-color:var(--mk-primary);background:#fff; }
.tbl-filters { display:flex;gap:8px;align-items:center;flex-wrap:wrap; }
.tbl-select { border:1px solid #E5E7EB;border-radius:10px;padding:7px 32px 7px 12px;font-size:13px;color:var(--mk-text);background:#FAFAFA;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center; }
.tbl-check-label { display:flex;align-items:center;gap:6px;font-size:13px;color:var(--mk-text);cursor:pointer;white-space:nowrap; }
.tbl-btn-filtrar { background:var(--mk-primary);color:#fff;border:none;border-radius:10px;padding:7px 18px;font-size:13px;font-weight:600;cursor:pointer;transition:background .15s; }
.tbl-btn-filtrar:hover { background:var(--mk-primary-dark); }
.tbl-act { display:flex;gap:4px;justify-content:flex-end;opacity:.45;transition:opacity .15s; }
tr:hover .tbl-act { opacity:1; }
.tbl-btn { width:32px;height:32px;border-radius:8px;background:transparent;border:1px solid #E5E7EB;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);font-size:12px;text-decoration:none;cursor:pointer;transition:all .15s;flex-shrink:0; }
.tbl-btn:hover         { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.06); }
.tbl-btn.tb-edit:hover { border-color:#6c757d;color:#6c757d;background:rgba(108,117,125,.06); }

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

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Planes de Tratamiento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Planes</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('CLI.Planes.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Plan
    </a>
    @endcanWrite
  </div>
</div>

<div x-data="filtroFechas()" x-init="init()" class="content-card animate-in">

  {{-- Toolbar: búsqueda + filtro estado (servidor) --}}
  <form method="GET">
    <div class="tbl-toolbar">
      <div class="tbl-search-wrap">
        <i class="fas fa-search"></i>
        <input type="text" class="tbl-search" id="tblSearch" placeholder="Buscar por paciente o creador...">
      </div>
      <div class="tbl-filters">
        <select name="status" class="tbl-select">
          <option value="">Todos los estados</option>
          <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Activos</option>
          <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Borrador</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completados</option>
        </select>
        <label class="tbl-check-label">
          <input type="checkbox" name="needs_review" value="1" {{ request('needs_review') ? 'checked' : '' }}
                 style="accent-color:var(--mk-primary);">
          Requiere revisión
        </label>
        <button type="submit" class="tbl-btn-filtrar">Filtrar</button>
      </div>
    </div>
  </form>

  {{-- Barra de filtros de fecha --}}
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
            <th>PACIENTE</th>
            <th>FECHA PLAN</th>
            <th>ESTANCIA EST.</th>
            <th>CREADO POR</th>
            <th>APROBADO POR</th>
            <th>REVISIÓN</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody id="tablaBody">
          @forelse($plans as $plan)
          @php
            $search = strtolower(
              ($plan->patient?->full_name ?? '') . ' ' .
              ($plan->createdBy?->name ?? '') . ' ' .
              ($plan->approvedBy?->name ?? '')
            );
          @endphp
          <tr class="vf-data-row"
              data-search="{{ $search }}"
              data-fecha="{{ $plan->plan_date->format('Y-m-d') }}"
              x-show="visible('{{ $plan->plan_date->format('Y-m-d') }}')">
            <td>
              @if($plan->patient)
                <a href="{{ route('ADS.Pacientes.show', $plan->patient) }}"
                   style="color:var(--mk-text);text-decoration:none;font-size:13px;font-weight:600;">
                  {{ $plan->patient->full_name }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td style="font-size:13px;">{{ $plan->plan_date->format('d/m/Y') }}</td>
            <td style="font-size:13px;">{{ $plan->estimated_stay_days ?? '—' }} días</td>
            <td style="font-size:13px;">{{ $plan->createdBy->name ?? '—' }}</td>
            <td style="font-size:13px;">{{ $plan->approvedBy->name ?? '— Pendiente' }}</td>
            <td>
              @if($plan->needs_review)
                <span class="badge bg-warning text-dark" style="font-size:11px;">
                  <i class="fas fa-clock me-1"></i>Revisar
                </span>
              @else
                <span style="font-size:13px;color:var(--mk-text-secondary);">
                  {{ $plan->next_review_date?->format('d/m') ?? '—' }}
                </span>
              @endif
            </td>
            <td>
              @switch($plan->status)
                @case('active')    <span class="badge badge-status badge-active">Activo</span>      @break
                @case('draft')     <span class="badge badge-status badge-pending">Borrador</span>   @break
                @default           <span class="badge badge-status badge-discharged">{{ ucfirst($plan->status) }}</span>
              @endswitch
            </td>
            <td>
              <div class="tbl-act">
                <a href="{{ route('CLI.Planes.show', $plan) }}"
                   class="tbl-btn"
                   data-bs-toggle="tooltip" data-bs-placement="top" title="Ver plan">
                  <i class="fas fa-eye"></i>
                </a>
                @canWrite
                <a href="{{ route('CLI.Planes.edit', $plan) }}"
                   class="tbl-btn tb-edit"
                   data-bs-toggle="tooltip" data-bs-placement="top" title="Editar plan">
                  <i class="fas fa-pen"></i>
                </a>
                @endcanWrite
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-file-medical d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              Sin planes registrados.
            </td>
          </tr>
          @endforelse

          @if($plans->isNotEmpty())
          <tr x-show="visibleCount === 0" x-cloak>
            <td colspan="8" class="text-center py-4 text-muted" style="font-size:13px;">Sin planes para el período seleccionado.</td>
          </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>

  @if($plans->hasPages())
  <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid #F0F0F0;">
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:.3px;">
      MOSTRANDO {{ $plans->firstItem() }}–{{ $plans->lastItem() }} DE {{ $plans->total() }}
    </span>
    {{ $plans->withQueryString()->links() }}
  </div>
  @endif

</div>

@endsection

@push('scripts')
<script>
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

  document.getElementById('tblSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tablaBody tr[data-search]').forEach(tr => {
      tr.style.display = !q || tr.dataset.search.includes(q) ? '' : 'none';
    });
  });

function filtroFechas() {
    return {
        modo: 'todos',
        fecha: '',
        desde: '',
        hasta: '',
        hoy: new Date().toISOString().slice(0, 10),
        visibleCount: {{ $plans->count() }},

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
