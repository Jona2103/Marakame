@extends('layouts.clinical')
@section('title', 'Requisiciones Clínicas')
@section('page-title', 'Requisiciones Clínicas')

@push('styles')
<style>
.req-status { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.3px; }
.req-status-pendiente { background:rgba(245,158,11,.12);color:#D97706; }
.req-status-direccion  { background:rgba(37,99,235,.12); color:#2563EB; }
.req-status-aprobada   { background:rgba(22,163,74,.12); color:#16A34A; }
.req-status-rechazada  { background:rgba(239,68,68,.12); color:#DC2626; }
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
      <h1>Requisiciones Clínicas</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Solicitudes de materiales del Departamento Clínico
      </p>
    </div>
    <a href="{{ route('CLI.Requisiciones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Requisición
    </a>
  </div>
</div>

<div class="content-card animate-in">

  {{-- Toolbar: búsqueda + filtro estado --}}
  <div class="tbl-toolbar">
    <div class="tbl-search-wrap">
      <i class="fas fa-search"></i>
      <input type="text" class="tbl-search" id="tblSearch" placeholder="Buscar por folio o solicitante...">
    </div>
    <div class="tbl-filters">
      <select class="tbl-select" id="filtroEstado" onchange="filtrarTabla()">
        <option value="">Todos los estados</option>
        <option value="pendiente_jefe">Pendiente (Jefe)</option>
        <option value="pendiente_administracion">En Recursos Mat.</option>
        <option value="pendiente_direccion">En Dirección</option>
        <option value="aprobada">Aprobada</option>
        <option value="rechazada">Rechazada</option>
      </select>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>FOLIO</th>
            <th>FECHA</th>
            <th>SOLICITADO POR</th>
            <th>ARTÍCULOS</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody id="tablaBody">
          @forelse($requisiciones as $req)
          @php
            $map = [
              'pendiente_jefe'           => ['cls' => 'req-status-pendiente', 'label' => 'Pendiente', 'icon' => 'fa-clock'],
              'pendiente_administracion' => ['cls' => 'req-status-pendiente', 'label' => 'En Recursos Materiales', 'icon' => 'fa-hourglass-half'],
              'pendiente_direccion'      => ['cls' => 'req-status-direccion',  'label' => 'En Dirección', 'icon' => 'fa-building'],
              'aprobada'                 => ['cls' => 'req-status-aprobada',   'label' => 'Aprobada', 'icon' => 'fa-check-circle'],
              'rechazada'                => ['cls' => 'req-status-rechazada',  'label' => 'Rechazada', 'icon' => 'fa-times-circle'],
            ];
            $info = $map[$req->estatus] ?? ['cls' => 'req-status-pendiente', 'label' => $req->estatus, 'icon' => 'fa-circle'];
            $search = strtolower($req->folio_requisicion . ' ' . ($req->creadoPor?->name ?? ''));
          @endphp
          <tr data-search="{{ $search }}" data-estatus="{{ $req->estatus }}">
            <td>
              <span style="font-weight:700;font-size:13px;color:var(--mk-primary);">
                {{ $req->folio_requisicion }}
              </span>
            </td>
            <td style="font-size:13px;">
              {{ \Carbon\Carbon::parse($req->fecha_solicitud)->format('d M Y') }}
            </td>
            <td style="font-size:13px;">{{ $req->creadoPor?->name ?: '—' }}</td>
            <td style="font-size:13px;">{{ $req->articulos_count }} artículo(s)</td>
            <td>
              <span class="req-status {{ $info['cls'] }}">
                <i class="fas {{ $info['icon'] }}"></i>
                {{ $info['label'] }}
              </span>
            </td>
            <td>
              <div class="tbl-act">
                <a href="{{ route('CLI.Requisiciones.show', $req) }}"
                   class="tbl-btn"
                   data-bs-toggle="tooltip" data-bs-placement="top" title="Ver requisición">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-clipboard d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay requisiciones registradas en el departamento clínico.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($requisiciones->hasPages())
  <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid #F0F0F0;">
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:.3px;">
      MOSTRANDO {{ $requisiciones->firstItem() }}–{{ $requisiciones->lastItem() }} DE {{ $requisiciones->total() }}
    </span>
    {{ $requisiciones->links() }}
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
      const matchE = !estado || tr.dataset.estatus === estado;
      tr.style.display = (matchQ && matchE) ? '' : 'none';
    });
  }

  document.getElementById('tblSearch').addEventListener('input', filtrarTabla);
</script>
@endpush
