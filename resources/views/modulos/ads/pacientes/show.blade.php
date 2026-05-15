@extends('layouts.clinical')
@section('title', $patient->full_name)
@section('page-title', 'Expediente 360')

@push('styles')
<style>
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px);
  margin: 0 -24px 20px;
}

/* ── Patient hero ── */
.pat-hero {
  background: linear-gradient(135deg, var(--mk-primary) 0%, var(--mk-primary-dark) 100%);
  border-radius: var(--mk-radius); padding: 22px 28px;
  color: #fff; margin-bottom: 20px; position: relative; overflow: hidden;
  display: flex; align-items: center; gap: 20px;
}
.pat-hero::before {
  content: ''; position: absolute; top: -40px; right: -40px;
  width: 180px; height: 180px; border-radius: 50%;
  background: rgba(255,255,255,.05);
}
.pat-hero::after {
  content: ''; position: absolute; bottom: -60px; right: 80px;
  width: 120px; height: 120px; border-radius: 50%;
  background: rgba(196,168,130,.12);
}
.pat-hero-avatar {
  width: 64px; height: 64px; border-radius: 50%; flex-shrink: 0;
  background: rgba(255,255,255,.2); border: 2px solid rgba(255,255,255,.35);
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; font-weight: 800; color: #fff; letter-spacing: 1px;
  position: relative; z-index: 1;
}
.pat-hero-body { flex: 1; position: relative; z-index: 1; }
.pat-hero-name { font-size: 22px; font-weight: 800; margin: 0 0 4px; line-height: 1.2; }
.pat-hero-meta { font-size: 13px; opacity: .82; }
.pat-hero-actions { position: relative; z-index: 1; }
.hero-badge {
  display: inline-flex; align-items: center;
  padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
  background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
  letter-spacing: .4px; text-transform: uppercase;
}

/* ── Tabs ── */
.mk-tabs-bar {
  display: flex; gap: 2px; background: var(--mk-bg);
  border: 1px solid #dee2e6; border-radius: var(--mk-radius);
  padding: 4px; margin-bottom: 20px; overflow-x: auto;
  scrollbar-width: none;
}
.mk-tabs-bar::-webkit-scrollbar { display: none; }
.mk-tab-btn {
  display: flex; align-items: center; gap: 6px; flex-shrink: 0;
  padding: 7px 14px; border-radius: calc(var(--mk-radius) - 2px);
  font-size: 13px; font-weight: 600; color: var(--mk-text-secondary);
  background: transparent; border: 0; cursor: pointer; transition: all .15s;
  text-decoration: none;
}
.mk-tab-btn:hover { background: rgba(139,26,43,.06); color: var(--mk-primary); }
.mk-tab-btn.active { background: var(--mk-card-bg); color: var(--mk-primary); box-shadow: 0 1px 4px rgba(0,0,0,.08); }
.mk-tab-btn i { font-size: 12px; opacity: .7; }

/* ── Data table inside cards ── */
.detail-table td { font-size: 13px; padding: 7px 0; vertical-align: top; border: 0; }
.detail-table td:first-child { width: 38%; color: var(--mk-text-secondary); font-weight: 500; padding-right: 12px; }
.detail-table td:last-child { font-weight: 600; color: var(--mk-text); }

/* ── Evolution note card ── */
.note-card {
  background: var(--mk-bg); border: 1px solid #e8e8e8;
  border-radius: var(--mk-radius); padding: 14px 16px; margin-bottom: 12px;
  border-left: 3px solid var(--mk-accent);
}
.note-card.signed { border-left-color: var(--mk-success); }

