@extends('layouts.clinical')
@section('title', 'Historia Clínica — ' . $historia->patient->full_name)
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Historia Clínica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.HistoriaClinica.index') }}">Historias Clínicas</a></li>
          <li class="breadcrumb-item active">Exp. #{{ $historia->id }}</li>
        </ol>
      </nav>
    </div>
    <div style="font-size:11px;color:#6B5555;text-align:right;">
      <div>NOM-004-SSA3-2012</div>
      <div style="font-weight:600;">{{ $historia->fecha->format('d/m/Y H:i') }}</div>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- ── Datos del expediente ──────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del expediente</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          <a href="{{ route('ADS.Pacientes.show', $historia->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
            {{ $historia->patient->full_name }}
          </a>
        </div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Fecha</span>
        <div>{{ $historia->fecha->format('d/m/Y H:i') }}</div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Médico</span>
        <div>{{ $historia->medico->name ?? '—' }}
          @if($historia->cedula_profesional)
            <small class="text-muted"> · Céd. {{ $historia->cedula_profesional }}</small>
          @endif
        </div>
      </div>
      @if($historia->admission)
      <div class="col-md-4">
        <span class="mk-label">Ingreso vinculado</span>
        <div>{{ $historia->admission->admission_date?->format('d/m/Y') ?? '—' }} — {{ ucfirst($historia->admission->status) }}</div>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ── S1: Padecimiento actual ──────────────────────────────────────── --}}
