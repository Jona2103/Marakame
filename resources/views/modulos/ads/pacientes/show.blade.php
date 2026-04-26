@extends('layouts.clinical')

@section('title', $patient->full_name)
@section('page-title', 'Expediente 360°')

@section('content')
<!-- Patient Header -->
<div class="patient-header">
  <div class="patient-avatar">{{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}</div>
  <div class="flex-grow-1">
    <h2 style="font-size:20px;font-weight:700;margin:0;">{{ $patient->full_name }}</h2>
    <div style="font-size:13px;opacity:0.85;">
      {{ $patient->folio }} · {{ $patient->age }} años · {{ $patient->gender === 'M' ? 'Masculino' : 'Femenino' }}
      @if($patient->primary_diagnosis_cie10)
        · <strong>{{ $patient->primary_diagnosis_cie10 }}</strong>
      @endif
    </div>
    <div class="mt-1">
      @switch($patient->status)
        @case('active')<span class="badge bg-success">Internado</span>@break
        @case('discharged')<span class="badge bg-secondary">Alta</span>@break
        @case('lead')<span class="badge bg-warning text-dark">Prospecto</span>@break
        @default<span class="badge bg-info">{{ ucfirst($patient->status) }}</span>
      @endswitch
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('ADS.Pacientes.edit', $patient) }}" class="btn btn-sm btn-light"><i class="fas fa-pen me-1"></i>Editar</a>
  </div>
</div>

<!-- Tabs -->
<ul class="nav mk-tabs mb-4" id="patientTabs" role="tablist">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-overview">General</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-vitals">Signos Vitales</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-sessions">Sesiones</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-notes">Notas Evolución</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-plan">Plan Tratamiento</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-finance">Finanzas</a></li>
</ul>