/* ── Empty state ── */
.empty-state { text-align: center; padding: 48px 24px; }
.empty-state i { font-size: 32px; opacity: .3; display: block; margin-bottom: 12px; color: var(--mk-accent); }
.empty-state p { font-size: 13px; color: var(--mk-text-secondary); margin: 0; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div class="wx-stripe"></div>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADS.Pacientes.index') }}">Pacientes</a></li>
      <li class="breadcrumb-item active">{{ $patient->folio }}</li>
    </ol>
  </nav>
</div>

{{-- Patient hero --}}
<div class="pat-hero animate-in">
  <div class="pat-hero-avatar">
    {{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}
  </div>
  <div class="pat-hero-body">
    <div class="pat-hero-name">{{ $patient->full_name }}</div>
    <div class="pat-hero-meta d-flex flex-wrap gap-3">
      <span><i class="fas fa-hashtag me-1" style="opacity:.6;"></i>{{ $patient->folio }}</span>
      <span><i class="fas fa-birthday-cake me-1" style="opacity:.6;"></i>{{ $patient->age }} anos</span>
      <span><i class="fas fa-venus-mars me-1" style="opacity:.6;"></i>{{ $patient->gender === 'M' ? 'Masculino' : ($patient->gender === 'F' ? 'Femenino' : 'No binario') }}</span>
      @if($patient->primary_diagnosis_cie10)
        <span><i class="fas fa-stethoscope me-1" style="opacity:.6;"></i>{{ $patient->primary_diagnosis_cie10 }}</span>
      @endif
    </div>
    <div class="mt-2">
      @switch($patient->status)
        @case('active')
          <span class="hero-badge" style="background:rgba(62,142,94,.25);border-color:rgba(62,142,94,.4);">Internado</span>@break
        @case('discharged')
          <span class="hero-badge">Alta</span>@break
        @case('lead')
          <span class="hero-badge" style="background:rgba(200,138,58,.25);border-color:rgba(200,138,58,.4);">Prospecto</span>@break
        @case('scheduled')
          <span class="hero-badge" style="background:rgba(13,202,240,.2);border-color:rgba(13,202,240,.35);">Programado</span>@break
        @case('follow_up')
          <span class="hero-badge" style="background:rgba(111,66,193,.2);border-color:rgba(111,66,193,.35);">Seguimiento</span>@break
        @default
          <span class="hero-badge">{{ ucfirst($patient->status) }}</span>
      @endswitch
    </div>
  </div>
  <div class="pat-hero-actions">
    @canWrite
    <a href="{{ route('ADS.Pacientes.edit', $patient) }}"
       class="btn btn-sm" style="background:rgba(255,255,255,.18);color:#fff;border:1px solid rgba(255,255,255,.3);">
      <i class="fas fa-pen me-1"></i>Editar
    </a>
    @endcanWrite
  </div>
</div>

{{-- Tabs --}}
<div class="mk-tabs-bar animate-in animate-delay-1" id="patTabs">
  <button class="mk-tab-btn active" onclick="showTab('overview', this)">
    <i class="fas fa-id-card"></i>General
  </button>
  <button class="mk-tab-btn" onclick="showTab('vitals', this)">
    <i class="fas fa-heartbeat"></i>Signos Vitales
  </button>
  <button class="mk-tab-btn" onclick="showTab('sessions', this)">
    <i class="fas fa-comments"></i>Sesiones
  </button>
  <button class="mk-tab-btn" onclick="showTab('notes', this)">
    <i class="fas fa-file-medical"></i>Notas Evolucion
  </button>
  <button class="mk-tab-btn" onclick="showTab('plan', this)">
    <i class="fas fa-clipboard-check"></i>Plan Tratamiento
  </button>
  <button class="mk-tab-btn" onclick="showTab('finance', this)">
    <i class="fas fa-file-invoice-dollar"></i>Finanzas
  </button>
</div>

{{-- Tab: General --}}
<div id="tab-overview" class="tab-pane animate-in animate-delay-1">
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="content-card">
        <div class="card-header-custom">
          <h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5>
        </div>
        <div class="card-body">
          <table class="detail-table w-100">
            <tr><td>CURP</td><td>{{ $patient->curp ?? '--' }}</td></tr>
            <tr><td>Nacimiento</td><td>{{ $patient->birth_date?->format('d/m/Y') }} ({{ $patient->age }} anos)</td></tr>
            <tr><td>Tipo de sangre</td><td>{{ $patient->blood_type ?? '--' }}</td></tr>
            <tr><td>Alergias</td><td>{{ $patient->allergies ?? 'Sin alergias conocidas' }}</td></tr>
            <tr><td>Telefono</td><td>{{ $patient->phone ?? '--' }}</td></tr>
            <tr><td>Direccion</td><td>{{ trim(($patient->address ?? '') . ', ' . ($patient->city ?? '') . ' ' . ($patient->state ?? '') . ' ' . ($patient->zip ?? ''), ', ') ?: '--' }}</td></tr>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-phone-alt me-2 text-muted"></i>Contacto de Emergencia</h5>
        </div>
        <div class="card-body">
          <table class="detail-table w-100">
            <tr><td>Nombre</td><td>{{ $patient->emergency_contact_name ?? '--' }}</td></tr>
            <tr><td>Parentesco</td><td>{{ $patient->emergency_contact_relationship ?? '--' }}</td></tr>
            <tr><td>Telefono</td><td>{{ $patient->emergency_phone ?? '--' }}</td></tr>
          </table>
        </div>
      </div>

      @if($patient->activeAdmission)
      <div class="content-card">
        <div class="card-header-custom">
          <h5><i class="fas fa-bed me-2 text-muted"></i>Admision Actual</h5>
        </div>
        <div class="card-body">
          <table class="detail-table w-100">
            <tr><td>Cama</td><td><strong>{{ $patient->activeAdmission->bed_number }}</strong></td></tr>
            <tr><td>Fecha ingreso</td><td>{{ $patient->activeAdmission->admission_date?->format('d/m/Y') ?? '--' }}</td></tr>
            <tr><td>Dias de estancia</td><td>{{ $patient->activeAdmission->stay_days }} dias</td></tr>
            <tr><td>Tipo</td><td>{{ ucfirst($patient->activeAdmission->admission_type) }}</td></tr>
          </table>
        </div>
      </div>
      @endif
    </div>

    @if($patient->pre_diagnosis_notes)
    <div class="col-12">
      <div class="content-card">
        <div class="card-header-custom">
          <h5><i class="fas fa-stethoscope me-2 text-muted"></i>Notas Diagnosticas</h5>
        </div>
        <div class="card-body">
          <p style="font-size:13px;white-space:pre-line;margin:0;color:var(--mk-text);">{{ $patient->pre_diagnosis_notes }}</p>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>

{{-- Tab: Signos Vitales --}}
<div id="tab-vitals" class="tab-pane" style="display:none;">
  <div class="content-card">
    <div class="card-header-custom">
      <h5><i class="fas fa-heartbeat me-2 text-muted"></i>Historial de Signos Vitales</h5>
      @canWrite
      <a href="{{ route('MED.SignosVitales.create', ['patient_id' => $patient->id]) }}"
         class="btn btn-sm btn-primary-mk">
        <i class="fas fa-plus me-1"></i>Registrar
      </a>
      @endcanWrite
    </div>
    <div class="card-body p-0">
      <div class="table-container">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>Fecha</th><th>Temp</th><th>PA</th><th>FC</th>
              <th>FR</th><th>SpO2</th><th>Peso</th><th>Glucosa</th><th>Registro</th>
            </tr>
          </thead>
          <tbody>
            @forelse($patient->vitalSigns as $vs)
            <tr class="{{ $vs->is_alert_triggered ? 'table-danger' : '' }}">
              <td style="font-size:12px;">{{ $vs->recorded_at->format('d/m H:i') }}</td>
              <td>{{ $vs->temperature }}&deg;C</td>
              <td>{{ $vs->blood_pressure ?? '--' }}</td>
              <td>{{ $vs->heart_rate }} bpm</td>
              <td>{{ $vs->respiratory_rate }} rpm</td>
              <td>{{ $vs->oxygen_saturation }}%</td>
              <td>{{ $vs->weight }} kg</td>
              <td>{{ $vs->glucose_level }} mg/dL</td>
              <td style="font-size:12px;color:var(--mk-text-secondary);">{{ $vs->recordedBy->name ?? '--' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="py-4">
                <div class="empty-state">
                  <i class="fas fa-heartbeat"></i>
                  <p>Sin registros de signos vitales.</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Sesiones --}}
<div id="tab-sessions" class="tab-pane" style="display:none;">
  <div class="content-card">
    <div class="card-header-custom">
      <h5><i class="fas fa-comments me-2 text-muted"></i>Sesiones de Terapia</h5>
      @canWrite
      <a href="{{ route('CLI.Sesiones.create', ['patient_id' => $patient->id]) }}"
         class="btn btn-sm btn-primary-mk">
        <i class="fas fa-plus me-1"></i>Nueva
      </a>
      @endcanWrite
    </div>
    <div class="card-body p-0">
      <div class="table-container">
        <table class="table mk-table mb-0">
          <thead>
            <tr><th>Fecha</th><th>Tipo</th><th>Terapeuta</th><th>Duracion</th><th>Estado</th></tr>
          </thead>
          <tbody>
            @forelse($patient->therapySessions as $session)
            <tr>
              <td style="font-size:12px;">{{ $session->session_date->format('d/m/Y H:i') }}</td>
              <td>{{ ucfirst($session->session_type) }}</td>
              <td style="font-size:12px;color:var(--mk-text-secondary);">{{ $session->therapist->name ?? '--' }}</td>
              <td>{{ $session->duration_minutes }} min</td>
              <td>
                @if($session->status === 'completed')
                  <span class="mk-badge b-activo">Completada</span>
                @else
                  <span class="mk-badge b-pendiente">{{ ucfirst($session->status) }}</span>
                @endif
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="py-4">
                <div class="empty-state">
                  <i class="fas fa-comments"></i>
                  <p>Sin sesiones registradas.</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Notas Evolucion --}}