@php $pad = $historia->padecimiento_actual_array; @endphp
@if(array_filter($pad))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>1. Padecimiento actual</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $padLabels = [
          'atencion_salud' => 'Atención a la salud',
          'medicamento'    => 'Medicamento actual',
          'factores'       => 'Factores desencadenantes',
          'evolucion'      => 'Evolución',
          'diagnostico'    => 'Diagnóstico previo',
          'observaciones'  => 'Observaciones',
        ];
      @endphp
      @foreach($padLabels as $key => $label)
        @if(!empty($pad[$key]))
        <div class="col-md-6">
          <span class="mk-label">{{ $label }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $pad[$key] }}</p>
        </div>
        @endif
      @endforeach

      {{-- Responsable --}}
      @if(!empty($pad['responsable']) || !empty($pad['firma_responsable']))
      <div class="col-12"><hr class="mk-divider my-1"></div>
      <div class="col-md-4">
        <span class="mk-label">Responsable del establecimiento</span>
        <p style="font-size:13px;margin:0;">{{ $pad['responsable'] ?? '—' }}</p>
      </div>
      <div class="col-md-4">
        <span class="mk-label">Firma — Responsable</span>
        <p style="font-size:13px;margin:0;">{{ $pad['firma_responsable'] ?? '—' }}</p>
      </div>
      <div class="col-md-4">
        <span class="mk-label">Cédula profesional — Responsable</span>
        <p style="font-size:13px;margin:0;">{{ $pad['cedula_responsable'] ?? '—' }}</p>
      </div>
      @endif

      {{-- Personal que refiere --}}
      @if(!empty($pad['personal_refiere']) || !empty($pad['firma_personal']))
      <div class="col-md-4">
        <span class="mk-label">Personal que refiere</span>
        <p style="font-size:13px;margin:0;">{{ $pad['personal_refiere'] ?? '—' }}</p>
      </div>
      <div class="col-md-4">
        <span class="mk-label">Firma — Personal que refiere</span>
        <p style="font-size:13px;margin:0;">{{ $pad['firma_personal'] ?? '—' }}</p>
      </div>
      <div class="col-md-4">
        <span class="mk-label">Cédula profesional — Personal que refiere</span>
        <p style="font-size:13px;margin:0;">{{ $pad['cedula_personal'] ?? '—' }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
@endif

{{-- ── S2.1: Heredofamiliares ────────────────────────────────────────── --}}
@php $fam = $historia->ant_familiares_array; @endphp
@if(array_filter(array_map('array_filter', $fam ?: [[]])))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>2.1 Antecedentes heredofamiliares</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-bordered mb-0" style="font-size:12px;">
        <thead>
          <tr style="background:var(--mk-light);">
            <th style="width:14%;">Categoría</th>
            <th>Padres</th>
            <th>Hermanos</th>
            <th>Cónyuge</th>
            <th>Hijos</th>
            <th>Colaterales</th>
            <th>Convivientes</th>
          </tr>
        </thead>
        <tbody>
          @php
            $catLabels = [
              'enf_cronicas'  => 'Enf. crónicas',
              'infecto'       => 'Infecto-contagiosas',
              'alergicas'     => 'Alérgicas',
              'traumaticos'   => 'Traumáticos',
              'consumo'       => 'Consumo sustancias',
              'enf_mentales'  => 'Enf. mentales',
              'causas_def'    => 'Causas de defunción',
            ];
            $miembros = ['padres','hermanos','conyuge','hijos','colaterales','convivientes'];
          @endphp
          @foreach($catLabels as $cat => $catLabel)
          <tr>
            <td class="fw-semibold" style="color:#6B5555;">{{ $catLabel }}</td>
            @foreach($miembros as $m)
            <td>{{ $fam[$m][$cat] ?? '—' }}</td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

{{-- ── S2.2: Personales no patológicos ─────────────────────────────── --}}
@php $pers = $historia->ant_personales_array; @endphp
@if(array_filter($pers))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>2.2 Antecedentes personales no patológicos</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $persLabels = [
          'estrato'         => 'Estrato socioeconómico',
          'habitacion'      => 'Tipo de habitación',
          'higiene'         => 'Higiene',
          'inmunizaciones'  => 'Inmunizaciones',
          'alergicos'       => 'Alérgicos',
          'quirurgicos'     => 'Quirúrgicos',
          'traumaticos'     => 'Traumáticos',
          'transfusionales' => 'Transfusionales',
          'ginecoobstetricas'=> 'Gineco-obstétricas',
          'consumo'         => 'Consumo de sustancias',
        ];
      @endphp
      @foreach($persLabels as $key => $label)
        @if(!empty($pers[$key]))
        <div class="col-md-4">
          <span class="mk-label">{{ $label }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $pers[$key] }}</p>
        </div>
        @endif
      @endforeach
    </div>

    {{-- Sección femenina --}}
    @php
      $fem = $pers['femenino'] ?? [];
      $femCols = ['menarca' => 'Menarca', 'ciclos' => 'Ciclos', 'fum' => 'FUM', 'ivsa' => 'IVSA', 'parejas' => 'Nº parejas', 'ultimo_evento' => 'Último evento'];
      $femGpac = ['g' => 'G (Gestas)', 'p' => 'P (Partos)', 'a' => 'A (Abortos)', 'c' => 'C (Cesáreas)'];
      $femGeneralData = array_filter(array_map(fn($k) => $fem[$k] ?? null, array_keys($femCols)));
      $femGpacData = array_filter(array_keys($femGpac), fn($k) => is_array($fem[$k] ?? null) && array_filter($fem[$k]));
    @endphp
    @if($femGeneralData || $femGpacData)
    <hr class="mk-divider mt-3">
    <div class="fw-semibold mb-2" style="font-size:12px;color:var(--mk-primary);">FEMENINO — Antecedentes Ginecoobstétricos</div>
    <div class="table-responsive">
      <table class="table table-sm table-bordered mb-0" style="font-size:12px;">
        <thead style="background:var(--mk-light);">
          <tr>
            <th style="width:14%;">Categoría</th>
            @foreach($femCols as $col => $colLabel)<th>{{ $colLabel }}</th>@endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="fw-semibold" style="background:#fdf9f9;">General</td>
            @foreach(array_keys($femCols) as $col)<td>{{ $fem[$col] ?? '—' }}</td>@endforeach
          </tr>
          @foreach($femGpac as $k => $lbl)
          @php $row = is_array($fem[$k] ?? null) ? $fem[$k] : []; @endphp
          <tr>
            <td class="fw-semibold" style="background:#fdf9f9;">{{ $lbl }}</td>
            @foreach(array_keys($femCols) as $col)<td>{{ $row[$col] ?? '—' }}</td>@endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>
</div>
@endif

{{-- ── S2.4: Alto riesgo ───────────────────────────────────────────── --}}
@if($historia->ant_alto_riesgo)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>2.4 Antecedentes de alto riesgo</div>
  <div class="card-body">
    <p style="white-space:pre-wrap;margin:0;font-size:13px;">{{ $historia->ant_alto_riesgo }}</p>
  </div>
