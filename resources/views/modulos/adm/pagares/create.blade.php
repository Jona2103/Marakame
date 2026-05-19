@extends('layouts.clinical')
@section('title', 'Nueva Garantía Legal')
@section('page-title', 'Nueva Garantía Legal')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nueva Garantía Legal</h1>
      <p class="text-muted mb-0">Gestión de instrumentos crediticios para servicios institucionales</p>
    </div>
    <div class="d-flex gap-2">
      <button type="button" id="btnVistaPrevia" class="btn btn-outline-secondary" disabled>
        <i class="fas fa-file-pdf me-2"></i>Vista Previa de Documento
      </button>
      <button type="submit" form="formPagare" id="btnGuardar" class="btn btn-primary-mk" disabled>
        <i class="fas fa-save me-2"></i>Confirmar y Generar Pagaré
      </button>
    </div>
  </div>
</div>

<form id="formPagare" method="POST" action="{{ route('ADM.Pagares.store') }}">
  @csrf
  <div class="row g-4">
    {{-- Columna izquierda --}}
    <div class="col-md-8">

      {{-- Card: Datos del Paciente --}}
      <div class="content-card mb-4">
        <div class="card-body p-5">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#e5f1ea;">
              <i class="fas fa-users" style="color:#005245;"></i>
            </div>
            <h5 class="fw-bold mb-0">Datos del Paciente</h5>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Buscar Registro Existente</label>
            <div class="input-group">
              <input type="text" id="buscarPaciente" class="form-control" placeholder="Paciente (Nombre o CURP)">
              <button type="button" class="btn" style="background:#dfebe4;color:#3f4946;" onclick="buscarPacienteApi()">
                Vincular
              </button>
            </div>
            <input type="hidden" name="paciente_id" id="pacienteId">
            <input type="hidden" name="expediente_id" id="expedienteId">
            <input type="hidden" name="responsable_id" id="responsableId">
            @error('paciente_id')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
          </div>

          <div id="panelPaciente" style="display:none;" class="rounded-3 p-4" style="background:rgba(235,246,240,.5);">
            <div class="row g-4">
              <div class="col-6">
                <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:10px;letter-spacing:1px;">Paciente Seleccionado</p>
                <p class="fw-bold mb-0" id="pacienteNombre" style="color:#005245;font-size:17px;"></p>
                <p class="text-muted mb-0" style="font-size:12px;" id="pacienteClave"></p>
              </div>
              <div class="col-6">
                <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:10px;letter-spacing:1px;">Responsable Legal</p>
                <p class="fw-bold mb-0" id="responsableNombre" style="font-size:17px;"></p>
                <p class="text-muted mb-0" style="font-size:12px;" id="responsableParentesco"></p>
              </div>
            </div>
          </div>

          <div id="alertaResponsable" style="display:none;" class="alert alert-danger mt-3">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Responsable requerido.</strong> El paciente seleccionado no tiene un responsable registrado. Registre uno en el expediente antes de continuar.
          </div>
        </div>
      </div>

      {{-- Card: Detalles de la Garantía --}}
      <div class="content-card">
        <div class="card-body p-5">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#e5f1ea;">
              <i class="fas fa-file-alt" style="color:#005245;"></i>
            </div>
            <h5 class="fw-bold mb-0">Detalles de la Garantía</h5>
          </div>

          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Folio de Instrumento</label>
              <div class="form-control" style="background:#f8fafa;color:#005245;font-family:monospace;font-weight:600;">
                {{ $folioPreview ?? 'PAG-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT) . '-' . date('Y') }}
              </div>
              <p class="text-muted mt-1" style="font-size:10px;">Generado automáticamente</p>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Monto del Pagaré (MXN)</label>
              <div class="input-group">
                <span class="input-group-text fw-bold">$</span>
                <input type="number" name="monto" id="campoMonto" class="form-control @error('monto') is-invalid @enderror"
                       step="0.01" min="0.01" placeholder="0.00" value="{{ old('monto') }}" required>
              </div>
              @error('monto')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Fecha de Emisión</label>
              <input type="date" name="fecha_firma" id="campoFechaFirma" class="form-control @error('fecha_firma') is-invalid @enderror"
                     value="{{ old('fecha_firma', date('Y-m-d')) }}" required>
              @error('fecha_firma')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Fecha de Vencimiento</label>
              <input type="date" name="fecha_vencimiento" id="campoFechaVenc" class="form-control @error('fecha_vencimiento') is-invalid @enderror"
                     value="{{ old('fecha_vencimiento') }}">
              @error('fecha_vencimiento')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Observaciones y Cláusulas Especiales</label>
              <textarea name="observaciones" class="form-control" rows="3"
                        placeholder="Especifique condiciones adicionales o notas del responsable…">{{ old('observaciones') }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
      {{-- Widget vigencia --}}
      <div class="content-card mb-3" id="widgetVigencia">
        <div class="card-header py-3 px-4" id="vigenciaHeader" style="background:rgba(232,160,32,.1);border-color:rgba(232,160,32,.2);">
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;color:#e8a020;">Estado de Vigencia</span>
            <i class="fas fa-exclamation-triangle" style="color:#e8a020;"></i>
          </div>
        </div>
        <div class="card-body p-4">
          <p class="text-muted" style="font-size:13px;" id="vigenciaMensaje">Complete las fechas para ver el estado de vigencia.</p>
        </div>
      </div>

      {{-- KPIs bento --}}
      <div class="row g-3">
        <div class="col-6">
          <div class="rounded-3 p-3" style="background:#dfebe4;">
            <p class="text-uppercase fw-bold mb-1" style="font-size:9px;letter-spacing:1px;color:#6f7976;">Garantías Activas</p>
            <h3 class="fw-bold mb-0" style="color:#005245;">{{ $garantiasActivas ?? 0 }}</h3>
          </div>
        </div>
        <div class="col-6">
          <div class="rounded-3 p-3" style="background:#dfebe4;">
            <p class="text-uppercase fw-bold mb-1" style="font-size:9px;letter-spacing:1px;color:#6f7976;">Monto Global</p>
            <h4 class="fw-bold mb-0" style="color:#005245;">${{ number_format($montoGlobal ?? 0, 0) }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  const pacienteIdInput = document.getElementById('pacienteId');
  const montoInput = document.getElementById('campoMonto');
  const fechaFirmaInput = document.getElementById('campoFechaFirma');
  const fechaVencInput = document.getElementById('campoFechaVenc');
  const btnGuardar = document.getElementById('btnGuardar');
  const btnVistaPrevia = document.getElementById('btnVistaPrevia');

  function actualizarBotones() {
    const ok = pacienteIdInput.value && montoInput.value && fechaFirmaInput.value;
    btnGuardar.disabled = !ok;
    btnVistaPrevia.disabled = !ok;
  }

  [montoInput, fechaFirmaInput, fechaVencInput].forEach(el => el.addEventListener('input', () => {
    actualizarBotones();
    actualizarVigencia();
  }));

  function actualizarVigencia() {
    const firma = fechaFirmaInput.value;
    const venc = fechaVencInput.value;
    if (!firma || !venc) return;
    const hoy = new Date();
    const venceDate = new Date(venc);
    const firmaDate = new Date(firma);
    const diasRest = Math.round((venceDate - hoy) / 86400000);
    const vencido = diasRest < 0;
    const proximo = diasRest >= 0 && diasRest <= 30;
    const color = vencido ? '#ef4444' : (proximo ? '#e8a020' : '#1a6b5c');
    const label = vencido ? 'Vencido' : (proximo ? 'Vencimiento próximo' : 'Vigente');
    const msg = vencido
      ? 'Este pagaré venció hace ' + Math.abs(diasRest) + ' días. Requiere atención inmediata.'
      : (proximo ? 'Vence en ' + diasRest + ' días. Requiere seguimiento jurídico.'
      : 'Vigente con ' + diasRest + ' días restantes.');
    document.getElementById('vigenciaHeader').style.background = vencido ? 'rgba(239,68,68,.1)' : (proximo ? 'rgba(232,160,32,.1)' : 'rgba(26,107,92,.1)');
    document.getElementById('vigenciaHeader').querySelector('span').style.color = color;
    document.getElementById('vigenciaHeader').querySelector('i').style.color = color;
    document.getElementById('vigenciaHeader').querySelector('span').textContent = label;
    document.getElementById('vigenciaMensaje').textContent = msg;
  }

  function buscarPacienteApi() {
    const q = document.getElementById('buscarPaciente').value;
    if (q.length < 2) return;
    fetch('/ADM/Pagares/buscar-paciente?q=' + encodeURIComponent(q))
      .then(r => r.json())
      .then(data => {
        if (data.length === 0) { alert('Sin resultados para "' + q + '"'); return; }
        const p = data[0];
        pacienteIdInput.value = p.paciente_id;
        document.getElementById('expedienteId').value = p.expediente_id ?? '';
        document.getElementById('responsableId').value = p.responsable_id ?? '';
        document.getElementById('pacienteNombre').textContent = p.paciente_nombre;
        document.getElementById('pacienteClave').textContent = 'ID: ' + p.clave;
        document.getElementById('responsableNombre').textContent = p.responsable_nombre || '—';
        document.getElementById('responsableParentesco').textContent = p.parentesco ? 'Parentesco: ' + p.parentesco : '—';
        document.getElementById('panelPaciente').style.display = '';
        document.getElementById('alertaResponsable').style.display = !p.responsable_id ? '' : 'none';
        actualizarBotones();
      });
  }

  document.getElementById('btnVistaPrevia').addEventListener('click', () => {
    const params = new URLSearchParams({
      paciente_id: pacienteIdInput.value,
      responsable_id: document.getElementById('responsableId').value,
      monto: montoInput.value,
      fecha_firma: fechaFirmaInput.value,
      fecha_vencimiento: fechaVencInput.value,
    });
    window.open('/ADM/Pagares/vista-previa?' + params, '_blank');
  });
</script>
@endpush