<div class="tab-content">
  <!-- Overview Tab -->
  <div class="tab-pane fade show active" id="tab-overview">
    <div class="row g-3">
      <div class="col-lg-6">
        <div class="content-card">
          <div class="card-header-custom"><h5><i class="fas fa-id-card me-2 text-muted"></i>Datos Personales</h5></div>
          <div class="card-body">
            <table class="table table-sm mb-0" style="font-size:13px;">
              <tr><td class="text-muted" style="width:40%;">CURP</td><td><strong>{{ $patient->curp ?? '—' }}</strong></td></tr>
              <tr><td class="text-muted">Nacimiento</td><td>{{ $patient->birth_date?->format('d/m/Y') }} ({{ $patient->age }} años)</td></tr>
              <tr><td class="text-muted">Tipo Sangre</td><td>{{ $patient->blood_type ?? '—' }}</td></tr>
              <tr><td class="text-muted">Alergias</td><td>{{ $patient->allergies ?? 'Sin alergias conocidas' }}</td></tr>
              <tr><td class="text-muted">Teléfono</td><td>{{ $patient->phone ?? '—' }}</td></tr>
              <tr><td class="text-muted">Dirección</td><td>{{ $patient->address ?? '—' }}, {{ $patient->city }} {{ $patient->state }} {{ $patient->zip }}</td></tr>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="content-card">
          <div class="card-header-custom"><h5><i class="fas fa-phone-alt me-2 text-muted"></i>Contacto de Emergencia</h5></div>
          <div class="card-body">
            <table class="table table-sm mb-0" style="font-size:13px;">
              <tr><td class="text-muted" style="width:40%;">Nombre</td><td><strong>{{ $patient->emergency_contact_name ?? '—' }}</strong></td></tr>
              <tr><td class="text-muted">Parentesco</td><td>{{ $patient->emergency_contact_relationship ?? '—' }}</td></tr>
              <tr><td class="text-muted">Teléfono</td><td>{{ $patient->emergency_phone ?? '—' }}</td></tr>
            </table>
          </div>
        </div>

        @if($patient->activeAdmission)
        <div class="content-card mt-3">
          <div class="card-header-custom"><h5><i class="fas fa-bed me-2 text-muted"></i>Admisión Actual</h5></div>
          <div class="card-body">
            <table class="table table-sm mb-0" style="font-size:13px;">
              <tr><td class="text-muted" style="width:40%;">Cama</td><td><strong>{{ $patient->activeAdmission->bed_number }}</strong></td></tr>
              <tr><td class="text-muted">Ingreso</td><td>{{ $patient->activeAdmission->admission_date?->format('d/m/Y') ?? '—' }}</td></tr>
              <tr><td class="text-muted">Días Estancia</td><td>{{ $patient->activeAdmission->stay_days }} días</td></tr>
              <tr><td class="text-muted">Tipo</td><td>{{ ucfirst($patient->activeAdmission->admission_type) }}</td></tr>
            </table>
          </div>
        </div>
        @endif
      </div>

      @if($patient->pre_diagnosis_notes)
      <div class="col-12">
        <div class="content-card">
          <div class="card-header-custom"><h5><i class="fas fa-stethoscope me-2 text-muted"></i>Notas Diagnósticas</h5></div>
          <div class="card-body">
            <p style="font-size:13px;white-space:pre-line;">{{ $patient->pre_diagnosis_notes }}</p>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>

  <!-- Vitals Tab -->
  <div class="tab-pane fade" id="tab-vitals">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-heartbeat me-2 text-muted"></i>Historial de Signos Vitales</h5>
        <a href="{{ route('MED.SignosVitales.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-primary-mk"><i class="fas fa-plus me-1"></i>Registrar</a>
      </div>
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead><tr><th>Fecha</th><th>Temp</th><th>PA</th><th>FC</th><th>FR</th><th>SpO2</th><th>Peso</th><th>Glucosa</th><th>Registrado por</th></tr></thead>
            <tbody>
              @forelse($patient->vitalSigns as $vs)
              <tr class="{{ $vs->is_alert_triggered ? 'table-danger' : '' }}">
                <td>{{ $vs->recorded_at->format('d/m H:i') }}</td>
                <td>{{ $vs->temperature }}°C</td>
                <td>{{ $vs->blood_pressure ?? '—' }}</td>
                <td>{{ $vs->heart_rate }} bpm</td>
                <td>{{ $vs->respiratory_rate }} rpm</td>
                <td>{{ $vs->oxygen_saturation }}%</td>
                <td>{{ $vs->weight }} kg</td>
                <td>{{ $vs->glucose_level }} mg/dL</td>
                <td>{{ $vs->recordedBy->name ?? '—' }}</td>
              </tr>
              @empty
              <tr><td colspan="9" class="text-center py-3 text-muted">Sin registros de signos vitales.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Sessions Tab -->
  <div class="tab-pane fade" id="tab-sessions">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-comments me-2 text-muted"></i>Sesiones de Terapia</h5>
        <a href="{{ route('CLI.Sesiones.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-primary-mk"><i class="fas fa-plus me-1"></i>Nueva</a>
      </div>
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead><tr><th>Fecha</th><th>Tipo</th><th>Terapeuta</th><th>Duración</th><th>Estado</th></tr></thead>
            <tbody>
              @forelse($patient->therapySessions as $session)
              <tr>
                <td>{{ $session->session_date->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($session->session_type) }}</td>
                <td>{{ $session->therapist->name ?? '—' }}</td>
                <td>{{ $session->duration_minutes }} min</td>
                <td>
                  <span class="badge badge-status {{ $session->status === 'completed' ? 'badge-active' : 'badge-pending' }}">
                    {{ ucfirst($session->status) }}
                  </span>
                </td>
              </tr>
              @empty
              <tr><td colspan="5" class="text-center py-3 text-muted">Sin sesiones registradas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Notes Tab -->
  <div class="tab-pane fade" id="tab-notes">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-file-medical me-2 text-muted"></i>Notas de Evolución</h5>
        <a href="{{ route('CLI.Notas.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-primary-mk"><i class="fas fa-plus me-1"></i>Nueva</a>
      </div>
      <div class="card-body">
        @forelse($patient->evolutionNotes as $note)
        <div class="wixarika-accent p-3 mb-3 rounded" style="background:var(--mk-bg);">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <strong>{{ ucfirst(str_replace('_', ' ', $note->note_type)) }}</strong>
              <span class="text-muted ms-2">{{ $note->note_date->format('d/m/Y H:i') }}</span>
            </div>
            <div>
              @if($note->is_signed)
                <span class="badge bg-success"><i class="fas fa-lock me-1"></i>Firmada</span>
              @else
                <span class="badge bg-warning text-dark">Sin firmar</span>
              @endif
            </div>
          </div>
          <div style="font-size:13px;">
            @if($note->subjective)<p class="mb-1"><strong>S:</strong> {{ Str::limit($note->subjective, 150) }}</p>@endif
            @if($note->objective)<p class="mb-1"><strong>O:</strong> {{ Str::limit($note->objective, 150) }}</p>@endif
            @if($note->assessment)<p class="mb-1"><strong>A:</strong> {{ Str::limit($note->assessment, 150) }}</p>@endif
            @if($note->plan)<p class="mb-0"><strong>P:</strong> {{ Str::limit($note->plan, 150) }}</p>@endif
          </div>
          <div class="mt-2 text-muted" style="font-size:12px;">
            <i class="fas fa-user me-1"></i>{{ $note->author->name }}
          </div>
        </div>
        @empty
        <div class="text-center py-4 text-muted">Sin notas de evolución.</div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Treatment Plan Tab -->
  <div class="tab-pane fade" id="tab-plan">
    @if($patient->activeTreatmentPlan)
    @php $plan = $patient->activeTreatmentPlan; @endphp
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-clipboard-check me-2 text-muted"></i>Plan de Tratamiento Activo</h5>
        <span class="badge bg-success">{{ ucfirst($plan->status) }}</span>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase" style="font-size:11px;">Plan Farmacológico</h6>
            <p style="font-size:13px;white-space:pre-line;">{{ $plan->pharmacological_plan ?? '—' }}</p>
          </div>
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase" style="font-size:11px;">Plan Psicológico</h6>
            <p style="font-size:13px;white-space:pre-line;">{{ $plan->psychological_plan ?? '—' }}</p>
          </div>
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase" style="font-size:11px;">Plan de Enfermería</h6>
            <p style="font-size:13px;white-space:pre-line;">{{ $plan->nursing_plan ?? '—' }}</p>
          </div>
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase" style="font-size:11px;">Plan Nutricional</h6>
            <p style="font-size:13px;white-space:pre-line;">{{ $plan->nutritional_plan ?? '—' }}</p>
          </div>
        </div>
      </div>
    </div>
    @else
    <div class="text-center py-5">
      <i class="fas fa-clipboard fa-3x text-muted mb-3"></i>
      <p class="text-muted">No hay plan de tratamiento activo.</p>
      <a href="{{ route('CLI.Planes.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary-mk"><i class="fas fa-plus me-1"></i>Crear Plan</a>
    </div>
    @endif
  </div>

  <!-- Finance Tab -->
  <div class="tab-pane fade" id="tab-finance">
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-file-invoice-dollar me-2 text-muted"></i>Recibos</h5></div>
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead><tr><th>Folio</th><th>Concepto</th><th>Monto</th><th>Método</th><th>Estado</th><th>Fecha</th></tr></thead>
            <tbody>
              @forelse($patient->receipts as $receipt)
              <tr>
                <td><strong>{{ $receipt->receipt_folio }}</strong></td>
                <td>{{ $receipt->concept }}</td>
                <td>{{ $receipt->formatted_amount }}</td>
                <td>{{ ucfirst($receipt->payment_method) }}</td>
                <td>
                  <span class="badge badge-status {{ $receipt->status === 'paid' ? 'badge-active' : 'badge-pending' }}">
                    {{ $receipt->status === 'paid' ? 'Pagado' : 'Pendiente' }}
                  </span>
                </td>
                <td>{{ $receipt->payment_date?->format('d/m/Y') ?? '—' }}</td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center py-3 text-muted">Sin recibos registrados.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