</div>
@endif

{{-- ── S2.5: Psicobiografía ────────────────────────────────────────── --}}
@php $psic = $historia->psicobiografia_array; @endphp
@if(array_filter($psic))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>2.5 Psicobiografía</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $psicLabels = [
          'embarazo'           => 'Embarazo',
          'nucleo_familiar'    => 'Núcleo familiar',
          'escolaridad'        => 'Escolaridad',
          'vida_laboral'       => 'Vida laboral',
          'vida_sexual'        => 'Vida sexual',
          'vida_conyugal'      => 'Vida conyugal',
          'vida_social'        => 'Vida social',
          'instancias_legales' => 'Instancias legales',
          'familiares_drogas'  => 'Familiares con drogas',
          'hospitalizaciones'  => 'Hospitalizaciones',
          'condicion_llegada'  => 'Condición de llegada',
        ];
      @endphp
      @foreach($psicLabels as $key => $label)
        @if(!empty($psic[$key]))
        <div class="col-md-6">
          <span class="mk-label">{{ $label }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $psic[$key] }}</p>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── S3: Interrogatorio por aparatos y sistemas ───────────────────── --}}
@if($historia->int_sistemas || $historia->int_cabeza || $historia->int_cardiorespiratorio || $historia->int_gastrointestinal || $historia->int_genitourinario || $historia->int_neuropsiquiatrico)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>3. Interrogatorio por aparatos y sistemas</div>
  <div class="card-body">
    @if($historia->int_sistemas)
    <p style="white-space:pre-wrap;font-size:13px;margin:0 0 12px;">{{ $historia->int_sistemas }}</p>
    <hr class="mk-divider">
    @endif
    <div class="row g-3">
      @php
        $sistemas = [
          ['label'=>'Cabeza y cuello',             'value'=>$historia->int_cabeza],
          ['label'=>'Cardiorrespiratorio',          'value'=>$historia->int_cardiorespiratorio],
          ['label'=>'Gastrointestinal',             'value'=>$historia->int_gastrointestinal],
          ['label'=>'Genitourinario',               'value'=>$historia->int_genitourinario],
          ['label'=>'Endocrino / Neuropsiquiátrico','value'=>$historia->int_neuropsiquiatrico],
        ];
      @endphp
      @foreach($sistemas as $sis)
        @if($sis['value'])
        <div class="col-md-6">
          <span class="mk-label">{{ $sis['label'] }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $sis['value'] }}</p>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── S4: Exploración física ────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>4. Exploración física</div>
  <div class="card-body">

    {{-- Signos vitales --}}
    <div class="row g-3 text-center mb-3">
      @php
        $svs = [
          ['label'=>'T.A.',    'value'=>$historia->exp_ta_sistolica && $historia->exp_ta_diastolica ? "{$historia->exp_ta_sistolica}/{$historia->exp_ta_diastolica}" : null, 'unit'=>'mmHg',   'icon'=>'fa-heart-pulse'],
          ['label'=>'F.C.',    'value'=>$historia->exp_frecuencia_cardiaca,    'unit'=>'bpm',  'icon'=>'fa-heart'],
          ['label'=>'F.R.',    'value'=>$historia->exp_frecuencia_respiratoria,'unit'=>'rpm',  'icon'=>'fa-lungs'],
          ['label'=>'Temp.',   'value'=>$historia->exp_temperatura ? $historia->exp_temperatura.'°' : null, 'unit'=>'C', 'icon'=>'fa-thermometer-half'],
          ['label'=>'Peso',    'value'=>$historia->exp_peso,      'unit'=>'kg', 'icon'=>'fa-weight-scale'],
          ['label'=>'P. Ideal','value'=>$historia->exp_peso_ideal,'unit'=>'kg', 'icon'=>'fa-scale-balanced'],
          ['label'=>'Talla',   'value'=>$historia->exp_talla,     'unit'=>'m',  'icon'=>'fa-ruler-vertical'],
          ['label'=>'SpO₂',    'value'=>$historia->exp_saturacion ? $historia->exp_saturacion.'%' : null, 'unit'=>'sat.', 'icon'=>'fa-droplet'],
        ];
      @endphp
      @foreach($svs as $sv)
      <div class="col-6 col-md-3 col-xl-auto flex-grow-1">
        <div class="vs-card">
          <i class="fas {{ $sv['icon'] }} vs-icon"></i>
          <div class="vs-label">{{ $sv['label'] }}</div>
          <div class="vs-value">{{ $sv['value'] ?? '—' }}</div>
          <div class="vs-unit">{{ $sv['unit'] }}</div>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Por regiones --}}
    <hr class="mk-divider">
    <div class="row g-3">
      @php
        $regiones = [
          'Cabeza'       => $historia->exp_cabeza,
          'Tórax'        => $historia->exp_torax,
          'Abdomen'      => $historia->exp_abdomen,
          'Genitales'    => $historia->exp_genitales,
          'Columna'      => $historia->exp_columna,
          'Extremidades' => $historia->exp_extremidades,
        ];
      @endphp
      @foreach($regiones as $label => $value)
      <div class="col-md-4">
        <span class="mk-label">{{ $label }}</span>
        <p style="font-size:13px;margin:0;">{{ $value ?: '—' }}</p>
      </div>
      @endforeach
    </div>

    {{-- Neurológica --}}
    @php $neuro = $historia->exp_neurologica_array; @endphp
    @if(array_filter($neuro))
    <hr class="mk-divider">
    <div class="fw-semibold mb-2" style="font-size:12px;color:var(--mk-primary);">Exploración neurológica</div>
    <div class="row g-2">
      @php
        $neuroLabels = [
          'pares_craneales' => 'Pares craneales',
          'sistema_motor'   => 'Sistema motor',
          'sensibilidad'    => 'Sensibilidad',
          'reflejos'        => 'Reflejos',
          'vestibulo'       => 'Vestíbulo-cerebeloso',
          'marcha'          => 'Marcha',
          'dominancia'      => 'Dominancia',
        ];
      @endphp
      @foreach($neuroLabels as $key => $label)
        @if(!empty($neuro[$key]))
        <div class="col-md-4">
          <span class="mk-label">{{ $label }}</span>
          <p style="font-size:13px;margin:0;">{{ $neuro[$key] }}</p>
        </div>
        @endif
      @endforeach
    </div>
    @endif

    {{-- Laboratorio --}}
    @if($historia->exp_laboratorio)
    <hr class="mk-divider">
    <span class="mk-label">Laboratorio e imagen</span>
    <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $historia->exp_laboratorio }}</p>
    @endif

  </div>
