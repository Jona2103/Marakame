<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:9.5px; color:#222; }
  .page { padding:16mm 14mm; }

  .header { display:table; width:100%; border-bottom:2px solid #7B1C2E; padding-bottom:8px; margin-bottom:10px; }
  .header-info { display:table-cell; vertical-align:middle; }
  .header-info h1 { font-size:14px; color:#7B1C2E; font-weight:bold; }
  .header-info p  { font-size:8.5px; color:#555; margin-top:2px; }
  .header-folio   { display:table-cell; text-align:right; vertical-align:middle; }
  .folio-box { border:1.5px solid #7B1C2E; border-radius:4px; padding:5px 10px; display:inline-block; }
  .folio-label { font-size:8px; color:#7B1C2E; text-transform:uppercase; }
  .folio-num   { font-size:13px; font-weight:bold; color:#7B1C2E; }

  .section { margin-bottom:8px; }
  .section-title { background:#7B1C2E; color:#fff; font-size:8.5px; font-weight:bold;
                   padding:3px 7px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:5px; }
  .section-sub   { background:#f9f0f2; color:#7B1C2E; font-size:8.5px; font-weight:bold;
                   padding:2px 6px; margin-bottom:4px; border-left:3px solid #7B1C2E; }

  .grid { display:table; width:100%; border-collapse:collapse; }
  .row  { display:table-row; }
  .cell { display:table-cell; padding:2.5px 5px; border:0.5px solid #ddd; vertical-align:top; }
  .cell.lbl { background:#f9f0f2; color:#7B1C2E; font-weight:bold; font-size:8.5px; width:28%; }
  .cell.val { font-size:9.5px; color:#333; }

  table.data { width:100%; border-collapse:collapse; font-size:8.5px; }
  table.data th { background:#7B1C2E; color:#fff; padding:3px 4px; text-align:left; }
  table.data td { border:0.5px solid #ddd; padding:2.5px 4px; }
  table.data tr:nth-child(even) td { background:#fdf8f9; }

  .chip { display:inline-block; background:#f9f0f2; border:0.5px solid #c9a0aa; color:#7B1C2E;
          border-radius:10px; padding:1px 6px; margin:1px 2px; font-size:8px; }

  .score-box { display:inline-block; border:1px solid #7B1C2E; border-radius:3px;
               padding:2px 8px; font-weight:bold; color:#7B1C2E; font-size:9px; }

  .firma-row { display:table; width:100%; margin-top:20px; }
  .firma-cell { display:table-cell; width:48%; text-align:center; }
  .firma-line { border-top:1px solid #7B1C2E; margin-top:28px; padding-top:3px; font-size:8.5px; color:#555; }

  .text-muted { color:#888; font-style:italic; }
  .mt2 { margin-top:4px; }
</style>
</head>
<body>
<div class="page">

  {{-- ENCABEZADO --}}
  <div class="header">
    <div class="header-info">
      <h1>INSTITUTO MARAKAME</h1>
      <p>Centro de Tratamiento de Adicciones · NOM-028-SSA2 · NOM-004-SSA3</p>
      <p style="margin-top:3px;font-size:9.5px;font-weight:bold;color:#7B1C2E;">ESTUDIO SOCIOECONÓMICO</p>
    </div>
    <div class="header-folio">
      <div class="folio-box">
        <div class="folio-label">Folio</div>
        <div class="folio-num">{{ $llamada->folio ?? '—' }}</div>
      </div>
      <div style="font-size:8px;color:#888;margin-top:3px;text-align:right;">
        Fecha de aplicación del estudio socioeconómico: {{ $socioeconomico->se_fecha ? \Carbon\Carbon::parse($socioeconomico->se_fecha)->format('d/m/Y') : '—' }}
      </div>
    </div>
  </div>

  {{-- I. DATOS DEL SOLICITANTE --}}
  <div class="section">
    <div class="section-title">I. Datos generales del solicitante</div>

    {{-- Foto + datos en tabla --}}
    <div style="display:table;width:100%;margin-bottom:4px;">
      <div style="display:table-cell;width:72px;vertical-align:top;padding-right:8px;">
        @if($fotoBase64)
          <img src="{{ $fotoBase64 }}" style="width:68px;height:82px;object-fit:cover;border:0.5px solid #ddd;border-radius:3px;">
        @else
          <div style="width:68px;height:82px;border:0.5px dashed #ccc;border-radius:3px;background:#f9f9f9;display:flex;align-items:center;justify-content:center;font-size:8px;color:#aaa;text-align:center;">Sin foto</div>
        @endif
      </div>
      <div style="display:table-cell;vertical-align:top;">
    <div class="grid">
      <div class="row">
        <div class="cell lbl">Nombre completo</div>
        <div class="cell val" style="width:72%">{{ $personaSolicitante->nombre ?? '—' }}</div>
        <div class="cell lbl">Edad</div>
        <div class="cell val">{{ $personaSolicitante->edad ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Fecha de nacimiento</div>
        <div class="cell val">{{ $personaSolicitante->fecha_nac ?? '—' }}</div>
        <div class="cell lbl">Lugar de nacimiento</div>
        <div class="cell val">
          @if(!empty($personaSolicitante->lugar_nacimiento_ciudad) || !empty($personaSolicitante->lugar_nacimiento_estado))
            {{ trim(implode(', ', array_filter([$personaSolicitante->lugar_nacimiento_ciudad ?? '', $personaSolicitante->lugar_nacimiento_estado ?? '']))) }}
          @else
            {{ $personaSolicitante->lugar_nacimiento ?? '—' }}
          @endif
        </div>
        <div class="cell lbl">Sexo</div>
        <div class="cell val">{{ $personaSolicitante->sexo === 'M' ? 'Masculino' : ($personaSolicitante->sexo === 'F' ? 'Femenino' : '—') }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Estado civil</div>
        <div class="cell val">{{ $personaSolicitante->estado_civil ?? '—' }}</div>
        <div class="cell lbl">Escolaridad</div>
        <div class="cell val">{{ $personaSolicitante->escolaridad ?? '—' }}</div>
        <div class="cell lbl">Ocupación</div>
        <div class="cell val">{{ $personaSolicitante->ocupacion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Dirección</div>
        <div class="cell val" colspan="5">{{ $personaSolicitante->direccion ?? '—' }}
          @if($personaSolicitante->cp ?? false) · C.P. {{ $personaSolicitante->cp }} @endif
        </div>
      </div>
      <div class="row">
        <div class="cell lbl">Tel. fijo</div>
        <div class="cell val">{{ $personaSolicitante->tel_casa ?? '—' }}</div>
        <div class="cell lbl">Celular</div>
        <div class="cell val">{{ $personaSolicitante->celular ?? '—' }}</div>
        <div class="cell lbl">Tarjeta</div>
        <div class="cell val">{{ $socioeconomico->tarjeta ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Referencias</div>
        <div class="cell val" colspan="5">{{ $socioeconomico->referencias_solicitante ?? '—' }}</div>
      </div>
    </div>
      </div>{{-- cierre tabla-cell datos --}}
    </div>{{-- cierre tabla foto+datos --}}
  </div>

  {{-- II. DATOS DEL BENEFICIARIO --}}
  <div class="section">
    <div class="section-title">II. Datos del beneficiario (paciente)</div>
    <div class="grid">
      <div class="row">
        <div class="cell lbl">Nombre completo</div>
        <div class="cell val" style="width:72%">{{ $personaAspirante->nombre ?? '—' }}</div>
        <div class="cell lbl">Edad</div>
        <div class="cell val">{{ $personaAspirante->edad ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Fecha de nacimiento</div>
        <div class="cell val">{{ $personaAspirante->fecha_nac ?? '—' }}</div>
        <div class="cell lbl">Lugar de nacimiento</div>
        <div class="cell val">
          @if(!empty($personaAspirante->lugar_nacimiento_ciudad) || !empty($personaAspirante->lugar_nacimiento_estado))
            {{ trim(implode(', ', array_filter([$personaAspirante->lugar_nacimiento_ciudad ?? '', $personaAspirante->lugar_nacimiento_estado ?? '']))) }}
          @else
            {{ $personaAspirante->lugar_nacimiento ?? '—' }}
          @endif
        </div>
        <div class="cell lbl">Sexo</div>
        <div class="cell val">{{ $personaAspirante->sexo === 'M' ? 'Masculino' : ($personaAspirante->sexo === 'F' ? 'Femenino' : '—') }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Estado civil</div>
        <div class="cell val">{{ $personaAspirante->estado_civil ?? '—' }}</div>
        <div class="cell lbl">Escolaridad</div>
        <div class="cell val">{{ $personaAspirante->escolaridad ?? '—' }}</div>
        <div class="cell lbl">Ocupación</div>
        <div class="cell val">{{ $personaAspirante->ocupacion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Dirección</div>
        <div class="cell val" colspan="5">{{ $personaAspirante->direccion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Tel. fijo</div>
        <div class="cell val">{{ $personaAspirante->tel_contacto ?? '—' }}</div>
        <div class="cell lbl">Celular</div>
        <div class="cell val" colspan="3">{{ $personaAspirante->celular ?? '—' }}</div>
      </div>
    </div>

    {{-- Estructura familiar --}}
    @if($familia->isNotEmpty())
    <div class="section-sub mt2">Estructura familiar</div>
    <table class="data">
      <thead>
        <tr><th>Nombre</th><th>Parentesco</th><th>Edad</th><th>Sexo</th><th>Edo. Civil</th><th>Ocupación</th></tr>
      </thead>
      <tbody>
        @foreach($familia as $f)
        <tr>
          <td>{{ $f->nombre }}</td><td>{{ $f->parentesco }}</td><td>{{ $f->edad }}</td>
          <td>{{ $f->sexo }}</td><td>{{ $f->estado_civil }}</td><td>{{ $f->ocupacion }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @endif
  </div>

  {{-- III. EMPLEO E INGRESOS --}}
  <div class="section">
    <div class="section-title">III. Empleo e ingresos</div>
    <div class="grid">
      <div class="row">
        <div class="cell lbl">¿Empleo actual?</div>
        <div class="cell val">{{ $socioeconomico->empleo_actual === 'si' ? 'Sí' : ($socioeconomico->empleo_actual === 'no' ? 'No' : '—') }}</div>
        <div class="cell lbl">Empresa</div>
        <div class="cell val">{{ $socioeconomico->empresa_labora ?? '—' }}</div>
        <div class="cell lbl">Puesto</div>
        <div class="cell val">{{ $socioeconomico->puesto_ocupa ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Antigüedad</div>
        <div class="cell val">{{ $socioeconomico->antiguedad ?? '—' }}</div>
        <div class="cell lbl">Horario</div>
        <div class="cell val">{{ $socioeconomico->horario_trabajo ?? '—' }}</div>
        <div class="cell lbl">Dependientes</div>
        <div class="cell val">{{ $socioeconomico->dependientes_economicos ?? '0' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Ingreso mensual neto</div>
        <div class="cell val">$ {{ number_format($socioeconomico->ingreso_mensual ?? 0, 2) }}</div>
        <div class="cell lbl">Otros ingresos</div>
        <div class="cell val">$ {{ number_format($socioeconomico->otros_ingresos ?? 0, 2) }}</div>
        <div class="cell lbl">Categoría ocupación</div>
        <div class="cell val">{{ $socioeconomico->ocupacion_categoria ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Ingreso cónyuge</div>
        <div class="cell val">$ {{ number_format($socioeconomico->conyuge_ingreso ?? 0, 2) }}</div>
        <div class="cell lbl">Empresa cónyuge</div>
        <div class="cell val">{{ $socioeconomico->conyuge_empresa ?? '—' }}</div>
        <div class="cell lbl">Ocupación cónyuge</div>
        <div class="cell val">{{ $socioeconomico->conyuge_ocupacion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell lbl">Antigüedad cónyuge</div>
        <div class="cell val">{{ $socioeconomico->conyuge_antiguedad ?? '—' }}</div>
        <div class="cell lbl">¿Otro aporta?</div>
        <div class="cell val">{{ $socioeconomico->otro_aporta === 'si' ? 'Sí' : ($socioeconomico->otro_aporta === 'no' ? 'No' : '—') }}</div>
        <div class="cell lbl">Total ingresos</div>
        <div class="cell val"><strong>$ {{ number_format($socioeconomico->ingresos_totales ?? 0, 2) }}</strong></div>
      </div>
      <div class="row">
        <div class="cell lbl">Total egresos</div>
        <div class="cell val"><strong>$ {{ number_format($socioeconomico->egresos_totales ?? 0, 2) }}</strong></div>
        <div class="cell lbl">Balance</div>
        <div class="cell val">{{ $socioeconomico->balance_tipo === 'superavit' ? 'Superávit' : ($socioeconomico->balance_tipo === 'deficit' ? 'Déficit' : '—') }}</div>
        <div class="cell lbl"></div>
        <div class="cell val"></div>
      </div>
    </div>
    {{-- Desglose de ingresos --}}
    @if(!empty($ingresos_detalle))
    <div class="section-sub mt2">Desglose de ingresos mensuales</div>
    <table class="data">
      <thead><tr><th>Concepto</th><th>Monto</th></tr></thead>
      <tbody>
        @foreach(['solicitante'=>'Solicitante','conyuge'=>'Cónyuge','hijos_as'=>'Hijos(as)','otros'=>'Otros'] as $key => $label)
          @if(!empty($ingresos_detalle[$key]))
          <tr><td>{{ $label }}</td><td>{{ $ingresos_detalle[$key] }}</td></tr>
          @endif
        @endforeach
      </tbody>
    </table>
    @endif
    {{-- Desglose de egresos --}}
    @if(!empty($egresos_detalle))
    <div class="section-sub mt2">Desglose de egresos mensuales</div>
    <table class="data">
      <thead><tr><th>Concepto</th><th>Monto</th></tr></thead>
      <tbody>
        @php
          $egresosLabels = ['alimentacion'=>'Alimentación','renta_o_predio'=>'Renta/Predio','luz'=>'Luz','agua'=>'Agua','combustible'=>'Combustible','transporte'=>'Transporte','educacion'=>'Educación','telefono'=>'Teléfono','gastos_medicos'=>'Gastos médicos','esparcimiento'=>'Esparcimiento','otros'=>'Otros'];
        @endphp
        @foreach($egresosLabels as $key => $label)
          @if(!empty($egresos_detalle[$key]))
          <tr><td>{{ $label }}</td><td>{{ $egresos_detalle[$key] }}</td></tr>
          @endif
        @endforeach
      </tbody>
    </table>
    @endif
  </div>

  {{-- IV. TRANSPORTE --}}
  <div class="section">
    <div class="section-title">IV. Transporte</div>
    <div class="grid">
      <div class="row">
        <div class="cell lbl">¿Tiene auto?</div>
        <div class="cell val">{{ $socioeconomico->tiene_auto === 'si' ? 'Sí' : ($socioeconomico->tiene_auto === 'no' ? 'No' : '—') }}</div>
        <div class="cell lbl">Cantidad</div>
        <div class="cell val">{{ $socioeconomico->cantidad_autos ?? '0' }}</div>
        <div class="cell lbl">Categoría</div>
        <div class="cell val">{{ $socioeconomico->auto_categoria ?? '—' }}</div>
      </div>
    </div>
    @if($vehiculos->isNotEmpty())
    <table class="data mt2">
      <thead><tr><th>Marca</th><th>Modelo</th><th>Propietario</th></tr></thead>
      <tbody>
        @foreach($vehiculos as $v)
        <tr><td>{{ $v->marca }}</td><td>{{ $v->modelo }}</td><td>{{ $v->propietario }}</td></tr>
        @endforeach
      </tbody>
    </table>
    @endif
  </div>

  {{-- V. SALUD Y ADICCIONES --}}
  <div class="section">
    <div class="section-title">V. Salud y adicciones</div>
    <div class="grid">
    </div>
    <div class="section-sub mt2">¿Dónde reciben asistencia médica los miembros de su familia?</div>
    <table class="data" style="margin-top:3px;">
      <thead>
        <tr><th>Institución</th><th>¿Cuentan con ella?</th><th>No. familiares</th><th>Monto por consulta</th></tr>
      </thead>
      <tbody>
        @foreach(['issste'=>'ISSSTE','imss'=>'IMSS','seguro_popular'=>'Seguro Popular','consulta_particular'=>'Consulta particular'] as $key => $label)
        <tr>
          <td>{{ $label }}</td>
          <td>{{ $socioeconomico->$key === 'si' ? 'Sí' : ($socioeconomico->$key === 'no' ? 'No' : '—') }}</td>
          <td>{{ $socioeconomico->{$key.'_miembros'} ?? '—' }}</td>
          <td>
            @if($key === 'consulta_particular' && $socioeconomico->monto_consultas)
              $ {{ number_format($socioeconomico->monto_consultas, 2) }}
            @else
              —
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @if($socioeconomico->otros_salud)
    <div style="padding:3px 5px;border:0.5px solid #ddd;margin-top:2px;font-size:9px;">
      <strong style="color:#7B1C2E;">Otros servicios:</strong> {{ $socioeconomico->otros_salud }}
    </div>
    @endif
    <div>
    @php $adicciones = json_decode($socioeconomico->adicciones_detalle ?? '[]', true) ?? []; @endphp
    @if(count($adicciones))
    <table class="data" style="margin-top:3px;">
      <thead>
        <tr>
          <th style="width:30%">Tipo</th>
          <th style="width:25%">Cantidad</th>
          <th style="width:25%">Frecuencia</th>
        </tr>
      </thead>
      <tbody>
        @foreach($adicciones as $ad)
        <tr>
          <td>{{ $ad['tipo'] ?? '—' }}</td>
          <td>{{ ($ad['cantidad'] ?? '') !== '' ? $ad['cantidad'].' '.($ad['unidad'] ?? '') : '—' }}</td>
          <td>{{ $ad['frecuencia_periodo'] ?? '—' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @else
    <div style="font-size:9px;color:#666;padding:2px 5px;">Sin adicciones registradas.</div>
    @endif
    @if($socioeconomico->relacion_familiar)
    <div style="padding:3px 5px;border:0.5px solid #ddd;margin-top:2px;font-size:9px;">
      <strong style="color:#7B1C2E;">Relación familiar:</strong> {{ $socioeconomico->relacion_familiar }}
    </div>
    @endif
  </div>

  {{-- VI. VIVIENDA --}}
  <div class="section">
    <div class="section-title">VI. Vivienda</div>
    <div class="grid">
      <div class="row">
        <div class="cell lbl">Régimen</div>
        <div class="cell val">
          @php $reg = ['0'=>'Sin vivienda/Rentada','1'=>'Propia','2'=>'Más de 1']; @endphp
          {{ $reg[$socioeconomico->regimen_vivienda_score ?? ''] ?? '—' }}
        </div>
        <div class="cell lbl">Tipo</div>
        <div class="cell val">
          @php $tip = ['0'=>'Interés Social/Vecindad','1'=>'Residencial M.','2'=>'Residencial A.']; @endphp
          {{ $tip[$socioeconomico->tipo_vivienda ?? ''] ?? '—' }}
        </div>
        <div class="cell lbl">Espacio</div>
        <div class="cell val">
          @php $esp = ['0'=>'1-2 cuartos','1'=>'3-4 dormitorios','2'=>'Más de 4']; @endphp
          {{ $esp[$socioeconomico->espacio_habitaciones ?? ''] ?? '—' }}
        </div>
        <div class="cell lbl">Baños</div>
        <div class="cell val">
          @if($socioeconomico->banos === 'Otro' && $socioeconomico->banos_otro_especifica)
            {{ $socioeconomico->banos_otro_especifica }}
          @else
            {{ $socioeconomico->banos ?? '—' }}
          @endif
        </div>
      </div>
      <div class="row">
        <div class="cell lbl">Piso</div>
        <div class="cell val">
          @php $mat = ['0'=>'Tierra','1'=>'Concreto/Mosaico','2'=>'Otros']; @endphp
          {{ $socioeconomico->material_piso == 2 && $socioeconomico->material_piso_otro ? $socioeconomico->material_piso_otro : ($mat[(string)($socioeconomico->material_piso ?? '')] ?? '—') }}
        </div>
        <div class="cell lbl">Muros</div>
        <div class="cell val">{{ $socioeconomico->material_muros == 2 && $socioeconomico->material_muros_otro ? $socioeconomico->material_muros_otro : ($mat[(string)($socioeconomico->material_muros ?? '')] ?? '—') }}</div>
        <div class="cell lbl">Techo</div>
        <div class="cell val">
          @php $tec = ['0'=>'Lámina/Cartón','1'=>'Concreto','2'=>'Otros']; @endphp
          {{ $socioeconomico->material_techo == 2 && $socioeconomico->material_techo_otro ? $socioeconomico->material_techo_otro : ($tec[(string)($socioeconomico->material_techo ?? '')] ?? '—') }}
        </div>
        <div class="cell lbl">Características</div>
        <div class="cell val">
          @foreach($caracteristicas_vivienda as $c)<span class="chip">{{ $c }}</span>@endforeach
        </div>
      </div>
      @if($socioeconomico->otros_espacios)
      <div class="row">
        <div class="cell lbl">Otros espacios</div>
        <div class="cell val" colspan="7">{{ $socioeconomico->otros_espacios }}</div>
      </div>
      @endif
    </div>
  </div>

  {{-- VII. ALIMENTACIÓN --}}
  @if($alimentacion->isNotEmpty())
  <div class="section">
    <div class="section-title">VII. Alimentación</div>
    <table class="data">
      <thead>
        <tr><th>Alimento</th><th>Frecuencia</th></tr>
      </thead>
      <tbody>
        @foreach($alimentacion as $a)
        <tr>
          <td>{{ $a->tipo_alimento }}</td>
          <td>{{ ['diario'=>'Diario','tercer_dia'=>'C/3er día','semanal'=>'Semanal','mensual'=>'Mensual','ocasional'=>'Ocasional'][$a->frecuencia] ?? $a->frecuencia }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @endif

  {{-- VIII. REFERENCIAS PERSONALES --}}
  @if($referencias->isNotEmpty())
  <div class="section">
    <div class="section-title">VIII. Referencias personales</div>
    <table class="data">
      <thead><tr><th>Nombre</th><th>Teléfono</th><th>Relación</th><th>Tiempo de conocerse</th></tr></thead>
      <tbody>
        @foreach($referencias as $r)
        <tr><td>{{ $r->nombre }}</td><td>{{ $r->telefono }}</td><td>{{ $r->relacion }}</td><td>{{ $r->tiempo_conocerse }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @endif

  {{-- IX. DIAGNÓSTICO Y OBSERVACIONES --}}
  <div class="section">
    <div class="section-title">IX. Diagnóstico y observaciones</div>
    <div style="padding:4px 6px;border:0.5px solid #ddd;min-height:18px;font-size:9px;">
      {{ $socioeconomico->diagnostico_observaciones ?? '—' }}
    </div>
    @if($socioeconomico->observaciones_trabajador_social)
    <div class="section-sub mt2">Observaciones del trabajador social</div>
    <div style="padding:4px 6px;border:0.5px solid #ddd;min-height:16px;font-size:9px;">
      {{ $socioeconomico->observaciones_trabajador_social }}
    </div>
    @endif
    @if($socioeconomico->observaciones_visita)
    <div class="section-sub mt2">Observaciones de la visita domiciliaria</div>
    <div style="padding:4px 6px;border:0.5px solid #ddd;min-height:16px;font-size:9px;">
      {{ $socioeconomico->observaciones_visita }}
    </div>
    @endif
  </div>

  {{-- FIRMAS --}}
  <div class="firma-row">
    <div class="firma-cell">
      <div style="font-size:9px;color:#555;">{{ $socioeconomico->firma_solicitante_nombre ?? '' }}</div>
      <div class="firma-line">Firma del solicitante</div>
    </div>
    <div class="firma-cell"></div>
    <div class="firma-cell">
      <div style="font-size:9px;color:#555;">{{ $socioeconomico->firma_ts_nombre ?? '' }}</div>
      <div class="firma-line">Trabajador(a) Social</div>
    </div>
  </div>

  <div style="text-align:center;margin-top:14px;font-size:7.5px;color:#aaa;border-top:0.5px solid #eee;padding-top:5px;">
    Instituto Marakame · Documento generado el {{ now()->format('d/m/Y H:i') }} · Folio {{ $llamada->folio ?? '—' }}
  </div>

</div>
</body>
</html>
