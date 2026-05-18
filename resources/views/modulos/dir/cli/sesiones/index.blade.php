@extends('layouts.clinical')
@section('title', 'Sesiones de Terapia')
@section('page-title', 'Sesiones de Terapia')

@push('styles')
<style>
.tbl-toolbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid #F0F0F0; }
.tbl-search-wrap { position:relative; }
.tbl-search-wrap i { position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--mk-text-secondary);font-size:12px;pointer-events:none; }
.tbl-search { border:1px solid #E5E7EB;border-radius:10px;padding:7px 14px 7px 34px;font-size:13px;color:var(--mk-text);outline:none;transition:border-color .15s;background:#FAFAFA;width:260px; }
.tbl-search:focus { border-color:var(--mk-primary);background:#fff; }
.tbl-filters { display:flex;gap:8px;align-items:center; }
.tbl-select { border:1px solid #E5E7EB;border-radius:10px;padding:7px 32px 7px 12px;font-size:13px;color:var(--mk-text);background:#FAFAFA;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center; }
.tbl-btn-filtrar { background:var(--mk-primary);color:#fff;border:none;border-radius:10px;padding:7px 18px;font-size:13px;font-weight:600;cursor:pointer;transition:background .15s; }
.tbl-btn-filtrar:hover { background:var(--mk-primary-dark); }
.tbl-act { display:flex;gap:4px;justify-content:flex-end;opacity:.45;transition:opacity .15s; }
tr:hover .tbl-act { opacity:1; }
.tbl-btn { width:32px;height:32px;border-radius:8px;background:transparent;border:1px solid #E5E7EB;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);font-size:12px;text-decoration:none;cursor:pointer;transition:all .15s;flex-shrink:0; }
.tbl-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.06); }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Sesiones de Terapia</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Sesiones</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<div class="content-card animate-in">

  <form method="GET">
    <div class="tbl-toolbar">
      <div class="tbl-search-wrap">
        <i class="fas fa-search"></i>
        <input type="text" class="tbl-search" id="tblSearch" placeholder="Buscar por paciente o terapeuta...">
      </div>
      <div class="tbl-filters">
        <select name="status" class="tbl-select">
          <option value="">Todos los estados</option>
          <option value="scheduled"  {{ request('status') === 'scheduled'  ? 'selected' : '' }}>Programadas</option>
          <option value="completed"  {{ request('status') === 'completed'  ? 'selected' : '' }}>Completadas</option>
          <option value="cancelled"  {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Canceladas</option>
        </select>
        <button type="submit" class="tbl-btn-filtrar">Filtrar</button>
        <a href="{{ route('DIR.Sesiones.index', ['today' => 1]) }}"
           style="background:transparent;border:1px solid #E5E7EB;border-radius:10px;padding:7px 14px;font-size:13px;color:var(--mk-text-secondary);text-decoration:none;font-weight:500;transition:all .15s;"
           onmouseover="this.style.borderColor='var(--mk-primary)';this.style.color='var(--mk-primary)'"
           onmouseout="this.style.borderColor='#E5E7EB';this.style.color='var(--mk-text-secondary)'">
          <i class="fas fa-calendar-day me-1"></i>Hoy
        </a>
      </div>
    </div>
  </form>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Fecha / Hora</th>
            <th>Paciente</th>
            <th>Tipo</th>
            <th>Terapeuta</th>
            <th>Duración</th>
            <th>Estado</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody id="tablaBody">
          @forelse($sessions as $s)
          @php
            $search = strtolower(
              ($s->patient?->full_name ?? '') . ' ' .
              ($s->therapist?->name ?? '') . ' ' .
              $s->session_type
            );
          @endphp
          <tr data-search="{{ $search }}">
            <td style="font-size:13px;font-weight:600;color:var(--mk-primary);">
              {{ $s->session_date->format('d/m/Y') }}
              <div style="font-size:11px;color:var(--mk-text-secondary);font-weight:400;">{{ $s->session_date->format('H:i') }}</div>
            </td>
            <td>
              @if($s->patient)
                <a href="{{ route('DIR.Pacientes.show', $s->patient) }}"
                   style="color:var(--mk-text);text-decoration:none;font-size:13px;font-weight:600;">
                  {{ $s->patient->full_name }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td style="font-size:13px;">{{ ucfirst($s->session_type) }}</td>
            <td style="font-size:13px;">{{ $s->therapist->name ?? '—' }}</td>
            <td style="font-size:13px;">{{ $s->duration_minutes }} min</td>
            <td>
              @switch($s->status)
                @case('completed') <span class="badge badge-status badge-active">Completada</span>    @break
                @case('scheduled') <span class="badge badge-status badge-pending">Programada</span>   @break
                @case('cancelled') <span class="badge badge-status badge-discharged">Cancelada</span> @break
                @default           <span class="badge badge-status badge-critical">{{ ucfirst($s->status) }}</span>
              @endswitch
            </td>
            <td>
              <div class="tbl-act">
                <a href="{{ route('DIR.Sesiones.show', $s) }}"
                   class="tbl-btn" title="Ver sesión">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-calendar-times d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              Sin sesiones registradas.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($sessions->hasPages())
  <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid #F0F0F0;">
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:.3px;">
      Mostrando {{ $sessions->firstItem() }}–{{ $sessions->lastItem() }} de {{ $sessions->total() }}
    </span>
    {{ $sessions->withQueryString()->links() }}
  </div>
  @endif

</div>

@endsection

@push('scripts')
<script>
  document.getElementById('tblSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tablaBody tr[data-search]').forEach(tr => {
      tr.style.display = !q || tr.dataset.search.includes(q) ? '' : 'none';
    });
  });
</script>
@endpush