</div>

{{-- ── S6: Terapéuticas previas ─────────────────────────────────────── --}}
@php $terap = $historia->terapeuticas_previas_array; @endphp
@if(array_filter($terap))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>6. Terapéuticas previas</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $terapLabels = [
          'fisicos'           => 'Físicos',
          'farmacologicos'    => 'Farmacológicos',
          'psicoterapeuticos' => 'Psicoterapéuticos',
          'alternativos'      => 'Alternativos',
        ];
      @endphp
      @foreach($terapLabels as $key => $label)
        @if(!empty($terap[$key]))
        <div class="col-md-6">
          <span class="mk-label">{{ $label }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $terap[$key] }}</p>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── S7: Examen mental ────────────────────────────────────────────── --}}
@php $em = $historia->examen_mental_array; @endphp
@if(array_filter($em))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>7. Examen mental</div>
  <div class="card-body">
    <div class="row g-2">
      @php
        $emLabels = [
          'inspeccion'              => 'Inspección general',
          'lenguaje_pensamiento'    => 'Lenguaje y pensamiento',
          'funciones_intelectuales' => 'Funciones intelectuales',
          'afectividad'             => 'Afectividad',
          'funciones_alucinaciones' => 'Funciones perceptivas / Alucinaciones',
          'ideacion'                => 'Ideación',
          'observaciones'           => 'Observaciones',
        ];
      @endphp
      @foreach($emLabels as $key => $label)
        @if(!empty($em[$key]))
        <div class="col-md-6">
          <div class="em-card">
            <span class="mk-label">{{ $label }}</span>
            <div style="font-size:13px;margin-top:3px;white-space:pre-wrap;">{{ $em[$key] }}</div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── S8: Impresión diagnóstica ────────────────────────────────────── --}}