<div id="tab-notes" class="tab-pane" style="display:none;">
  <div class="content-card">
    <div class="card-header-custom">
      <h5><i class="fas fa-file-medical me-2 text-muted"></i>Notas de Evolucion</h5>
      @canWrite
      <a href="{{ route('CLI.Notas.create', ['patient_id' => $patient->id]) }}"
         class="btn btn-sm btn-primary-mk">
        <i class="fas fa-plus me-1"></i>Nueva
      </a>
      @endcanWrite
    </div>
    <div class="card-body">
      @forelse($patient->evolutionNotes as $note)
      <div class="note-card {{ $note->is_signed ? 'signed' : '' }}">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div>
            <span style="font-size:13px;font-weight:700;color:var(--mk-text);">
              {{ ucfirst(str_replace('_', ' ', $note->note_type)) }}
            </span>
            <span style="font-size:12px;color:var(--mk-text-secondary);margin-left:8px;">
              {{ $note->note_date->format('d/m/Y H:i') }}
            </span>
          </div>
          @if($note->is_signed)
            <span class="mk-badge b-activo"><i class="fas fa-lock me-1"></i>Firmada</span>
          @else
            <span class="mk-badge b-pendiente">Sin firmar</span>
          @endif
        </div>
        <div style="font-size:13px;color:var(--mk-text);">
          @if($note->subjective)<p class="mb-1"><strong>S:</strong> {{ Str::limit($note->subjective, 150) }}</p>@endif
          @if($note->objective)<p class="mb-1"><strong>O:</strong> {{ Str::limit($note->objective, 150) }}</p>@endif
          @if($note->assessment)<p class="mb-1"><strong>A:</strong> {{ Str::limit($note->assessment, 150) }}</p>@endif
          @if($note->plan)<p class="mb-0"><strong>P:</strong> {{ Str::limit($note->plan, 150) }}</p>@endif
        </div>
        <div class="mt-2" style="font-size:11px;color:var(--mk-text-secondary);">
          <i class="fas fa-user me-1"></i>{{ $note->author->name }}
        </div>
      </div>
      @empty
      <div class="empty-state">
        <i class="fas fa-file-medical"></i>
        <p>Sin notas de evolucion registradas.</p>
      </div>
      @endforelse
    </div>
  </div>
