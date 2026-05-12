@extends('layouts.clinical')
@section('title', 'Expedientes Clínicos')
@section('page-title', 'Expedientes Clínicos')

@push('styles')
<style>
.avatar-sm {
  width:38px;height:38px;border-radius:50%;
  background:rgba(var(--mk-primary-rgb),.12);color:var(--mk-primary);
  display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:700;flex-shrink:0;
}
.tbl-toolbar { display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid #F0F0F0; }
.tbl-search-wrap { position:relative; }
.tbl-search-wrap i { position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--mk-text-secondary);font-size:12px;pointer-events:none; }
.tbl-search { border:1px solid #E5E7EB;border-radius:10px;padding:7px 14px 7px 34px;font-size:13px;color:var(--mk-text);outline:none;transition:border-color .15s;background:#FAFAFA;width:260px; }
.tbl-search:focus { border-color:var(--mk-primary);background:#fff; }
.tbl-filters { display:flex;gap:8px;align-items:center; }
.tbl-select { border:1px solid #E5E7EB;border-radius:10px;padding:7px 32px 7px 12px;font-size:13px;color:var(--mk-text);background:#FAFAFA;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center; }
.tbl-act { display:flex;gap:4px;justify-content:flex-end;opacity:.45;transition:opacity .15s; }
tr:hover .tbl-act { opacity:1; }
.tbl-btn { width:32px;height:32px;border-radius:8px;background:transparent;border:1px solid #E5E7EB;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);font-size:12px;text-decoration:none;cursor:pointer;transition:all .15s;flex-shrink:0; }
.tbl-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.06); }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Expedientes Clínicos</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Historial completo de pacientes registrados en el sistema
      </p>
    </div>
    <span style="font-size:13px;color:var(--mk-text-secondary);align-self:center;">
      {{ $expedientes->total() }} expediente(s)
    </span>
  </div>
</div>

<div class="content-card animate-in">

  {{-- Toolbar: búsqueda + filtros --}}
  <div class="tbl-toolbar">
    <div class="tbl-search-wrap">
      <i class="fas fa-search"></i>
      <input type="text" class="tbl-search" id="tblSearch" placeholder="Buscar por nombre o expediente...">
    </div>
    <div class="tbl-filters">
      <select class="tbl-select" id="filtroEstado" onchange="filtrarTabla()">
        <option value="">Todos los estados</option>
        <option value="en_espera">En Espera</option>
        <option value="en_sesion">En Sesión</option>
        <option value="completado">Completado</option>
      </select>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>PACIENTE</th>
            <th>ID EXPEDIENTE</th>
            <th>FECHA APERTURA</th>
            <th>ORIGEN</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody id="tablaBody">
          @forelse($expedientes as $exp)
          @php
            $iniciales = implode('', array_map(
              fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
              array_slice(preg_split('/\s+/', trim($exp->nombre)), 0, 2)
            ));
            $clave = 'EXP-' . strtoupper(substr($exp->id_paciente, 0, 8));
            $search = strtolower($exp->nombre . ' ' . $clave . ' ' . ($exp->ORIGEN ?? ''));
          @endphp
          <tr data-estado="{{ $exp->STATUS_ATENCION }}" data-search="{{ $search }}">
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm">{{ $iniciales ?: 'XX' }}</div>
                <div>
                  <div style="font-weight:600;font-size:13px;">{{ $exp->nombre }}</div>
                  <div style="font-size:11px;color:var(--mk-text-secondary);">
                    {{ $exp->edad ? $exp->edad . ' años' : '—' }}
                    @if($exp->sexo) · {{ $exp->sexo === 'M' ? 'Masculino' : 'Femenino' }} @endif
                  </div>
                </div>
              </div>
            </td>
            <td>
              <code style="font-size:11px;background:#F5F0E8;padding:3px 8px;border-radius:6px;color:var(--mk-primary);font-weight:700;">
                {{ $clave }}
              </code>
            </td>
            <td style="font-size:13px;">
              {{ $exp->FECHA_APERTURA ? \Carbon\Carbon::parse($exp->FECHA_APERTURA)->format('d M Y') : '—' }}
            </td>
            <td style="font-size:13px;">{{ $exp->ORIGEN ?? '—' }}</td>
            <td>
              @if($exp->STATUS_ATENCION === 'en_espera')
                <span class="badge badge-status badge-pending">En Espera</span>
              @elseif($exp->STATUS_ATENCION === 'en_sesion')
                <span class="badge badge-status" style="background:rgba(13,202,240,.12);color:#0AA2C0;">En Sesión</span>
              @elseif($exp->STATUS_ATENCION === 'completado')
                <span class="badge badge-status badge-active">Completado</span>
              @else
                <span class="badge badge-status badge-pending">{{ $exp->STATUS_ATENCION }}</span>
              @endif
            </td>
            <td>
              <div class="tbl-act">
                <a href="{{ route('CLI.Expedientes.show', $exp->UUID) }}"
                   class="tbl-btn"
                   data-bs-toggle="tooltip" data-bs-placement="top" title="Ver expediente">
                  <i class="fas fa-folder-open"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-folder-open d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay expedientes registrados
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($expedientes->hasPages())
  <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid #F0F0F0;">
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:.3px;">
      MOSTRANDO {{ $expedientes->firstItem() }}–{{ $expedientes->lastItem() }} DE {{ $expedientes->total() }}
    </span>
    {{ $expedientes->links() }}
  </div>
  @endif

</div>

@endsection

@push('scripts')
<script>
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

  function filtrarTabla() {
    const q      = document.getElementById('tblSearch').value.toLowerCase();
    const estado = document.getElementById('filtroEstado').value;
    document.querySelectorAll('#tablaBody tr[data-search]').forEach(tr => {
      const matchQ = !q      || tr.dataset.search.includes(q);
      const matchE = !estado || tr.dataset.estado === estado;
      tr.style.display = (matchQ && matchE) ? '' : 'none';
    });
  }

  document.getElementById('tblSearch').addEventListener('input', filtrarTabla);
</script>
@endpush
