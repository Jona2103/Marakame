@extends('layouts.clinical')
@section('title', 'Expedientes Clínicos')
@section('page-title', 'Expedientes Clínicos')

@push('styles')
<style>
  .avatar-sm {
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(var(--mk-primary-rgb), 0.12);
    color: var(--mk-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
  }
  .filter-tab {
    background: transparent; border: none; padding: 6px 16px;
    border-radius: 20px; font-size: 13px; font-weight: 500;
    color: var(--mk-text-secondary); cursor: pointer;
    transition: var(--mk-transition);
  }
  .filter-tab.active, .filter-tab:hover {
    background: var(--mk-bg); color: var(--mk-primary); font-weight: 600;
  }
  .filter-tab.active { box-shadow: var(--mk-shadow-sm); }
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
    <div class="d-flex gap-2 align-items-center">
      <span style="font-size:13px;color:var(--mk-text-secondary);">
        {{ $expedientes->total() }} expediente(s)
      </span>
    </div>
  </div>
</div>

<div class="content-card animate-in">

  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-folder-open me-2" style="color:var(--mk-primary);"></i>
      Lista de Expedientes
    </h5>
    <div class="d-flex gap-1" style="background:#F5F0E8;border-radius:20px;padding:3px;">
      <button class="filter-tab active" onclick="filtrar(this,'todos')">Todos</button>
      <button class="filter-tab" onclick="filtrar(this,'en_espera')">En Espera</button>
      <button class="filter-tab" onclick="filtrar(this,'en_sesion')">En Sesión</button>
      <button class="filter-tab" onclick="filtrar(this,'completado')">Completado</button>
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
          @endphp
          <tr data-estado="{{ $exp->STATUS_ATENCION }}">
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
              <code style="font-size:11px;background:#F5F0E8;padding:3px 8px;border-radius:6px;color:var(--mk-primary);">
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
                <span class="badge badge-status" style="background:rgba(13,202,240,0.12);color:#0AA2C0;">En Sesión</span>
              @elseif($exp->STATUS_ATENCION === 'completado')
                <span class="badge badge-status badge-active">Completado</span>
              @else
                <span class="badge badge-status badge-pending">{{ $exp->STATUS_ATENCION }}</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('CLI.Expedientes.show', $exp->UUID) }}"
                 class="btn btn-sm btn-primary-mk">
                <i class="fas fa-folder-open me-1"></i>Ver Expediente
              </a>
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
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:0.3px;">
      MOSTRANDO {{ $expedientes->firstItem() }}–{{ $expedientes->lastItem() }} DE {{ $expedientes->total() }}
    </span>
    {{ $expedientes->links() }}
  </div>
  @endif

</div>

@endsection

@push('scripts')
<script>
  function filtrar(btn, estado) {
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#tablaBody tr[data-estado]').forEach(fila => {
      fila.style.display = (estado === 'todos' || fila.dataset.estado === estado) ? '' : 'none';
    });
  }
</script>
@endpush