</div>

{{-- Tab: Plan de Tratamiento --}}
<div id="tab-plan" class="tab-pane" style="display:none;">
  @if($patient->activeTreatmentPlan)
  @php $plan = $patient->activeTreatmentPlan; @endphp
  <div class="content-card">
    <div class="card-header-custom">
      <h5><i class="fas fa-clipboard-check me-2 text-muted"></i>Plan de Tratamiento Activo</h5>
      <span class="mk-badge b-activo">{{ ucfirst($plan->status) }}</span>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div style="font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-light);margin-bottom:6px;">
            Plan Farmacologico
          </div>
          <p style="font-size:13px;white-space:pre-line;color:var(--mk-text);">{{ $plan->pharmacological_plan ?? '--' }}</p>
        </div>
        <div class="col-md-6">
          <div style="font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-light);margin-bottom:6px;">
            Plan Psicologico
          </div>
          <p style="font-size:13px;white-space:pre-line;color:var(--mk-text);">{{ $plan->psychological_plan ?? '--' }}</p>
        </div>
        <div class="col-md-6">
          <div style="font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-light);margin-bottom:6px;">
            Plan de Enfermeria
          </div>
          <p style="font-size:13px;white-space:pre-line;color:var(--mk-text);">{{ $plan->nursing_plan ?? '--' }}</p>
        </div>
        <div class="col-md-6">
          <div style="font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-light);margin-bottom:6px;">
            Plan Nutricional
          </div>
          <p style="font-size:13px;white-space:pre-line;color:var(--mk-text);">{{ $plan->nutritional_plan ?? '--' }}</p>
        </div>
      </div>
    </div>
  </div>
  @else
  <div class="content-card">
    <div class="card-body">
      <div class="empty-state">
        <i class="fas fa-clipboard"></i>
        <p>No hay plan de tratamiento activo.</p>
        @canWrite
        <a href="{{ route('CLI.Planes.create', ['patient_id' => $patient->id]) }}"
           class="btn btn-primary-mk mt-3">
          <i class="fas fa-plus me-1"></i>Crear Plan
        </a>
        @endcanWrite
      </div>
    </div>
  </div>
  @endif
