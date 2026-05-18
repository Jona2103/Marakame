@extends('layouts.clinical')
@section('title', 'Nómina ' . $nomina->folio_nomina)
@section('page-title', 'Detalle de Nómina')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $nomina->folio_nomina }}</h1>
      <p class="text-muted small">{{ $nomina->empleado->name }} · {{ $nomina->nombre_mes }} {{ $nomina->anio }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir</button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger d-print-none">{{ session('error') }}</div>@endif

{{-- Timeline flujo nómina --}}
<div class="content-card mb-3 d-print-none">
  <div class="card-body">
    <div class="workflow-stepper">
      @php
        $etapas = ['horas_validadas','subsidio_solicitado','subsidio_recibido','autorizado','pagado','firmado'];
        $estatusIdx = array_search($nomina->estatus, $etapas);
      @endphp
      <div class="step {{ $nomina->horas_validadas ? 'step-completed' : 'step-active' }}">
        <div class="step-icon">{{ $nomina->horas_validadas ? '✓' : '1' }}</div><div class="step-label">Horas Validadas</div>
        @if($nomina->horas_validadas)<div class="step-meta">Reloj checador verificado</div>@endif
      </div>
      <div class="step {{ $nomina->folio_solicitud_subsidio ? 'step-completed' : ($nomina->horas_validadas ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $nomina->folio_solicitud_subsidio ? '✓' : '2' }}</div><div class="step-label">Subsidio Solicitado</div>
        @if($nomina->folio_solicitud_subsidio)<div class="step-meta">{{ $nomina->folio_solicitud_subsidio }}</div>@endif
      </div>
      <div class="step {{ $nomina->subsidio_recibido ? 'step-completed' : ($nomina->folio_solicitud_subsidio ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $nomina->subsidio_recibido ? '✓' : '3' }}</div><div class="step-label">Subsidio Recibido</div>
        @if($nomina->subsidio_recibido)<div class="step-meta">${{ number_format((float)$nomina->monto_subsidio, 2) }}</div>@endif
      </div>
      <div class="step {{ $nomina->pago_autorizado ? 'step-completed' : ($nomina->subsidio_recibido ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $nomina->pago_autorizado ? '✓' : '4' }}</div><div class="step-label">Pago Autorizado</div>
        @if($nomina->autorizadoPor)<div class="step-meta">{{ $nomina->autorizadoPor->name }}</div>@endif
      </div>
      <div class="step {{ $nomina->empleado_firmo ? 'step-completed' : ($nomina->pago_autorizado ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $nomina->empleado_firmo ? '✓' : '5' }}</div><div class="step-label">Firmado</div>
        @if($nomina->firmado_en)<div class="step-meta">{{ $nomina->firmado_en->format('d/m/Y') }}</div>@endif
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Tabla de nómina (formato Nomipaq) --}}
    <div class="doc-preview">
      <div class="doc-header">
        <h3 style="color:var(--mk-primary);margin:0;">INSTITUTO MARAKAME</h3>
        <h4>NÓMINA — {{ $nomina->tipo_periodo === 'primera_quincena' ? '1ª QUINCENA' : '2ª QUINCENA' }}</h4>
        <div>{{ strtoupper($nomina->nombre_mes) }} {{ $nomina->anio }}</div>
      </div>
      <div class="row mb-3">
        <div class="col-6">
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td class="text-muted">Empleado:</td><td><strong>{{ $nomina->empleado->name }}</strong></td></tr>
            <tr><td class="text-muted">Código:</td><td>{{ $nomina->codigo_empleado }}</td></tr>
            <tr><td class="text-muted">Departamento:</td><td>{{ $nomina->departamento }}</td></tr>
            <tr><td class="text-muted">Régimen:</td><td>{{ ucfirst(str_replace('_', ' ', $nomina->regimen)) }}</td></tr>
          </table>
        </div>
        <div class="col-6">
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td class="text-muted">Período:</td><td>{{ $nomina->periodo_inicio?->format('d/m') ?? '—' }} – {{ $nomina->periodo_fin?->format('d/m/Y') ?? '—' }}</td></tr>
            <tr><td class="text-muted">Retardos:</td><td>{{ $nomina->retardos }}</td></tr>
            <tr><td class="text-muted">Faltas:</td><td>{{ $nomina->faltas }}</td></tr>
          </table>
        </div>
      </div>
      <div class="row">
        <div class="col-6">
          <h6 class="text-muted">PERCEPCIONES</h6>
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td>Sueldo bruto</td><td class="text-end">${{ number_format((float)$nomina->sueldo_bruto, 2) }}</td></tr>
            <tr><td>Compensación</td><td class="text-end">${{ number_format((float)$nomina->compensacion, 2) }}</td></tr>
            <tr style="border-top:1px solid #dee2e6;"><td><strong>Total percepciones</strong></td><td class="text-end"><strong>${{ number_format((float)$nomina->total_percepciones, 2) }}</strong></td></tr>
          </table>
        </div>
        <div class="col-6">
          <h6 class="text-muted">DEDUCCIONES</h6>
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td>ISR</td><td class="text-end">${{ number_format((float)$nomina->isr, 2) }}</td></tr>
            <tr><td>Imp. Estatal 2%</td><td class="text-end">${{ number_format((float)$nomina->impuesto_estatal_2pct, 2) }}</td></tr>
            <tr style="border-top:1px solid #dee2e6;"><td><strong>Total deducciones</strong></td><td class="text-end"><strong>${{ number_format((float)$nomina->total_deducciones, 2) }}</strong></td></tr>
          </table>
        </div>
      </div>
      <div class="mt-3 p-3 text-end" style="background:var(--mk-bg);border-radius:6px;">
        <span class="text-muted">SUELDO NETO A PAGAR: </span>
        <strong style="font-size:20px;color:var(--mk-primary);">${{ number_format((float)$nomina->sueldo_neto, 2) }}</strong>
        @if($nomina->subsidio_recibido)
        <br><span class="text-muted small">+ Subsidio estatal: ${{ number_format((float)$nomina->monto_subsidio, 2) }}</span>
        @endif
      </div>

      <div class="row mt-4" style="border-top:1px solid #dee2e6;padding-top:20px;">
        <div class="col-3 text-center"><div style="border-top:1px solid #666;margin:50px 5px 4px;font-size:10px;">DIRECCIÓN</div></div>
        <div class="col-3 text-center"><div style="border-top:1px solid #666;margin:50px 5px 4px;font-size:10px;">ADMINISTRACIÓN</div></div>
        <div class="col-3 text-center"><div style="border-top:1px solid #666;margin:50px 5px 4px;font-size:10px;">REC. HUMANOS</div></div>
        <div class="col-3 text-center"><div style="border-top:1px solid #666;margin:50px 5px 4px;font-size:10px;">EMPLEADO {{ $nomina->empleado_firmo ? '✓' : '' }}</div></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 d-print-none">
    {{-- Acciones operativas — no para director --}}
    @canWrite
    @if($nomina->estatus === 'borrador')
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Nomina.validateHours', $nomina) }}">
          @csrf
          <button class="btn btn-warning w-100"><i class="fas fa-check me-2"></i>Validar Horas (Reloj Checador)</button>
        </form>
      </div>
    </div>
    @endif

    @if($nomina->canRequestSubsidy())
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Nomina.requestSubsidy', $nomina) }}">
          @csrf
          <div class="mb-2"><label class="form-label small">Folio Solicitud Subsidio *</label>
            <input type="text" name="folio_solicitud_subsidio" class="form-control form-control-sm" required placeholder="Folio del oficio a Tesorería estatal">
          </div>
          <button class="btn btn-info w-100 text-white"><i class="fas fa-paper-plane me-2"></i>Solicitar Subsidio Estatal</button>
        </form>
      </div>
    </div>
    @endif

    @if($nomina->estatus === 'subsidio_solicitado')
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Nomina.confirmSubsidy', $nomina) }}">
          @csrf
          <div class="mb-2"><label class="form-label small">Monto Subsidio Recibido *</label>
            <div class="input-group input-group-sm"><span class="input-group-text">$</span>
              <input type="number" name="monto_subsidio" class="form-control" step="0.01" min="0" required>
            </div>
          </div>
          <button class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Confirmar Subsidio Recibido</button>
        </form>
      </div>
    </div>
    @endif
    @endcanWrite

    {{-- Autorizar Pago — exclusivo Dirección --}}
    @if($nomina->canAuthorizePayment() && in_array(auth()->user()->personal?->rol_clave, ['director','director_admin','admin']))
    <div class="content-card mb-3" style="border:1.5px solid var(--mk-primary);background:rgba(var(--mk-primary-rgb),.03);">
      <div class="card-body">
        <div style="font-size:11px;font-weight:700;color:var(--mk-primary);margin-bottom:8px;letter-spacing:.3px;">
          <i class="fas fa-signature me-1"></i> AUTORIZACIÓN DE DIRECCIÓN
        </div>
        <form method="POST" action="{{ route('ADM.Nomina.authorizePayment', $nomina) }}">
          @csrf
          <button class="btn btn-primary-mk w-100"><i class="fas fa-check-double me-2"></i>Autorizar Pago — Dirección</button>
        </form>
      </div>
    </div>
    @endif

    @canWrite
    @if(in_array($nomina->estatus, ['autorizado','pagado']))
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Nomina.sign', $nomina) }}">
          @csrf
          <button class="btn btn-success w-100"><i class="fas fa-signature me-2"></i>Confirmar Firma del Empleado</button>
        </form>
      </div>
    </div>
    @endif
    @endcanWrite
  </div>
</div>
@endsection
