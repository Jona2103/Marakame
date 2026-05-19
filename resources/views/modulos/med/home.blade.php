@extends('layouts.clinical')
@section('title', 'Médico')
@section('page-title', 'Médico')

@section('content')
<div class="page-header">
  <h1>Médico</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item active">MED</li>
    </ol>
  </nav>
</div>

<div class="content-card mb-4">
  <div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <div class="text-muted small mb-1">Módulo MED</div>
        <h5 class="mb-2">Panel de Médico</h5>
        <p class="text-muted mb-0">Monitoreo clínico y captura de signos vitales.</p>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  @foreach($links as $link)
    <div class="col-md-6 col-xl-4">
      <a href="{{ route($link['route']) }}" class="text-decoration-none">
        <div class="content-card h-100">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="kpi-icon icon-primary" style="position:relative;">
              <i class="fas {{ $link['icon'] }}"></i>
              @if(!empty($link['badge']) && $link['badge'] > 0)
                <span style="position:absolute;top:-6px;right:-6px;background:#dc3545;color:#fff;
                             border-radius:10px;font-size:10px;font-weight:700;
                             min-width:18px;height:18px;display:flex;align-items:center;
                             justify-content:center;padding:0 4px;line-height:1;">
                  {{ $link['badge'] }}
                </span>
              @endif
            </div>
            <div>
              <div class="fw-bold" style="color:var(--mk-text);">{{ $link['label'] }}</div>
              <div class="text-muted small">Entrar a esta sección</div>
            </div>
          </div>
        </div>
      </a>
    </div>
  @endforeach
</div>

{{-- ── Modal: Enfermero requerido (solo jefe médico) ────────────────── --}}
@if($esJefeMedico)
<div class="modal fade" id="modalEnfermeroRequerido" tabindex="-1"
     data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border:none;border-radius:14px;overflow:hidden;">
      <div style="background:var(--mk-primary);padding:18px 20px;display:flex;align-items:center;gap:12px;">
        <div style="width:40px;height:40px;background:rgba(255,255,255,.15);border-radius:50%;
                    display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fas fa-user-nurse" style="color:#fff;font-size:18px;"></i>
        </div>
        <div>
          <div style="color:#fff;font-weight:700;font-size:15px;">Enfermero requerido</div>
          <div style="color:rgba(255,255,255,.75);font-size:12px;">Área clínica — nuevo ingreso</div>
        </div>
      </div>
      <div class="modal-body" style="padding:20px 24px;">
        <p style="font-size:14px;color:var(--mk-text);margin-bottom:6px;">
          El consejero ha completado el inventario de pertenencias del paciente:
        </p>
        <div id="med-enfermero-nombre-paciente"
             style="font-size:16px;font-weight:700;color:var(--mk-primary);margin-bottom:12px;">
          —
        </div>
        <p style="font-size:13px;color:var(--mk-text-secondary);margin:0;">
          Se solicita la presencia de un <strong>enfermero en el área clínica</strong>
          para continuar con el proceso de admisión del paciente.
        </p>
      </div>
      <div class="modal-footer" style="border:none;padding:12px 24px 20px;justify-content:flex-end;">
        <button type="button" class="btn btn-primary-mk" onclick="dismissEnfermeroAviso()">
          <i class="fas fa-check me-2"></i>Entendido
        </button>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@if($esJefeMedico)
@push('scripts')
<script>
(function () {
  const NOTIF_MED_URL  = '{{ route("MED.NotificacionesEnfermero.pendientes") }}';
  const MARCAR_LEIDA   = '{{ url("/Marakame/MED/NotificacionesEnfermero") }}';
  const CSRF           = '{{ csrf_token() }}';

  let _avisoActivo = null;

  function pollEnfermeroRequerido() {
    fetch(NOTIF_MED_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(r => r.json())
      .then(data => {
        if (!data.length) return;
        const aviso = data[0];
        if (_avisoActivo === aviso.id) return;
        _avisoActivo = aviso.id;

        const el = document.getElementById('med-enfermero-nombre-paciente');
        if (el) el.textContent = aviso.nombre_paciente || '—';

        const modal = new bootstrap.Modal(document.getElementById('modalEnfermeroRequerido'));
        modal.show();
      })
      .catch(() => {});
  }

  window.dismissEnfermeroAviso = function () {
    if (!_avisoActivo) return;
    fetch(`${MARCAR_LEIDA}/${_avisoActivo}/marcar-leida`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
    }).finally(() => {
      _avisoActivo = null;
      bootstrap.Modal.getInstance(document.getElementById('modalEnfermeroRequerido'))?.hide();
    });
  };

  document.addEventListener('DOMContentLoaded', function () {
    pollEnfermeroRequerido();
    setInterval(pollEnfermeroRequerido, 30000);
  });
})();
</script>
@endpush
@endif