@php $dxArr = $historia->diagnosticos_array; @endphp
@if(count($dxArr) || $historia->dx_observaciones || $historia->pronostico_vida || $historia->pronostico_funcion)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>8. Impresión diagnóstica</div>
  <div class="card-body">

    @if(count($dxArr))
    <div class="mb-3">
      <span class="mk-label">Diagnósticos CIE-10</span>
      <ol class="mb-0 mt-1" style="padding-left:20px;">
        @foreach($dxArr as $dx)
        <li style="margin-bottom:5px;font-size:13px;">
          @if(!empty($dx['codigo']))
            <span class="dx-badge">{{ $dx['codigo'] }}</span>
          @endif
          {{ $dx['descripcion'] ?? '' }}
        </li>
        @endforeach
      </ol>
    </div>
    @endif

    <div class="row g-3">
      @if($historia->dx_observaciones)
      <div class="col-12">
        <span class="mk-label">Observaciones diagnósticas</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $historia->dx_observaciones }}</p>
      </div>
      @endif
      @if($historia->pronostico_vida)
      <div class="col-md-6">
        <span class="mk-label">Pronóstico de vida</span>
        <p style="font-size:13px;margin:0;">{{ $historia->pronostico_vida }}</p>
      </div>
      @endif
      @if($historia->pronostico_funcion)
      <div class="col-md-6">
        <span class="mk-label">Pronóstico de función</span>
        <p style="font-size:13px;margin:0;">{{ $historia->pronostico_funcion }}</p>
      </div>
      @endif
    </div>

  </div>
</div>
@endif

{{-- ── S9: Tratamiento sugerido ─────────────────────────────────────── --}}
@php $trat = $historia->tratamiento_sugerido_array; @endphp
@if(array_filter($trat))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>9. Tratamiento sugerido</div>
  <div class="card-body">

    {{-- Modalidades --}}
    @php
      $modalidades = [
        'ti'  => 'T.I. — Tratamiento Individual',
        'tg'  => 'T.G. — Tratamiento Grupal',
        'tf'  => 'T.F. — Terapia Familiar',
        'ofg' => 'O.F.G. — Orientación Familiar Grupal',
        'ofi' => 'O.F.I. — Orientación Familiar Individual',
        'ftx' => 'F.T.X. — Farmacoterapia',
      ];
      $modalActivas = array_filter(array_map(fn($k) => $trat[$k] ?? null, array_keys($modalidades)));
    @endphp
    @if($modalActivas)
    <div class="mb-3">
      <span class="mk-label">Modalidades terapéuticas</span>
      <div class="d-flex flex-wrap gap-2 mt-1">
        @foreach($modalidades as $key => $label)
          @if(!empty($trat[$key]))
          <span class="badge-trat">{{ $label }}</span>
          @endif
        @endforeach
      </div>
    </div>
    @endif

    <div class="row g-3">
      @if(!empty($trat['justificacion']))
      <div class="col-12">
        <span class="mk-label">Justificación</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $trat['justificacion'] }}</p>
      </div>
      @endif
      @if(!empty($trat['plan_fisico']))
      <div class="col-md-6">
        <span class="mk-label">Plan físico</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $trat['plan_fisico'] }}</p>
      </div>
      @endif
      @if(!empty($trat['plan_psicologico']))
      <div class="col-md-6">
        <span class="mk-label">Plan psicológico</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $trat['plan_psicologico'] }}</p>
      </div>
      @endif
    </div>

    {{-- Próxima cita --}}
    @if(!empty($trat['proxima_dia']) || !empty($trat['proxima_hora']) || !empty($trat['proxima_servicios']))
    <hr class="mk-divider">
    <div class="fw-semibold mb-2" style="font-size:12px;color:var(--mk-primary);">Próxima cita</div>
    <div class="row g-2">
      @if(!empty($trat['proxima_dia']))
      <div class="col-md-3">
        <span class="mk-label">Día</span>
        <div style="font-size:13px;">{{ $trat['proxima_dia'] }}</div>
      </div>
      @endif
      @if(!empty($trat['proxima_hora']))
      <div class="col-md-2">
        <span class="mk-label">Hora</span>
        <div style="font-size:13px;">{{ $trat['proxima_hora'] }}</div>
      </div>
      @endif
      @if(!empty($trat['proxima_servicios']))
      <div class="col-md-4">
        <span class="mk-label">Servicios</span>
        <div style="font-size:13px;">{{ $trat['proxima_servicios'] }}</div>
      </div>
      @endif
      @if(!empty($trat['proxima_responsable']))
      <div class="col-md-3">
        <span class="mk-label">Responsable</span>
        <div style="font-size:13px;">{{ $trat['proxima_responsable'] }}</div>
      </div>
      @endif
    </div>
    @endif

    @if(!empty($trat['nombre_medico']) || !empty($trat['firma_medico']))
    <hr class="mk-divider">
    <div class="row g-3">
      @if(!empty($trat['nombre_medico']))
      <div class="col-md-4">
        <span class="mk-label">Médico que otorgó el servicio</span>
        <div style="font-size:13px;font-weight:600;">{{ $trat['nombre_medico'] }}</div>
      </div>
      @endif
      @if(!empty($trat['firma_medico']))
      <div class="col-md-4">
        <span class="mk-label">Firma — Médico</span>
        <div style="font-size:13px;">{{ $trat['firma_medico'] }}</div>
      </div>
      @endif
      @if(!empty($trat['cedula_medico']))
      <div class="col-md-4">
        <span class="mk-label">Cédula profesional — Médico</span>
        <div style="font-size:13px;">{{ $trat['cedula_medico'] }}</div>
      </div>
      @endif
    </div>
    @endif

  </div>
