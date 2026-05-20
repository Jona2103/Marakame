@extends('layouts.clinical')
@section('title', 'Protocolo Dtox — ' . $detox->patient->full_name)
@section('page-title', 'Departamento Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Protocolo de Desintoxicación</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.Detox.index') }}">Desintoxicación</a></li>
          <li class="breadcrumb-item active">{{ $detox->patient->full_name }}</li>
        </ol>
      </nav>
    </div>
    @if(!$detox->esta_completado)
    @php $puedesCerrar = now()->gte($detox->inicio_detox->copy()->addHours(24)); @endphp
    @if($puedesCerrar)
    <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalCerrar">
      <i class="fas fa-check-circle me-1"></i>Cerrar protocolo
    </button>
    @else
    @php $horasCumplidas = (int) $detox->inicio_detox->diffInHours(now()); @endphp
    <span class="badge bg-warning text-dark" style="font-size:12px;padding:7px 12px;" title="Mínimo 24 h de protocolo">
      <i class="fas fa-clock me-1"></i>{{ $horasCumplidas }}h / 24h — aún no se puede cerrar
    </span>
    @endif
    @else
    <span class="badge estado-badge estado-{{ $detox->estado }}" style="font-size:13px;padding:7px 14px;">
      {{ $detox->etiqueta_estado }}
    </span>
    @endif
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger mb-3">{{ session('error') }}</div>
@endif

{{-- ── Tarjeta de paciente y estado ────────────────────────── --}}
<div class="row g-3 mb-3">
  <div class="col-md-8">
    <div class="content-card h-100">
      <div class="mk-section-header"><span class="mk-dot"></span>Paciente</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="mk-label">Nombre</div>
            <div class="fw-semibold">
              <a href="{{ route('ADS.Pacientes.show', $detox->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $detox->patient->full_name }}
              </a>
            </div>
            <div style="font-size:12px;color:#888;">Folio: {{ $detox->patient->folio }}</div>
          </div>
          <div class="col-md-3">
            <div class="mk-label">Unidad</div>
            <div>{{ \App\Models\ProtocoloDesintoxicacion::UNIDADES[$detox->unidad] }}</div>
            @if($detox->cama)<div style="font-size:12px;color:#888;">Cama: {{ $detox->cama }}</div>@endif
          </div>
          <div class="col-md-3">
            <div class="mk-label">Estado</div>
            <span class="estado-badge estado-{{ $detox->estado }}">{{ $detox->etiqueta_estado }}</span>
          </div>
          <div class="col-md-6">
            <div class="mk-label">Sustancias</div>
            <div style="font-size:12px;">{{ $detox->sustancias_texto }}</div>
          </div>
          <div class="col-md-3">
            <div class="mk-label">Inicio Dtox</div>
            <div style="font-size:12px;">{{ $detox->inicio_detox->format('d/m/Y H:i') }}</div>
          </div>
          <div class="col-md-3">
            <div class="mk-label">Fin Dtox</div>
            <div style="font-size:12px;">{{ $detox->fin_detox?->format('d/m/Y H:i') ?? '—' }}</div>
          </div>
          @if($detox->observaciones_ingreso)
          <div class="col-12">
            <div class="mk-label">Observaciones de ingreso</div>
            <div style="font-size:12px;">{{ $detox->observaciones_ingreso }}</div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- ── Contador ─────────────────────────────────────── --}}
  <div class="col-md-4">
    <div class="content-card h-100 text-center d-flex flex-column justify-content-center">
      <div class="mk-section-header"><span class="mk-dot"></span>Tiempo transcurrido</div>
      <div class="card-body d-flex flex-column align-items-center justify-content-center">
        <div id="contador-horas" style="font-size:3rem;font-weight:700;color:var(--mk-primary);line-height:1;">
          {{ number_format($detox->horas_transcurridas, 1) }}
        </div>
        <div style="font-size:13px;color:#888;margin-top:4px;">horas desde el ingreso</div>
        @php
          $pct = min(100, ($detox->horas_transcurridas / 24) * 100);
          $color = $pct >= 100 ? '#2e7d32' : ($pct >= 75 ? '#f57f17' : 'var(--mk-primary)');
        @endphp
        <div style="width:100%;margin-top:12px;">
          <div style="background:#f5f5f5;border-radius:20px;height:10px;overflow:hidden;">
            <div style="width:{{ $pct }}%;background:{{ $color }};height:100%;border-radius:20px;transition:width .5s;"></div>
          </div>
          <div style="font-size:11px;color:#888;margin-top:4px;">
            @if($detox->horas_transcurridas >= 24)
              <i class="fas fa-check-circle text-success"></i> Supera las 24 horas de monitoreo
            @else
              {{ number_format(24 - $detox->horas_transcurridas, 1) }} horas restantes de monitoreo
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Contrato de nicotina ─────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Contrato Libre de Nicotina</div>
  <div class="card-body">
    @if($detox->esta_completado)
      <div style="font-size:13px;">
        @if($detox->nicotina_contrato)
          <i class="fas fa-file-signature text-success me-1"></i>
          Contrato firmado el {{ $detox->nicotina_contrato_fecha?->format('d/m/Y') ?? '—' }}
        @else
          <span class="text-muted">No aplica / No firmado</span>
        @endif
      </div>
    @else
      @canWrite
      <form method="POST" action="{{ route('MED.Detox.nicotina', $detox) }}" class="row g-3 align-items-end">
        @csrf @method('PATCH')
        <div class="col-md-5">
          <label class="mk-check-label">
            <input type="checkbox" name="nicotina_contrato" value="1" id="nicotinaCheckShow"
              {{ $detox->nicotina_contrato ? 'checked' : '' }}>
            <span>El paciente firmó el Contrato Libre de Nicotina</span>
          </label>
        </div>
        <div class="col-md-3" id="nicotinaFechaShow" style="{{ $detox->nicotina_contrato ? '' : 'display:none;' }}">
          <label class="mk-label">Fecha de firma</label>
          <input type="date" name="nicotina_contrato_fecha" class="form-control form-control-sm"
            value="{{ $detox->nicotina_contrato_fecha?->format('Y-m-d') ?? now()->format('Y-m-d') }}">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-sm btn-outline-mk">Guardar</button>
        </div>
      </form>
      @endcanWrite
    @endif
  </div>
