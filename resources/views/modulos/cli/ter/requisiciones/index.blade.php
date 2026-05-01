@extends('layouts.clinical')
@section('title', 'Mis Solicitudes')
@section('page-title', 'Mis Solicitudes de Materiales')

@push('styles')
<style>
.req-badge { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700; }
.rb-pendiente { background:rgba(245,158,11,.12); color:#D97706; }
.rb-en-proceso { background:rgba(37,99,235,.12); color:#2563EB; }
.rb-aprobada  { background:rgba(22,163,74,.12);  color:#16A34A; }
.rb-rechazada { background:rgba(239,68,68,.12);  color:#DC2626; }
.kpi-selectable { cursor:pointer;border-top:none !important;transition:background .25s,transform .2s,box-shadow .2s !important; }
.kpi-selectable.selected { transform:translateY(-4px) !important;box-shadow:0 10px 28px rgba(0,0,0,.14) !important; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Mis Solicitudes</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Materiales solicitados al Jefe Clínico
      </p>
    </div>
    <a href="{{ route('CLI.TerRequisiciones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Solicitud
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success mt-3" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-4">
    <div class="kpi-card animate-in kpi-selectable" data-accent="#8B1A2B" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-clipboard-list"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:.8px;">TOTAL</span>
      </div>
      <div class="kpi-value">{{ $total }}</div>
      <div class="kpi-label">Solicitudes</div>
    </div>
  </div>
  <div class="col-6 col-xl-4">
    <div class="kpi-card animate-in animate-delay-1 kpi-selectable" data-accent="#D97706" style="border-left:3px solid #D97706;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(245,158,11,.12);color:#D97706;"><i class="fas fa-hourglass-half"></i></div>
        <span style="font-size:10px;font-weight:700;color:#D97706;background:rgba(245,158,11,.1);padding:2px 8px;border-radius:10px;">EN REVISIÓN</span>
      </div>
      <div class="kpi-value" style="color:#D97706;">{{ str_pad($pendientes, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Pendientes Jefe</div>
    </div>
  </div>
  <div class="col-6 col-xl-4">
    <div class="kpi-card animate-in animate-delay-2 kpi-selectable" data-accent="#198754" style="border-left:3px solid #198754;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-success);letter-spacing:.8px;">OK</span>
      </div>
      <div class="kpi-value" style="color:var(--mk-success);">{{ $aprobadas }}</div>
      <div class="kpi-label">Aprobadas</div>
    </div>
  </div>
</div>

{{-- Table --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
      Historial de Solicitudes
    </h5>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>FOLIO</th>
            <th>FECHA</th>
            <th>ARTÍCULOS</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody>
          @forelse($requisiciones as $r)
          @php
            $badge = match($r->estatus) {
              'pendiente_jefe'           => ['cls'=>'rb-pendiente',  'label'=>'En revisión (Jefe)'],
              'pendiente_administracion' => ['cls'=>'rb-en-proceso', 'label'=>'En Recursos Mat.'],
              'pendiente_direccion'      => ['cls'=>'rb-en-proceso', 'label'=>'En Dirección'],
              'aprobada'                 => ['cls'=>'rb-aprobada',   'label'=>'Aprobada'],
              'rechazada'                => ['cls'=>'rb-rechazada',  'label'=>'Rechazada'],
              default                    => ['cls'=>'rb-pendiente',  'label'=>$r->estatus],
            };
          @endphp
          <tr>
            <td><span style="font-weight:700;color:var(--mk-primary);font-size:13px;">{{ $r->folio_requisicion }}</span></td>
            <td style="font-size:13px;">{{ $r->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td>
            <td style="font-size:13px;">{{ $r->articulos_count ?? 0 }}</td>
            <td><span class="req-badge {{ $badge['cls'] }}">{{ $badge['label'] }}</span></td>
            <td class="text-end">
              <a href="{{ route('CLI.TerRequisiciones.show', $r) }}" class="btn btn-sm btn-outline-mk">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-inbox d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No tienes solicitudes aún.
              <a href="{{ route('CLI.TerRequisiciones.create') }}" class="d-block mt-2" style="color:var(--mk-primary);">Crear primera solicitud</a>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($requisiciones->hasPages())
  <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
    {{ $requisiciones->links() }}
  </div>
  @endif
</div>

@endsection

@push('scripts')
<script>
  function hexToRgba(hex, a) {
    const r=parseInt(hex.slice(1,3),16),g=parseInt(hex.slice(3,5),16),b=parseInt(hex.slice(5,7),16);
    return `rgba(${r},${g},${b},${a})`;
  }
  document.querySelectorAll('.kpi-selectable').forEach(card => {
    card.addEventListener('click', function() {
      document.querySelectorAll('.kpi-selectable').forEach(c => {
        c.classList.remove('selected'); c.style.background = '';
        if (c.querySelector('.kpi-value')) c.querySelector('.kpi-value').style.color = '';
      });
      this.classList.add('selected');
      this.style.background = hexToRgba(this.dataset.accent, 0.10);
      if (this.querySelector('.kpi-value')) this.querySelector('.kpi-value').style.color = this.dataset.accent;
    });
  });
</script>
@endpush