</div>
@endif

{{-- ── Recomendaciones (campo legacy) ──────────────────────────────── --}}
@if($historia->recomendaciones)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Recomendaciones</div>
  <div class="card-body">
    <p style="white-space:pre-wrap;margin:0;">{{ $historia->recomendaciones }}</p>
  </div>
</div>
@endif

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('MED.HistoriaClinica.index', ['patient_id' => $historia->patient_id]) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
  <a href="{{ route('MED.HistoriaClinica.pdf', $historia) }}" target="_blank"
     class="btn btn-outline-mk">
    <i class="fas fa-file-pdf me-2"></i>Generar PDF
  </a>
  @canWrite
  <a href="{{ route('MED.HistoriaClinica.edit', $historia) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-pen me-2"></i>Editar
  </a>
  <a href="{{ route('MED.HistoriaClinica.create', ['patient_id' => $historia->patient_id]) }}"
     class="btn btn-primary-mk">
    <i class="fas fa-plus me-2"></i>Nueva historia clínica
  </a>
  @endcanWrite
</div>

@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px; letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #F4C0D1; flex-shrink: 0; display: inline-block;
  }
  .mk-label {
    display: block; font-size: 11px; color: #6B5555;
    margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em;
  }
  .mk-divider { border: none; border-top: 0.5px solid rgba(123,28,46,0.15); margin: 14px 0; }
  .vs-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 10px; padding: 14px 8px;
    display: flex; flex-direction: column; align-items: center; gap: 3px; min-width: 80px;
  }
  .vs-icon  { font-size: 16px; color: var(--mk-primary); margin-bottom: 4px; }
  .vs-label { font-size: 9px; color: #6B5555; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
  .vs-value { font-size: 18px; font-weight: 700; color: #3a1a20; line-height: 1; }
  .vs-unit  { font-size: 9px; color: #999; }
  .em-card, .fam-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 8px; padding: 10px 14px; height: 100%;
  }
  .dx-badge {
    display: inline-block; background: var(--mk-light); color: var(--mk-primary);
    font-size: 11px; font-weight: 600; padding: 2px 8px;
    border-radius: 10px; margin-right: 6px; font-family: monospace;
  }
  .badge-trat {
    display: inline-block; background: rgba(123,28,46,0.08); color: var(--mk-primary);
    font-size: 11px; font-weight: 500; padding: 4px 10px;
    border-radius: 20px; border: 0.5px solid rgba(123,28,46,0.2);
  }
  .table th, .table td { vertical-align: middle; font-size: 12px; }
</style>
@endpush
