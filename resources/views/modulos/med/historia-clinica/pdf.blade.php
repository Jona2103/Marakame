<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historia Clínica — {{ $historia->patient->full_name }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #222; background:#fff;
         line-height: 1.3; }

  /* Cabecera */
  .hdr { display:table; width:100%; border-bottom:2px solid #7b1c2e;
         padding-bottom:5px; margin-bottom:8px; }
  .hdr-logo  { display:table-cell; width:20%; vertical-align:middle; }
  .hdr-titulo{ display:table-cell; vertical-align:middle; text-align:center; }
  .hdr-datos { display:table-cell; width:22%; vertical-align:middle; text-align:right; }
  .hdr-titulo h1 { font-size:13px; color:#7b1c2e; font-weight:700; }
  .hdr-titulo p  { font-size:8px; color:#666; margin-top:1px; }
  .hdr-datos p   { font-size:8px; color:#444; line-height:1.5; }

  /* Sección — SIN page-break-inside:avoid para no generar blancos */
  .seccion { margin-bottom:6px; }
  .sec-title { background:#7b1c2e; color:#fff; font-size:9px; font-weight:700;
               padding:3px 7px; }
  .sec-body  { border:0.5px solid #c5a8b0; padding:4px 6px; }

  /* Subtítulo dentro de sección */
  .sub-title { background:#f5eeef; color:#5a1525; font-size:8px; font-weight:700;
               padding:2px 6px; margin:4px -6px 3px; border-top:0.5px solid #c5a8b0; }

  /* Tabla */
  table { width:100%; border-collapse:collapse; font-size:9px; }
  th { background:#f5eeef; color:#5a1525; font-weight:700; padding:3px 4px;
       border:0.5px solid #c9a0ab; text-align:left; }
  td { padding:3px 4px; border:0.5px solid #c9a0ab; vertical-align:top; }
  .lbl { background:#faf5f6; font-weight:700; color:#5a1525; width:20%; white-space:nowrap; }
  .gpac-lbl { font-weight:700; background:#faf5f6; color:#5a1525; width:13%; }

  /* Signos vitales en línea */
  .sv-row  { display:table; width:100%; border-collapse:collapse; }
  .sv-cell { display:table-cell; text-align:center; padding:3px 2px;
             border:0.5px solid #c9a0ab; }
  .sv-val  { font-size:12px; font-weight:700; color:#3a1a20; line-height:1; }
  .sv-lbl  { font-size:7.5px; color:#888; text-transform:uppercase; }
  .sv-unit { font-size:7.5px; color:#aaa; }

  /* Diagnóstico badge */
  .dx-badge { background:#f5eeef; color:#7b1c2e; font-size:8.5px; font-weight:700;
              padding:1px 4px; border-radius:6px; margin-right:3px; }

  /* Firmas */
  .firma-row  { display:table; width:100%; margin-top:22px; }
  .firma-cell { display:table-cell; text-align:center; width:33%; padding:0 8px; }
  .firma-line { border-top:0.5px solid #555; margin-bottom:2px; }
  .firma-txt  { font-size:7.5px; color:#555; line-height:1.4; }

  .pie { font-size:7.5px; color:#999; text-align:right; margin-top:6px; }
</style>
</head>
<body>

@php
  $logoMK = 'file://' . public_path('images/logos/logo_marakame.png');
  $escudo = 'file://' . public_path('images/logos/escudo_nay.png');
@endphp
{{-- ── CABECERA ─────────────────────────────────────────────────────────── --}}
<div class="hdr">
  <div class="hdr-logo">
    <img src="{{ $logoMK }}" style="height:50px;background:#fff;">
  </div>
  <div class="hdr-titulo">
    <h1>HISTORIA CLÍNICA</h1>
    <p>NOM-004-SSA3-2012 &nbsp;·&nbsp; NOM-028-SSA2-2009</p>
  </div>
  <div class="hdr-datos" style="text-align:right;">
    <img src="{{ $escudo }}" style="height:50px;background:#fff;margin-bottom:3px;"><br>
    <p><strong>Fecha:</strong> {{ $historia->fecha->format('d/m/Y H:i') }}</p>
    <p><strong>Exp. #:</strong> {{ $historia->id }}</p>
    <p><strong>Médico:</strong> {{ $historia->medico->name ?? '—' }}</p>
    @if($historia->cedula_profesional)<p><strong>Céd.:</strong> {{ $historia->cedula_profesional }}</p>@endif
  </div>
</div>

{{-- ── DATOS PACIENTE ───────────────────────────────────────────────────── --}}
<div class="seccion">
  <div class="sec-title">DATOS DEL PACIENTE</div>
  <div class="sec-body">
    <table>
      <tr>
        <td class="lbl">Nombre</td>
        <td style="font-weight:700;">{{ $historia->patient->full_name }}</td>
        <td class="lbl">Folio</td><td>{{ $historia->patient->folio ?? '—' }}</td>
        <td class="lbl">Sexo</td>
        <td>{{ $historia->patient->gender === 'M' ? 'Masculino' : ($historia->patient->gender === 'F' ? 'Femenino' : 'No binario') }}</td>
      </tr>
      <tr>
        <td class="lbl">Nacimiento</td><td>{{ $historia->patient->birth_date?->format('d/m/Y') ?? '—' }}</td>
        <td class="lbl">Edad</td><td>{{ $historia->patient->age ?? '—' }} años</td>
        <td class="lbl">CURP</td><td>{{ $historia->patient->curp ?? '—' }}</td>
      </tr>
    </table>
  </div>
</div>

{{-- ── S1: PADECIMIENTO ACTUAL ──────────────────────────────────────────── --}}
@php $pad = $historia->padecimiento_actual_array; @endphp
@if(array_filter($pad))
<div class="seccion">
  <div class="sec-title">1. PADECIMIENTO ACTUAL</div>
  <div class="sec-body">
    <table>
      @foreach(['atencion_salud'=>'Atención a la salud','medicamento'=>'Medicamento','factores'=>'Factores desencadenantes','evolucion'=>'Evolución / Estado actual','diagnostico'=>'Diagnóstico previo','observaciones'=>'Observaciones'] as $k=>$lbl)
        @if(!empty($pad[$k]))<tr><td class="lbl">{{ $lbl }}</td><td>{{ $pad[$k] }}</td></tr>@endif
      @endforeach
    </table>
    @if(!empty($pad['responsable']) || !empty($pad['personal_refiere']))
    <div class="firma-row" style="margin-top:10px;">
      <div class="firma-cell"><div class="firma-line"></div>
        <div class="firma-txt">{{ $pad['responsable'] ?? '' }}<br>Responsable · Céd. {{ $pad['cedula_responsable'] ?? '—' }}</div></div>
      <div class="firma-cell"><div class="firma-line"></div>
        <div class="firma-txt">{{ $pad['personal_refiere'] ?? '' }}<br>Personal que refiere · Céd. {{ $pad['cedula_personal'] ?? '—' }}</div></div>
      <div class="firma-cell"></div>
    </div>
    @endif
  </div>
</div>
@endif

{{-- ── S2.1: HEREDOFAMILIARES ───────────────────────────────────────────── --}}
@php $fam = $historia->ant_familiares_array; @endphp
@if($fam && array_filter(array_map('array_filter', $fam ?: [[]])))
<div class="seccion">
  <div class="sec-title">2.1 ANTECEDENTES HEREDOFAMILIARES</div>
  <div class="sec-body">
    <table>
      <thead><tr>
        <th style="width:15%;">Categoría</th>
        <th>Padres</th><th>Hermanos</th><th>Cónyuge</th><th>Hijos</th><th>Colaterales</th><th>Convivientes</th>
      </tr></thead>
      <tbody>
        @php $catLbls=['enf_cronicas'=>'Enf. crónicas','infecto'=>'Infecto-contagiosas','alergicas'=>'Alérgicas','traumaticos'=>'Traumáticos','consumo'=>'Consumo sustancias','enf_mentales'=>'Enf. mentales','causas_def'=>'Causas defunción']; @endphp
        @foreach($catLbls as $cat=>$catLbl)
        <tr>
          <td style="font-weight:700;background:#faf5f6;color:#5a1525;">{{ $catLbl }}</td>
          @foreach(['padres','hermanos','conyuge','hijos','colaterales','convivientes'] as $m)
          <td>{{ $fam[$m][$cat] ?? '—' }}</td>
          @endforeach
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

{{-- ── S2.2: PERSONALES NO PATOLÓGICOS ─────────────────────────────────── --}}
@php $pers = $historia->ant_personales_array; @endphp
@php
  $persClaves = ['estrato'=>'Estrato socioeconómico','habitacion'=>'Habitación','higiene'=>'Higiene','inmunizaciones'=>'Inmunizaciones','alergicos'=>'Alérgicos','quirurgicos'=>'Quirúrgicos','traumaticos'=>'Traumáticos','transfusionales'=>'Transfusionales','ginecoobstetricas'=>'Gineco-obstétricas','consumo'=>'Consumo de sustancias'];
  $persFilas = array_filter($persClaves, fn($k) => !empty($pers[$k]), ARRAY_FILTER_USE_KEY);
@endphp
@if($persFilas)
<div class="seccion">
  <div class="sec-title">2.2 ANTECEDENTES PERSONALES NO PATOLÓGICOS</div>
  <div class="sec-body">
    <table>
      @foreach($persFilas as $k=>$lbl)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $pers[$k] }}</td></tr>
      @endforeach
    </table>
  </div>
</div>
@endif

{{-- ── S2.3: GINECOOBSTÉTRICOS (siempre presente) ──────────────────────── --}}
@php
  $fem     = ($pers['femenino'] ?? []);
  $esMujer = $historia->patient->gender === 'F' || $historia->patient->gender === 'NB';
  $femCols = ['menarca'=>'Menarca','ciclos'=>'Ciclos','fum'=>'FUM','ivsa'=>'IVSA','parejas'=>'Nº parejas','ultimo_evento'=>'Último evento'];
  $femGpac = ['g'=>'G (Gestas)','p'=>'P (Partos)','a'=>'A (Abortos)','c'=>'C (Cesáreas)'];
@endphp
<div class="seccion">
  <div class="sec-title">2.3 ANTECEDENTES GINECOOBSTÉTRICOS (FEMENINO)</div>
  <div class="sec-body">
    @if(!$esMujer)
    <div style="font-style:italic;color:#999;font-size:8.5px;margin-bottom:3px;">NO APLICA — Paciente de sexo masculino</div>
    @endif
    <table>
      <thead><tr>
        <th style="width:13%;">Categoría</th>
        @foreach($femCols as $cLbl)<th>{{ $cLbl }}</th>@endforeach
      </tr></thead>
      <tbody>
        <tr>
          <td class="gpac-lbl">General</td>
          @foreach(array_keys($femCols) as $c)<td>{{ $esMujer ? ($fem[$c] ?? '—') : 'NO APLICA' }}</td>@endforeach
        </tr>
        @foreach($femGpac as $k=>$gLbl)
        @php $grow = $esMujer && is_array($fem[$k]??null) ? $fem[$k] : []; @endphp
        <tr>
          <td class="gpac-lbl">{{ $gLbl }}</td>
          @foreach(array_keys($femCols) as $c)<td>{{ $esMujer ? ($grow[$c]??'—') : 'NO APLICA' }}</td>@endforeach
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── S2.4 ALTO RIESGO ─────────────────────────────────────────────────── --}}
@if($historia->ant_alto_riesgo)
<div class="seccion">
  <div class="sec-title">2.4 ANTECEDENTES DE ALTO RIESGO</div>
  <div class="sec-body">{{ $historia->ant_alto_riesgo }}</div>
</div>
@endif

{{-- ── S2.5 PSICOBIOGRAFÍA ──────────────────────────────────────────────── --}}
@php $psic = $historia->psicobiografia_array; @endphp
@php $psicFilas = array_filter(['embarazo'=>'Embarazo, parto y desarrollo','nucleo_familiar'=>'Núcleo familiar','escolaridad'=>'Escolaridad','vida_laboral'=>'Vida laboral','vida_sexual'=>'Vida sexual','vida_conyugal'=>'Vida conyugal','vida_social'=>'Vida social','instancias_legales'=>'Instancias legales','familiares_drogas'=>'Familiares con drogas','hospitalizaciones'=>'Hospitalizaciones','condicion_llegada'=>'Condición de llegada'], fn($k)=>!empty($psic[$k]),ARRAY_FILTER_USE_KEY); @endphp
@if($psicFilas)
<div class="seccion">
  <div class="sec-title">2.5 PSICOBIOGRAFÍA</div>
  <div class="sec-body">
    <table>
      @foreach($psicFilas as $k=>$lbl)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $psic[$k] }}</td></tr>
      @endforeach
    </table>
  </div>
</div>
@endif

{{-- ── S3: INTERROGATORIO ────────────────────────────────────────────────── --}}
@if($historia->int_sistemas)
<div class="seccion">
  <div class="sec-title">3. INTERROGATORIO POR APARATOS Y SISTEMAS</div>
  <div class="sec-body" style="white-space:pre-wrap;">{{ $historia->int_sistemas }}</div>
</div>
@endif

{{-- ── S4: EXPLORACIÓN FÍSICA ───────────────────────────────────────────── --}}
@php
  $svTieneData = $historia->exp_ta_sistolica || $historia->exp_frecuencia_cardiaca || $historia->exp_temperatura || $historia->exp_peso || $historia->exp_talla;
  $regionesConDato = array_filter(['Cabeza y cuello'=>$historia->exp_cabeza,'Tórax'=>$historia->exp_torax,'Abdomen'=>$historia->exp_abdomen,'Genitales'=>$historia->exp_genitales,'Columna'=>$historia->exp_columna,'Extremidades / Piel'=>$historia->exp_extremidades]);
  $neuro = $historia->exp_neurologica_array;
  $neuroFilas = array_filter(['pares_craneales'=>'Pares craneales','sistema_motor'=>'Sistema motor','sensibilidad'=>'Sensibilidad','reflejos'=>'Reflejos (OT)','vestibulo'=>'Vestíbulo-cerebeloso','marcha'=>'Marcha','dominancia'=>'Dominancia'], fn($k)=>!empty($neuro[$k]),ARRAY_FILTER_USE_KEY);
  $exp4TieneData = $svTieneData || $regionesConDato || $neuroFilas || $historia->exp_laboratorio;
@endphp
@if($exp4TieneData)
<div class="seccion">
  <div class="sec-title">4. EXPLORACIÓN FÍSICA</div>
  <div class="sec-body">

    @if($svTieneData)
    <div class="sub-title">Signos vitales</div>
    <div class="sv-row">
      @php $svs=[
        ['lbl'=>'T.A.','val'=>($historia->exp_ta_sistolica&&$historia->exp_ta_diastolica?"{$historia->exp_ta_sistolica}/{$historia->exp_ta_diastolica}":'—'),'unit'=>'mmHg'],
        ['lbl'=>'F.C.','val'=>$historia->exp_frecuencia_cardiaca??'—','unit'=>'bpm'],
        ['lbl'=>'F.R.','val'=>$historia->exp_frecuencia_respiratoria??'—','unit'=>'rpm'],
        ['lbl'=>'Temp.','val'=>$historia->exp_temperatura?$historia->exp_temperatura.'°':'—','unit'=>'°C'],
        ['lbl'=>'Peso','val'=>$historia->exp_peso??'—','unit'=>'kg'],
        ['lbl'=>'P.Ideal','val'=>$historia->exp_peso_ideal??'—','unit'=>'kg'],
        ['lbl'=>'Talla','val'=>$historia->exp_talla??'—','unit'=>'m'],
        ['lbl'=>'SpO₂','val'=>$historia->exp_saturacion?$historia->exp_saturacion.'%':'—','unit'=>'sat.'],
      ]; @endphp
      @foreach($svs as $sv)
      <div class="sv-cell">
        <div class="sv-lbl">{{ $sv['lbl'] }}</div>
        <div class="sv-val">{{ $sv['val'] }}</div>
        <div class="sv-unit">{{ $sv['unit'] }}</div>
      </div>
      @endforeach
    </div>
    @endif

    @if($regionesConDato)
    <div class="sub-title">Exploración por regiones</div>
    <table>
      @foreach($regionesConDato as $lbl=>$val)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $val }}</td></tr>
      @endforeach
    </table>
    @endif

    @if($neuroFilas)
    <div class="sub-title">Exploración neurológica</div>
    <table>
      @foreach($neuroFilas as $k=>$lbl)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $neuro[$k] }}</td></tr>
      @endforeach
    </table>
    @endif

    @if($historia->exp_laboratorio)
    <div class="sub-title">Laboratorio e imagen</div>
    <div style="padding-top:2px;white-space:pre-wrap;">{{ $historia->exp_laboratorio }}</div>
    @endif

  </div>
</div>
@endif

{{-- ── S6: TERAPÉUTICAS PREVIAS ─────────────────────────────────────────── --}}
@php $terap = $historia->terapeuticas_previas_array; @endphp
@php $terapFilas = array_filter(['fisicos'=>'Tratamientos físicos','farmacologicos'=>'Farmacológicos','psicoterapeuticos'=>'Psicoterapéuticos','alternativos'=>'Alternativos'], fn($k)=>!empty($terap[$k]),ARRAY_FILTER_USE_KEY); @endphp
@if($terapFilas)
<div class="seccion">
  <div class="sec-title">6. TERAPÉUTICAS PREVIAS EMPLEADAS</div>
  <div class="sec-body">
    <table>
      @foreach($terapFilas as $k=>$lbl)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $terap[$k] }}</td></tr>
      @endforeach
    </table>
  </div>
</div>
@endif

{{-- ── S7: EXAMEN MENTAL ────────────────────────────────────────────────── --}}
@php $em = $historia->examen_mental_array; @endphp
@php $emFilas = array_filter(['inspeccion'=>'Inspección general','lenguaje_pensamiento'=>'Lenguaje y pensamiento','funciones_intelectuales'=>'Funciones intelectuales','afectividad'=>'Afectividad','funciones_alucinaciones'=>'Funciones perceptivas','ideacion'=>'Ideación','observaciones'=>'Observaciones'], fn($k)=>!empty($em[$k]),ARRAY_FILTER_USE_KEY); @endphp
@if($emFilas)
<div class="seccion">
  <div class="sec-title">7. EXAMEN MENTAL</div>
  <div class="sec-body">
    <table>
      @foreach($emFilas as $k=>$lbl)
      <tr><td class="lbl">{{ $lbl }}</td><td>{{ $em[$k] }}</td></tr>
      @endforeach
    </table>
  </div>
</div>
@endif

{{-- ── S8: IMPRESIÓN DIAGNÓSTICA ────────────────────────────────────────── --}}
@php $dxArr = $historia->diagnosticos_array; @endphp
@if(count($dxArr) || $historia->dx_observaciones || $historia->pronostico_vida || $historia->pronostico_funcion)
<div class="seccion">
  <div class="sec-title">8. IMPRESIÓN DIAGNÓSTICA</div>
  <div class="sec-body">
    @if(count($dxArr))
    <div style="margin-bottom:4px;">
      @foreach($dxArr as $i=>$dx)
      <div style="margin-bottom:1px;">{{ $i+1 }}.
        @if(!empty($dx['codigo']))<span class="dx-badge">{{ $dx['codigo'] }}</span>@endif
        {{ $dx['descripcion']??'' }}
      </div>
      @endforeach
    </div>
    @endif
    <table>
      @if($historia->dx_observaciones)<tr><td class="lbl">Observaciones</td><td>{{ $historia->dx_observaciones }}</td></tr>@endif
      @if($historia->pronostico_vida)<tr><td class="lbl">Pronóstico — vida</td><td>{{ $historia->pronostico_vida }}</td></tr>@endif
      @if($historia->pronostico_funcion)<tr><td class="lbl">Pronóstico — función</td><td>{{ $historia->pronostico_funcion }}</td></tr>@endif
    </table>
  </div>
</div>
@endif

{{-- ── S9: TRATAMIENTO SUGERIDO ─────────────────────────────────────────── --}}
@php $trat = $historia->tratamiento_sugerido_array; @endphp
@if(array_filter($trat))
<div class="seccion">
  <div class="sec-title">9. TRATAMIENTO SUGERIDO Y JUSTIFICACIÓN</div>
  <div class="sec-body">
    @php
      $modals  = ['ti'=>'T.I.','tg'=>'T.G.','tf'=>'T.F.','ofg'=>'O.F.G.','ofi'=>'O.F.I.','ftx'=>'F.T.X.'];
      $activos = array_filter($modals, fn($k)=>!empty($trat[$k]), ARRAY_FILTER_USE_KEY);
    @endphp
    @if($activos)
    <div style="margin-bottom:4px;">
      <span style="font-weight:700;font-size:8px;color:#7b1c2e;text-transform:uppercase;">Modalidades: </span>
      @foreach($activos as $k=>$lbl)<span class="dx-badge">{{ $lbl }}</span>@endforeach
    </div>
    @endif
    <table>
      @if(!empty($trat['justificacion']))<tr><td class="lbl">Justificación</td><td>{{ $trat['justificacion'] }}</td></tr>@endif
      @if(!empty($trat['plan_fisico']))<tr><td class="lbl">Plan físico</td><td>{{ $trat['plan_fisico'] }}</td></tr>@endif
      @if(!empty($trat['plan_psicologico']))<tr><td class="lbl">Plan psicológico</td><td>{{ $trat['plan_psicologico'] }}</td></tr>@endif
      @if(!empty($trat['proxima_dia']))<tr><td class="lbl">Próxima cita</td><td>{{ $trat['proxima_dia'] }} {{ $trat['proxima_hora']??'' }} — {{ $trat['proxima_servicios']??'' }}</td></tr>@endif
    </table>
    <div class="firma-row">
      <div class="firma-cell"><div class="firma-line"></div>
        <div class="firma-txt">{{ $trat['nombre_medico']??'' }}<br>Médico · Céd. {{ $trat['cedula_medico']??'—' }}</div></div>
      <div class="firma-cell"><div class="firma-line"></div>
        <div class="firma-txt">{{ $historia->medico->name??'' }}<br>Responsable del establecimiento</div></div>
      <div class="firma-cell"><div class="firma-line"></div>
        <div class="firma-txt">{{ $historia->patient->full_name }}<br>Paciente / Familiar</div></div>
    </div>
  </div>
</div>
@endif

<div class="pie">
  Generado el {{ now()->format('d/m/Y H:i') }} &nbsp;·&nbsp; Instituto Marakame &nbsp;·&nbsp; NOM-004-SSA3-2012
</div>

</body>
</html>
