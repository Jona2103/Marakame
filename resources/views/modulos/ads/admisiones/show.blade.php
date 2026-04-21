@extends('layouts.clinical')
@section('title', 'Detalle de Llamada')
@section('page-title', 'Detalle de Registro de Llamada')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Registro de Llamada</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">{{ $llamada->folio ?? '—' }}</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}"
         class="btn btn-sm" style="background:#dc3545;color:#fff;" target="_blank">
        <i class="fas fa-file-pdf me-1"></i>PDF Llamada
      </a>
      <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}"
         class="btn btn-sm" style="background:#0d6efd;color:#fff;">
        <i class="fas fa-clipboard-list me-1"></i>Socioeconómico
      </a>
      @if($socioeconomico)
      <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
         class="btn btn-sm" style="background:#198754;color:#fff;" target="_blank">
        <i class="fas fa-file-pdf me-1"></i>PDF Socioec.
      </a>
      @endif
      <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-sm btn-outline-mk">
        <i class="fas fa-arrow-left me-1"></i>Regresar
      </a>
    </div>
  </div>
</div>

{{-- SECCIÓN 1: DATOS DE LA LLAMADA --}}
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:var(--mk-primary);border-bottom:2px solid var(--mk-primary);padding-bottom:6px;margin-bottom:14px;">
      1. Datos de la Llamada
    </h5>
    <div class="row g-2">
      <div class="col-md-2"><strong>Folio:</strong><br>{{ $llamada->folio ?? '—' }}</div>
      <div class="col-md-2"><strong>Fecha:</strong><br>{{ $llamada->fecha ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y') : '—' }}</div>
      <div class="col-md-2"><strong>Hora:</strong><br>{{ $llamada->hora ?? '—' }}</div>
      <div class="col-md-3"><strong>Atendió:</strong><br>{{ $llamada->quien_atendio ?? '—' }}</div>
      <div class="col-md-3"><strong>Status:</strong><br>
        <span class="badge" style="background:rgba(123,28,46,0.1);color:var(--mk-primary);padding:4px 10px;border-radius:12px;">
          {{ ucfirst($llamada->status ?? 'borrador') }}
        </span>
      </div>
      <div class="col-md-4"><strong>Fuente de referencia:</strong><br>
        {{ $llamada->f_referencia ?? '—' }}
        @if($llamada->f_referencia_otro) · {{ $llamada->f_referencia_otro }} @endif
      </div>
    </div>
  </div>
</div>

{{-- SECCIÓN 2: SOLICITANTE --}}
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:var(--mk-primary);border-bottom:2px solid var(--mk-primary);padding-bottom:6px;margin-bottom:14px;">
      2. Datos del Solicitante
    </h5>
    <div class="row g-2">
      <div class="col-md-5"><strong>Nombre:</strong><br>{{ $personaSolicitante->nombre ?? '—' }}</div>
      <div class="col-md-3"><strong>Ocupación:</strong><br>{{ $personaSolicitante->ocupacion ?? '—' }}</div>
      <div class="col-md-2"><strong>Tel. casa:</strong><br>{{ $personaSolicitante->tel_casa ?? '—' }}</div>
      <div class="col-md-2"><strong>Celular:</strong><br>{{ $personaSolicitante->celular ?? '—' }}</div>
      <div class="col-md-3"><strong>Lugar:</strong><br>{{ $personaSolicitante->lugar ?? '—' }}</div>
      <div class="col-md-9"><strong>Dirección:</strong><br>{{ $personaSolicitante->direccion ?? '—' }}</div>
    </div>
  </div>
</div>

{{-- SECCIÓN 3: PROSPECTO --}}
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:var(--mk-primary);border-bottom:2px solid var(--mk-primary);padding-bottom:6px;margin-bottom:14px;">
      3. Datos del Prospecto
    </h5>
    <div class="row g-2">
      <div class="col-md-5"><strong>Nombre:</strong><br>{{ $personaAspirante->nombre ?? '—' }}</div>
      <div class="col-md-2"><strong>Edad:</strong><br>{{ $personaAspirante->edad ?? '—' }}</div>
      <div class="col-md-2"><strong>Hijos:</strong><br>{{ $personaAspirante->hijos ?? '0' }}</div>
      <div class="col-md-3"><strong>Estado civil:</strong><br>{{ $personaAspirante->estado_civil ?? '—' }}</div>
      <div class="col-md-3"><strong>Escolaridad:</strong><br>{{ $personaAspirante->escolaridad ?? '—' }}</div>
      <div class="col-md-3"><strong>Ocupación:</strong><br>{{ $personaAspirante->ocupacion ?? '—' }}</div>
      <div class="col-md-3"><strong>Tel. contacto:</strong><br>{{ $personaAspirante->tel_contacto ?? '—' }}</div>
      <div class="col-md-9"><strong>Dirección:</strong><br>{{ $personaAspirante->direccion ?? '—' }}</div>
      <div class="col-md-12"><strong>Parentesco con solicitante:</strong><br>
        @php $parentesco = json_decode($aspirante->parentesco ?? '[]', true); @endphp
        @if(!empty($parentesco))
          @foreach($parentesco as $p)
            <span style="display:inline-block;background:#f9f0f2;border:0.5px solid #c9a0aa;color:var(--mk-primary);border-radius:10px;padding:2px 10px;margin:2px;font-size:12px;">{{ $p }}</span>
          @endforeach
        @else —
        @endif
      </div>
    </div>
  </div>
</div>

{{-- SECCIÓN 4: SUSTANCIAS --}}
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:var(--mk-primary);border-bottom:2px solid var(--mk-primary);padding-bottom:6px;margin-bottom:14px;">
      4. Sustancias y Diagnóstico
    </h5>
    <div class="row g-2">
      <div class="col-12"><strong>Sustancias de consumo:</strong><br>
        @php $sustancias = json_decode($llamada->sustancias ?? '[]', true); @endphp
        @if(!empty($sustancias))
          @foreach($sustancias as $s)
            <span style="display:inline-block;background:#f9f0f2;border:0.5px solid #c9a0aa;color:var(--mk-primary);border-radius:10px;padding:2px 10px;margin:2px;font-size:12px;">{{ $s }}</span>
          @endforeach
          @if($llamada->sustancias_otro) · Otro: {{ $llamada->sustancias_otro }} @endif
        @else <span class="text-muted">No especificado</span>
        @endif
      </div>
      <div class="col-md-4"><strong>¿Dispuesto a internarse?</strong><br>
        {{ $llamada->dispuesto_internarse === null ? '—' : ($llamada->dispuesto_internarse ? 'Sí' : 'No') }}
      </div>
      <div class="col-md-4"><strong>¿Se realizó intervención?</strong><br>
        {{ $llamada->se_realizo_intervencion === null ? '—' : ($llamada->se_realizo_intervencion ? 'Sí' : 'No') }}
      </div>
      <div class="col-md-4"><strong>¿Ha estado en tratamiento?</strong><br>
        {{ $llamada->ha_estado_tratamiento === null ? '—' : ($llamada->ha_estado_tratamiento ? 'Sí' : 'No') }}
      </div>
      <div class="col-md-8"><strong>Conclusión de intervención:</strong><br>{{ $llamada->conclusion_intervencion ?? '—' }}</div>
      <div class="col-md-4"><strong>Dónde trató:</strong><br>{{ $llamada->donde_tratamiento ?? '—' }}</div>
    </div>
  </div>
</div>

{{-- SECCIÓN 5: ACUERDO Y CIERRE --}}
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:var(--mk-primary);border-bottom:2px solid var(--mk-primary);padding-bottom:6px;margin-bottom:14px;">
      5. Acuerdo y Cierre
    </h5>
    <div class="row g-2">
      <div class="col-md-4"><strong>Posibilidades económicas:</strong><br>{{ $llamada->posibilidades_economicas ?? '—' }}</div>
      <div class="col-md-4"><strong>Médico que valoró:</strong><br>{{ $llamada->nombre_medico ?? '—' }}</div>
      <div class="col-md-2"><strong>Llamarle:</strong><br>{{ $llamada->llamarle_fecha ?? '—' }}</div>
      <div class="col-md-2"><strong>Esperar llamada:</strong><br>{{ $llamada->esperar_llamada ?? '—' }}</div>
      <div class="col-md-2"><strong>Esperar visita:</strong><br>{{ $llamada->esperar_visita ?? '—' }}</div>
      <div class="col-md-2"><strong>Posible ingreso:</strong><br>{{ $llamada->posible_ingreso ?? '—' }}</div>
      <div class="col-md-8"><strong>Otro acuerdo:</strong><br>{{ $llamada->otro_acuerdo ?? '—' }}</div>
      @if($llamada->conclusion_medica)
      <div class="col-12"><strong>Conclusión médica:</strong><br>{{ $llamada->conclusion_medica }}</div>
      @endif
    </div>
  </div>
</div>

{{-- SOCIOECONOMICO --}}
@if($socioeconomico)
<div class="content-card mb-3">
  <div class="card-body">
    <h5 style="color:#198754;border-bottom:2px solid #198754;padding-bottom:6px;margin-bottom:14px;">
      <i class="fas fa-check-circle me-1"></i>Estudio Socioeconómico registrado
    </h5>
    <div class="row g-2">
      <div class="col-md-3"><strong>Fecha:</strong><br>
        {{ $socioeconomico->created_at ? \Carbon\Carbon::parse($socioeconomico->created_at)->format('d/m/Y') : '—' }}
      </div>
      <div class="col-md-3"><strong>Diagnóstico:</strong><br>{{ $socioeconomico->diagnostico ?? '—' }}</div>
      <div class="col-12 mt-2">
        <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
           class="btn btn-sm" style="background:#198754;color:#fff;" target="_blank">
          <i class="fas fa-file-pdf me-1"></i>Descargar PDF Socioeconómico
        </a>
      </div>
    </div>
  </div>
</div>
@endif

@endsection
