@extends('layouts.clinical')
@section('title', 'Home Área Clínica')
@section('page-title', 'Clinical Portal')

@push('styles')
<style>
  .patient-avatar-sm {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(var(--mk-primary-rgb), 0.12);
    color: var(--mk-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
    letter-spacing: 0.5px;
  }

  .filter-tab {
    background: transparent;
    border: none;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    color: var(--mk-text-secondary);
    cursor: pointer;
    transition: var(--mk-transition);
  }

  .filter-tab.active,
  .filter-tab:hover {
    background: var(--mk-bg);
    color: var(--mk-primary);
    font-weight: 600;
  }

  .filter-tab.active {
    box-shadow: var(--mk-shadow-sm);
  }

  .badge-en-sesion {
    background: rgba(13, 202, 240, 0.12);
    color: #0AA2C0;
  }

  tr[data-estado] { transition: opacity 0.2s; }
  tr.hidden-row { display: none; }

  .fase-badge {
    display: inline-block; padding: 2px 8px; border-radius: 8px;
    font-size: 10px; font-weight: 700; letter-spacing: .3px;
  }
  .fase-1 { background: rgba(232,83,74,.12);  color: #E8534A; }
  .fase-2 { background: rgba(245,159,11,.12); color: #D97706; }
  .fase-3 { background: rgba(59,130,246,.12); color: #2563EB; }
  .fase-4 { background: rgba(34,197,94,.12);  color: #16A34A; }
  .fase-5 { background: rgba(168,85,247,.12); color: #9333EA; }

  /* ── KPI seleccionable ── */
  .kpi-selectable {
    cursor: pointer;
    border-top: none !important;
    transition: background 0.25s ease, transform 0.2s ease, box-shadow 0.2s ease !important;
  }
  .kpi-selectable.selected {
    transform: translateY(-4px) !important;
    box-shadow: 0 10px 28px rgba(0,0,0,0.14) !important;
  }
  .kpi-selectable.selected .kpi-value,
  .kpi-selectable.selected .kpi-label {
    transition: color 0.25s ease;
  }
</style>
@endpush

@section('content')

{{-- ── Header ── --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Home Área Clínica</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Gestión de flujo de pacientes en tiempo real
      </p>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-mk" data-bs-toggle="offcanvas" data-bs-target="#offcanvasFiltros">
        <i class="fas fa-filter me-2"></i>Filtrar
      </button>
      <button class="btn btn-primary-mk" onclick="location.reload()">
        <i class="fas fa-rotate-right me-2"></i>Actualizar
      </button>
    </div>
  </div>
</div>

{{-- ── KPI Cards ── --}}
<div class="row g-3 mb-4">

  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in kpi-selectable" data-accent="#8B1A2B" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary">
          <i class="fas fa-users"></i>
        </div>
        <span style="font-size:10px;font-weight:700;letter-spacing:0.8px;color:var(--mk-text-secondary);">HOY</span>
      </div>
      <div class="kpi-value">{{ $pacientesHoy ?? 42 }}</div>
      <div class="kpi-label">Pacientes Hoy</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1 kpi-selectable" data-accent="#8B1A2B" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary">
          <i class="fas fa-stethoscope"></i>
        </div>
        <span style="font-size:10px;font-weight:700;letter-spacing:0.8px;background:var(--mk-primary);color:#fff;padding:2px 8px;border-radius:10px;">ACTIVO</span>
      </div>
      <div class="kpi-value">{{ str_pad($enConsulta ?? 8, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">En Consulta</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-2 kpi-selectable" data-accent="#C4A882" style="border-left:3px solid #C4A882;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-accent">
          <i class="fas fa-hourglass-half"></i>
        </div>
        <span style="font-size:10px;font-weight:700;letter-spacing:0.8px;color:var(--mk-accent-dark);">COLA</span>
      </div>
      <div class="kpi-value">{{ $esperando ?? 15 }}</div>
      <div class="kpi-label">Esperando</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-3 kpi-selectable" data-accent="#198754" style="border-left:3px solid #198754;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success">
          <i class="fas fa-user-tie"></i>
        </div>
        <span style="font-size:10px;font-weight:700;letter-spacing:0.8px;color:var(--mk-success);">STAFF</span>
      </div>
      <div class="kpi-value">{{ str_pad($totalTerapeutas ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Terapeutas</div>
    </div>
  </div>

</div>

{{-- ── Lista de Pacientes ── --}}
<div class="content-card animate-in animate-delay-4">

  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
      Lista de Pacientes en Espera / Consulta
    </h5>
    <div class="d-flex gap-1" style="background:#F5F0E8;border-radius:20px;padding:3px;">
      <button class="filter-tab active" onclick="filtrar(this,'todos')">Todos</button>
      <button class="filter-tab" onclick="filtrar(this,'espera')">En Espera</button>
      <button class="filter-tab" onclick="filtrar(this,'sesion')">En Sesión</button>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>PACIENTE</th>
            <th>DÍA / FASE</th>
            <th>TERAPEUTA</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody id="tablaBody">

          @forelse($pacientesLista ?? [] as $p)
          @php $terapeuta = ($terapeutasAsignados ?? collect())->get($p['id']); @endphp
          <tr data-estado="{{ $p['estado_slug'] }}">
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="patient-avatar-sm">{{ $p['iniciales'] }}</div>
                <div>
                  <div style="font-weight:600;font-size:13px;">{{ $p['nombre'] }}</div>
                  <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $p['clave'] }}</div>
                </div>
              </div>
            </td>
            <td>
              @if($p['dias_tratamiento'])
                <span class="fase-badge fase-{{ $p['fase'] ?? 1 }}">
                  DÍA {{ $p['dias_tratamiento'] }}
                </span>
              @else
                <span style="font-size:12px;color:var(--mk-text-secondary);">—</span>
              @endif
            </td>
            <td style="min-width:200px;">
              <form method="POST"
                    action="{{ route('CLI.Expedientes.asignar', $p['id']) }}"
                    class="d-flex align-items-center gap-1">
                @csrf
                <select name="terapeuta_id"
                        class="form-select form-select-sm"
                        style="font-size:11px;max-width:140px;"
                        onchange="this.form.submit()">
                  <option value="">
                    {{ $terapeuta ? $terapeuta->nombre . ' ' . ($terapeuta->apellido ?? '') : '— Sin asignar —' }}
                  </option>
                  @foreach($todoPersonal ?? [] as $tp)
                    <option value="{{ $tp->id }}"
                      {{ $terapeuta && $terapeuta->personal_id == $tp->id ? 'selected' : '' }}>
                      {{ $tp->nombre }} {{ $tp->apellido ?? '' }}
                    </option>
                  @endforeach
                </select>
              </form>
            </td>
            <td>
              @if($p['estado_slug'] === 'en_espera')
                <span class="badge badge-status badge-pending">En Espera</span>
              @elseif($p['estado_slug'] === 'en_sesion')
                <span class="badge badge-status badge-en-sesion">En Sesión</span>
              @else
                <span class="badge badge-status badge-active">Completado</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('CLI.Expedientes.show', $p['id']) }}"
                 class="btn btn-sm btn-primary-mk">
                <i class="fas fa-folder-open me-1"></i>Ver Expediente
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-inbox d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay pacientes registrados en el sistema
            </td>
          </tr>
          @endforelse

        </tbody>
      </table>
    </div>
  </div>

  {{-- Footer / paginación --}}
  <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid #F0F0F0;">
    <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;letter-spacing:0.3px;">
      MOSTRANDO <span id="conteoVisible">{{ count($pacientesLista ?? []) }}</span> DE {{ count($pacientesLista ?? []) }} PACIENTES
    </span>
    @if(isset($pacientesLista) && method_exists($pacientesLista, 'links'))
      {{ $pacientesLista->links() }}
    @else
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item disabled"><a class="page-link">Anterior</a></li>
          <li class="page-item active">
            <a class="page-link" style="background:var(--mk-primary);border-color:var(--mk-primary);">1</a>
          </li>
          <li class="page-item"><a class="page-link">2</a></li>
          <li class="page-item"><a class="page-link">Siguiente</a></li>
        </ul>
      </nav>
    @endif
  </div>

</div>

{{-- ── Offcanvas Filtros ── --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasFiltros">
  <div class="offcanvas-header" style="border-bottom:1px solid #F0F0F0;">
    <h6 class="offcanvas-title fw-bold">Filtros</h6>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div class="mb-3">
      <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:0.4px;">Origen</label>
      <select class="form-select form-select-sm">
        <option value="">Todos</option>
        <option>Admisiones</option>
        <option>Urgencias</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:0.4px;">Estado</label>
      <select class="form-select form-select-sm">
        <option value="">Todos</option>
        <option>En Espera</option>
        <option>En Sesión</option>
        <option>Completado</option>
      </select>
    </div>
    <button class="btn btn-primary-mk w-100">Aplicar</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function hexToRgba(hex, a) {
    const r = parseInt(hex.slice(1,3),16);
    const g = parseInt(hex.slice(3,5),16);
    const b = parseInt(hex.slice(5,7),16);
    return `rgba(${r},${g},${b},${a})`;
  }

  document.querySelectorAll('.kpi-selectable').forEach(card => {
    card.addEventListener('click', function() {
      const accent = this.dataset.accent;
      document.querySelectorAll('.kpi-selectable').forEach(c => {
        c.classList.remove('selected');
        c.style.background = '';
        c.querySelector('.kpi-value') && (c.querySelector('.kpi-value').style.color = '');
      });
      this.classList.add('selected');
      this.style.background = hexToRgba(accent, 0.10);
      if (this.querySelector('.kpi-value')) {
        this.querySelector('.kpi-value').style.color = accent;
      }
    });
  });

  function filtrar(btn, estado) {
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filas = document.querySelectorAll('#tablaBody tr[data-estado]');
    let visibles = 0;
    filas.forEach(fila => {
      const mostrar = estado === 'todos' || fila.dataset.estado === estado;
      fila.classList.toggle('hidden-row', !mostrar);
      if (mostrar) visibles++;
    });
    document.getElementById('conteoVisible').textContent = visibles;
  }
</script>
@endpush