</div>

{{-- Tab: Finanzas --}}
<div id="tab-finance" class="tab-pane" style="display:none;">
  <div class="content-card">
    <div class="card-header-custom">
      <h5><i class="fas fa-file-invoice-dollar me-2 text-muted"></i>Recibos</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-container">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>Folio</th><th>Concepto</th><th>Monto</th>
              <th>Metodo</th><th>Estado</th><th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            @forelse($patient->receipts as $receipt)
            <tr>
              <td style="font-weight:700;color:var(--mk-primary);">{{ $receipt->receipt_folio }}</td>
              <td style="font-size:13px;">{{ $receipt->concept }}</td>
              <td style="font-weight:600;">{{ $receipt->formatted_amount }}</td>
              <td style="font-size:12px;color:var(--mk-text-secondary);">{{ ucfirst($receipt->payment_method) }}</td>
              <td>
                @if($receipt->status === 'paid')
                  <span class="mk-badge b-activo">Pagado</span>
                @else
                  <span class="mk-badge b-pendiente">Pendiente</span>
                @endif
              </td>
              <td style="font-size:12px;color:var(--mk-text-secondary);">{{ $receipt->payment_date?->format('d/m/Y') ?? '--' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="py-4">
                <div class="empty-state">
                  <i class="fas fa-file-invoice-dollar"></i>
                  <p>Sin recibos registrados.</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
function showTab(name, btn) {
  document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.mk-tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).style.display = '';
  btn.classList.add('active');
}
</script>
@endpush

@endsection
