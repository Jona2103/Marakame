<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:10px; color:#222; background:#fff; }
  .page { padding:18mm 16mm; }

  /* Encabezado */
  .header { display:table; width:100%; border-bottom:2px solid #7B1C2E; padding-bottom:8px; margin-bottom:12px; }
  .header-logo { display:table-cell; width:60px; vertical-align:middle; }
  .header-info { display:table-cell; vertical-align:middle; padding-left:10px; }
  .header-info h1 { font-size:15px; color:#7B1C2E; font-weight:bold; letter-spacing:1px; }
  .header-info p  { font-size:9px; color:#555; margin-top:2px; }
  .header-folio   { display:table-cell; text-align:right; vertical-align:middle; }
  .header-folio .folio-box { border:1.5px solid #7B1C2E; border-radius:4px; padding:6px 12px; display:inline-block; }
  .header-folio .folio-label { font-size:8px; color:#7B1C2E; text-transform:uppercase; letter-spacing:1px; }
  .header-folio .folio-num   { font-size:14px; font-weight:bold; color:#7B1C2E; }

  /* Secciones */
  .section { margin-bottom:10px; }
  .section-title {
    background:#7B1C2E; color:#fff; font-size:9px; font-weight:bold;
    padding:4px 8px; text-transform:uppercase; letter-spacing:0.5px;
    margin-bottom:6px;
  }

  /* Grid de campos */
  .grid { display:table; width:100%; border-collapse:collapse; }
  .row  { display:table-row; }
  .cell { display:table-cell; padding:3px 6px; border:0.5px solid #ddd; vertical-align:top; }
  .cell.label { background:#f9f0f2; color:#7B1C2E; font-weight:bold; font-size:9px; width:30%; }
  .cell.value { font-size:10px; color:#333; }
  .cell-full { display:block; padding:3px 6px; border:0.5px solid #ddd; }
  .cell-full.label { background:#f9f0f2; color:#7B1C2E; font-weight:bold; font-size:9px; }
  .cell-full.value { font-size:10px; color:#333; min-height:16px; }

  /* Chips / etiquetas */
  .chip-row { padding:4px 6px; border:0.5px solid #ddd; font-size:10px; }
  .chip { display:inline-block; background:#f9f0f2; border:0.5px solid #c9a0aa; color:#7B1C2E;
          border-radius:10px; padding:1px 7px; margin:1px 2px; font-size:9px; }

  /* Tabla genérica */
  table.data { width:100%; border-collapse:collapse; font-size:9px; }
  table.data th { background:#7B1C2E; color:#fff; padding:3px 5px; text-align:left; }
  table.data td { border:0.5px solid #ddd; padding:3px 5px; color:#333; }
  table.data tr:nth-child(even) td { background:#fdf8f9; }

  /* Firmas */
  .firma-row { display:table; width:100%; margin-top:24px; }
  .firma-cell { display:table-cell; width:48%; text-align:center; }
  .firma-line { border-top:1px solid #7B1C2E; margin-top:32px; padding-top:4px; font-size:9px; color:#555; }

  .text-muted { color:#888; font-style:italic; }
  .bold { font-weight:bold; }
  .mt-4 { margin-top:8px; }
</style>
</head>
<body>
<div class="page">

  {{-- ENCABEZADO --}}
  <div class="header">
    <div class="header-info">
      <h1>INSTITUTO MARAKAME</h1>
      <p>Centro de Tratamiento de Adicciones · NOM-028-SSA2 · NOM-004-SSA3</p>
      <p style="margin-top:4px;font-size:10px;font-weight:bold;color:#7B1C2E;">REGISTRO DE LLAMADA / PRE-DIAGNÓSTICO</p>
    </div>
    <div class="header-folio">
      <div class="folio-box">
        <div class="folio-label">Folio</div>
        <div class="folio-num">{{ $llamada->folio ?? '—' }}</div>
      </div>
    </div>
  </div>

  {{-- SECCIÓN 1 — DATOS DE LA LLAMADA --}}
  <div class="section">
    <div class="section-title">1. Datos de la llamada</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Fecha</div>
        <div class="cell value">{{ $llamada->fecha ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y') : '—' }}</div>
        <div class="cell label">Hora</div>
        <div class="cell value">{{ $llamada->hora ?? '—' }}</div>
        <div class="cell label">Atendió</div>
        <div class="cell value">{{ $llamada->quien_atendio ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Fuente de referencia</div>
        <div class="cell value" colspan="3">
          {{ $llamada->f_referencia ?? '—' }}
          @if($llamada->f_referencia_otro) · {{ $llamada->f_referencia_otro }} @endif
        </div>
        <div class="cell label">Status</div>
        <div class="cell value">{{ ucfirst($llamada->status ?? 'borrador') }}</div>
      </div>
    </div>
  </div>

  {{-- SECCIÓN 2 — DATOS DEL SOLICITANTE --}}
  <div class="section">
    <div class="section-title">2. Datos del solicitante</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Nombre</div>
        <div class="cell value" style="width:70%">{{ $personaSolicitante->nombre ?? '—' }}</div>
        <div class="cell label">Ocupación</div>
        <div class="cell value">{{ $personaSolicitante->ocupacion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Tel. casa</div>
        <div class="cell value">{{ $personaSolicitante->tel_casa ?? '—' }}</div>
        <div class="cell label">Celular</div>
        <div class="cell value">{{ $personaSolicitante->celular ?? '—' }}</div>
        <div class="cell label">Lugar</div>
        <div class="cell value">
          @if(!empty($personaSolicitante->ciudad) || !empty($personaSolicitante->estado))
            {{ trim(implode(', ', array_filter([$personaSolicitante->ciudad ?? '', $personaSolicitante->estado ?? '']))) }}
          @else
            {{ $personaSolicitante->lugar ?? '—' }}
          @endif
        </div>
      </div>
      <div class="row">
        <div class="cell label">Dirección</div>
        <div class="cell value" colspan="5">{{ $personaSolicitante->direccion ?? '—' }}</div>
      </div>
    </div>
  </div>

  {{-- SECCIÓN 3 — DATOS DEL PROSPECTO (ASPIRANTE) --}}
  <div class="section">
    <div class="section-title">3. Datos del prospecto</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Nombre</div>
        <div class="cell value" style="width:50%">{{ $personaAspirante->nombre ?? '—' }}</div>
        <div class="cell label">Edad</div>
        <div class="cell value">{{ $personaAspirante->edad ?? '—' }}</div>
        <div class="cell label">Hijos</div>
        <div class="cell value">{{ $personaAspirante->hijos ?? '0' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Estado civil</div>
        <div class="cell value">{{ $personaAspirante->estado_civil ?? '—' }}</div>
        <div class="cell label">Escolaridad</div>
        <div class="cell value">{{ $personaAspirante->escolaridad ?? '—' }}</div>
        <div class="cell label">Ocupación</div>
        <div class="cell value">{{ $personaAspirante->ocupacion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Tel. contacto</div>
        <div class="cell value">{{ $personaAspirante->tel_contacto ?? '—' }}</div>
        <div class="cell label">Origen</div>
        <div class="cell value">
          @if(!empty($personaAspirante->origen_ciudad) || !empty($personaAspirante->origen_estado))
            {{ trim(implode(', ', array_filter([$personaAspirante->origen_ciudad ?? '', $personaAspirante->origen_estado ?? '']))) }}
          @else
            {{ $personaAspirante->origen ?? '—' }}
          @endif
        </div>
        <div class="cell label">Dirección</div>
        <div class="cell value">{{ $personaAspirante->direccion ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Parentesco con solicitante</div>
        <div class="cell value" colspan="5">
          @php $parentesco = json_decode($aspirante->parentesco ?? '[]', true); @endphp
          @if(!empty($parentesco))
            @foreach($parentesco as $p)<span class="chip">{{ $p }}</span>@endforeach
          @else —
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- SECCIÓN 4 — SUSTANCIAS --}}
  <div class="section">
    <div class="section-title">4. Sustancias de consumo</div>
    <div class="chip-row">
      @php $sustancias = json_decode($llamada->sustancias ?? '[]', true); @endphp
      @if(!empty($sustancias))
        @foreach($sustancias as $s)<span class="chip">{{ $s }}</span>@endforeach
        @if($llamada->sustancias_otro) · Otro: {{ $llamada->sustancias_otro }} @endif
      @else
        <span class="text-muted">No especificado</span>
      @endif
    </div>
    <div class="grid mt-4">
      <div class="row">
        <div class="cell label">¿Dispuesto a internarse?</div>
        <div class="cell value">{{ $llamada->dispuesto_internarse === null ? '—' : ($llamada->dispuesto_internarse ? 'Sí' : 'No') }}</div>
        <div class="cell label">¿Se realizó intervención?</div>
        <div class="cell value">{{ $llamada->se_realizo_intervencion === null ? '—' : ($llamada->se_realizo_intervencion ? 'Sí' : 'No') }}</div>
        <div class="cell label">¿Ha estado en tratamiento?</div>
        <div class="cell value">{{ $llamada->ha_estado_tratamiento === null ? '—' : ($llamada->ha_estado_tratamiento ? 'Sí' : 'No') }}</div>
      </div>
      <div class="row">
        <div class="cell label">Conclusión intervención</div>
        <div class="cell value" colspan="3">{{ $llamada->conclusion_intervencion ?? '—' }}</div>
        <div class="cell label">Dónde trató</div>
        <div class="cell value">{{ $llamada->donde_tratamiento ?? '—' }}</div>
      </div>
    </div>
  </div>

  {{-- SECCIÓN 5 — ACUERDO Y CIERRE --}}
  <div class="section">
    <div class="section-title">5. Acuerdo y cierre</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Posibilidades económicas</div>
        <div class="cell value">{{ $llamada->posibilidades_economicas ?? '—' }}</div>
        <div class="cell label">Médico que valoró</div>
        <div class="cell value">{{ $llamada->nombre_medico ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Llamarle</div>
        <div class="cell value">{{ $llamada->llamarle_fecha ?? '—' }}</div>
        <div class="cell label">Esperar llamada</div>
        <div class="cell value">{{ $llamada->esperar_llamada ?? '—' }}</div>
        <div class="cell label">Esperar visita</div>
        <div class="cell value">{{ $llamada->esperar_visita ?? '—' }}</div>
        <div class="cell label">Posible ingreso</div>
        <div class="cell value">{{ $llamada->posible_ingreso ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Otro acuerdo</div>
        <div class="cell value" colspan="7">{{ $llamada->otro_acuerdo ?? '—' }}</div>
      </div>
    </div>
    @if($llamada->conclusion_medica)
    <div style="margin-top:5px;">
      <div class="cell-full label">Conclusión médica</div>
      <div class="cell-full value">{{ $llamada->conclusion_medica }}</div>
    </div>
    @endif
  </div>

  <div style="text-align:center;margin-top:16px;font-size:8px;color:#aaa;border-top:0.5px solid #eee;padding-top:6px;">
    Instituto Marakame · Documento generado el {{ now()->format('d/m/Y H:i') }} · Folio {{ $llamada->folio ?? '—' }}
  </div>

</div>
</body>
</html>