</div>

{{-- ── Timeline de signos vitales ───────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header d-flex justify-content-between align-items-center" style="padding-right:1rem;">
    <div><span class="mk-dot"></span>Monitoreo de Signos Vitales</div>
    @if(!$detox->esta_completado)
    @canWrite
    <a href="{{ route('MED.SignosVitales.create', ['patient_id' => $detox->patient_id, 'protocolo_detox_id' => $detox->id]) }}"
       class="btn btn-sm" style="background:#fff;color:var(--mk-primary);border:1px solid rgba(255,255,255,.4);font-size:12px;">
      <i class="fas fa-plus me-1"></i>Registrar
    </a>
    @endcanWrite
    @endif
  </div>
  <div class="card-body p-0">
    @if($detox->signosVitales->isNotEmpty())
    <div style="overflow-x:auto;">
      <table class="table mk-table mb-0" style="min-width:800px;">
        <thead>
          <tr>
            <th>Fecha / Hora</th>
            <th>T.A.</th>
            <th>F.C.</th>
            <th>F.R.</th>
            <th>Temp.</th>
            <th>SpO₂</th>
            <th>Peso</th>
            <th>Glucosa</th>
            <th>Dolor</th>
            <th style="width:30px;"></th>
            <th>Registró</th>
          </tr>
        </thead>
        <tbody>
          @foreach($detox->signosVitales as $vs)
          <tr class="{{ $vs->is_alert_triggered ? 'row-alert' : '' }}">
            <td style="white-space:nowrap;font-size:12px;">
              {{ $vs->recorded_at->format('d/m H:i') }}
              <div style="font-size:10px;color:#aaa;">
                +{{ number_format($detox->inicio_detox->diffInMinutes($vs->recorded_at) / 60, 1) }}h
              </div>
            </td>
            <td>{{ $vs->blood_pressure ?? '—' }}</td>
            <td>{{ $vs->heart_rate ? $vs->heart_rate . ' bpm' : '—' }}</td>
            <td>{{ $vs->respiratory_rate ? $vs->respiratory_rate . ' rpm' : '—' }}</td>
            <td>{{ $vs->temperature ? $vs->temperature . '°C' : '—' }}</td>
            <td>{{ $vs->oxygen_saturation ? $vs->oxygen_saturation . '%' : '—' }}</td>
            <td>{{ $vs->weight ? $vs->weight . ' kg' : '—' }}</td>
            <td>{{ $vs->glucose_level ? $vs->glucose_level . ' mg/dL' : '—' }}</td>
            <td>{{ $vs->pain_scale ?? '—' }}</td>
            <td>
              @if($vs->is_alert_triggered)
                <i class="fas fa-triangle-exclamation text-danger" title="Alerta clínica"></i>
              @endif
            </td>
            <td style="font-size:11px;color:#888;">{{ $vs->recordedBy?->name ?? '—' }}</td>
          </tr>
          @if($vs->observations)
          <tr style="background:#fafafa;">
            <td></td>
            <td colspan="10" style="font-size:11px;color:#666;padding-top:2px;padding-bottom:4px;">
              <i class="fas fa-comment-alt me-1 text-muted"></i>{{ $vs->observations }}
            </td>
          </tr>
          @endif
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="text-center py-4 text-muted" style="font-size:13px;">
      <i class="fas fa-heartbeat me-2"></i>Sin registros de signos vitales aún.
    </div>
    @endif
  </div>
</div>

{{-- ── Registro de medicamentos controlados ─────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header d-flex justify-content-between align-items-center" style="padding-right:1rem;">
    <div><span class="mk-dot"></span>Medicamentos Administrados</div>
    @if(!$detox->esta_completado)
    @canWrite
    <a href="{{ route('MED.MedicamentoControlado.create', ['patient_id' => $detox->patient_id, 'admission_id' => $detox->admission_id, 'protocolo_detox_id' => $detox->id]) }}"
       class="btn btn-sm" style="background:#fff;color:var(--mk-primary);border:1px solid rgba(255,255,255,.4);font-size:12px;">
      <i class="fas fa-syringe me-1"></i>Registrar
    </a>
    @endcanWrite
    @endif
  </div>
  <div class="card-body p-0">
    @if($detox->medicamentos->isNotEmpty())
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Fecha / Hora</th>
            <th>Medicamento</th>
            <th>Clave</th>
            <th>Presentación</th>
            <th>Cantidad</th>
            <th>Vía</th>
            <th>Autorizó / Administró</th>
          </tr>
        </thead>
        <tbody>
          @foreach($detox->medicamentos as $med)
          <tr>
            <td style="white-space:nowrap;font-size:12px;">
              {{ $med->fecha->format('d/m/Y') }}<br>
              <span class="text-muted">{{ \Carbon\Carbon::parse($med->hora)->format('H:i') }}</span>
            </td>
            <td class="fw-semibold">{{ $med->medicamento }}</td>
            <td>
              <span class="clave-badge clave-{{ $med->clave }}">
                {{ $med->clave }} · {{ $med->clave_texto }}
              </span>
            </td>
            <td>{{ $med->presentacion ?: '—' }}</td>
            <td>{{ $med->cantidad }} {{ $med->unidad_cantidad }}</td>
            <td>
              @if($med->via_administracion)
                <span class="via-badge">{{ $med->via_administracion }}</span>
              @else —
              @endif
            </td>
            <td style="font-size:11px;">
              @if($med->nombre_autorizo)
                <div><i class="fas fa-user-check me-1 text-muted" style="font-size:10px;"></i>{{ $med->nombre_autorizo }}</div>
              @endif
              @if($med->nombre_administro && $med->nombre_administro !== $med->nombre_autorizo)
                <div><i class="fas fa-syringe me-1 text-muted" style="font-size:10px;"></i>{{ $med->nombre_administro }}</div>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="text-center py-4 text-muted" style="font-size:13px;">
      <i class="fas fa-pills me-2"></i>Sin medicamentos registrados.
    </div>
    @endif
  </div>
</div>

{{-- ── Observaciones de egreso ─────────────────────────────── --}}
@if($detox->observaciones_egreso)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Observaciones de egreso de Dtox</div>
  <div class="card-body">
    <p style="font-size:13px;margin-bottom:0;">{{ $detox->observaciones_egreso }}</p>
  </div>
</div>
@endif

{{-- ── Modal cerrar protocolo ───────────────────────────────── --}}
@if(!$detox->esta_completado)
<div class="modal fade" id="modalCerrar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('MED.Detox.completar', $detox) }}">
      @csrf @method('PATCH')
      <div class="modal-content">
        <div class="modal-header" style="background:var(--mk-primary);color:#fff;border-radius:12px 12px 0 0;">
          <h5 class="modal-title">Cerrar Protocolo de Desintoxicación</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="mk-label">Estado final <span class="text-danger">*</span></label>
            <select name="estado" class="form-select" required>
              <option value="completado">Completado — pasa a unidad de tratamiento</option>
              <option value="complicado">Complicado — requirió intervención especial</option>
              <option value="transferido">Transferido — a otro nivel de atención</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="mk-label">Fecha y hora de cierre <span class="text-danger">*</span></label>
            <input type="datetime-local" name="fin_detox" class="form-control" required
              max="{{ now()->format('Y-m-d\TH:i') }}"
              value="{{ now()->format('Y-m-d\TH:i') }}">
            <div class="form-text text-muted" style="font-size:11px;">
              Inicio del protocolo: {{ $detox->inicio_detox->format('d/m/Y H:i') }}
            </div>
          </div>
          <div class="mb-3">
            <label class="mk-label">Observaciones de egreso</label>
            <textarea name="observaciones_egreso" class="form-control" rows="3"
              placeholder="Estado del paciente al egresar de Dtox, indicaciones para la unidad de tratamiento..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-mk" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary-mk">
            <i class="fas fa-check me-1"></i>Cerrar protocolo
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endif

@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px;
  }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .mk-table th, .mk-table td { border:0.5px solid rgba(123,28,46,0.1);padding:6px 10px;vertical-align:middle;font-size:13px; }
  .mk-table thead th { border-bottom:1px solid rgba(123,28,46,0.2); }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }

  .row-alert { background: #fff5f5; }
  .row-alert td { border-color: rgba(220,53,69,0.2) !important; }

  .estado-badge { display:inline-block;font-size:11px;padding:3px 10px;border-radius:12px;font-weight:600; }
  .estado-activo      { background:var(--mk-light);color:var(--mk-primary); }
  .estado-completado  { background:#e8f5e9;color:#2e7d32; }
  .estado-complicado  { background:#fce4ec;color:#c62828; }
  .estado-transferido { background:#fff8e1;color:#f57f17; }

  .clave-badge { display:inline-block;font-size:11px;font-weight:600;padding:2px 8px;border-radius:10px; }
  .clave-1 { background:#e8f5e9;color:#2e7d32; }
  .clave-2 { background:#e3f2fd;color:#1565c0; }
  .clave-3 { background:#fff8e1;color:#f57f17; }
  .clave-4 { background:var(--mk-light);color:var(--mk-primary); }
  .clave-5 { background:#f3e5f5;color:#6a1b9a; }

  .via-badge { display:inline-block;font-size:11px;font-weight:600;background:#f5f5f5;color:#444;padding:2px 7px;border-radius:6px;font-family:monospace; }

  .mk-check-label { display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;color:#444; }
  .mk-check-label input[type="checkbox"] { width:16px;height:16px;accent-color:var(--mk-primary);flex-shrink:0; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const nicotinaCheck = document.getElementById('nicotinaCheckShow');
  const nicotinaFecha = document.getElementById('nicotinaFechaShow');

  nicotinaCheck?.addEventListener('change', function () {
    nicotinaFecha.style.display = this.checked ? '' : 'none';
  });
});
</script>
@endpush
