<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Requisición {{ $requisicion->folio_requisicion }}</title>
<style>
  @page { size: letter; margin: 18mm 16mm; }
  * { box-sizing: border-box; }
  body {
    font-family: Arial, sans-serif; font-size: 11pt; color: #000;
    margin: 0; padding: 0;
  }
  .header {
    border-bottom: 2px solid #000;
    padding-bottom: 10px; margin-bottom: 16px;
    display: flex; justify-content: space-between; align-items: flex-start;
  }
  .header h1 {
    font-size: 16pt; font-weight: 700; margin: 0;
    letter-spacing: 0.5px; text-transform: uppercase;
  }
  .header .subtitle { font-size: 10pt; color: #444; margin-top: 4px; }
  .folio-box {
    border: 2px solid #000; padding: 8px 14px;
    text-align: center; min-width: 150px;
  }
  .folio-box .label { font-size: 9pt; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
  .folio-box .value { font-size: 14pt; font-weight: 800; margin-top: 2px; }

  .meta-table { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
  .meta-table td {
    padding: 6px 8px; vertical-align: top; font-size: 10pt;
    border: 1px solid #888;
  }
  .meta-table td.label {
    background: #F0F0F0; font-weight: 700;
    text-transform: uppercase; font-size: 9pt; width: 22%;
  }

  .section-title {
    font-size: 11pt; font-weight: 800; text-transform: uppercase;
    letter-spacing: 0.5px; border-bottom: 1.5px solid #000;
    padding-bottom: 4px; margin: 18px 0 10px;
  }

  .articulos-table { width: 100%; border-collapse: collapse; font-size: 10pt; }
  .articulos-table th, .articulos-table td { border: 1px solid #888; padding: 6px 8px; }
  .articulos-table th {
    background: #E8E8E8; text-transform: uppercase;
    font-size: 9pt; letter-spacing: 0.4px;
  }
  .articulos-table .num { width: 4%; text-align: center; }
  .articulos-table .desc { width: 38%; }
  .articulos-table .unidad { width: 10%; text-align: center; }
  .articulos-table .cant { width: 10%; text-align: center; }
  .articulos-table .precio { width: 13%; text-align: right; }
  .articulos-table .subtotal { width: 13%; text-align: right; }
  .articulos-table tfoot td {
    background: #F0F0F0; font-weight: 700;
  }

  .justificacion-box {
    border: 1px solid #888; padding: 10px 12px;
    min-height: 50px; font-size: 10pt; line-height: 1.5;
  }

  .firmas {
    margin-top: 40px;
    display: flex; justify-content: space-between; flex-wrap: wrap;
    page-break-inside: avoid;
  }
  .firma {
    width: 18%; min-width: 130px; text-align: center;
    margin-top: 30px;
  }
  .firma-line {
    border-top: 1px solid #000; padding-top: 4px;
    font-size: 9pt; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.3px;
  }
  .firma-name { font-size: 9pt; margin-bottom: 4px; min-height: 14px; }
  .firma-meta { font-size: 8pt; color: #666; margin-top: 2px; }

  .status-stamp {
    position: fixed; top: 50%; left: 50%;
    transform: translate(-50%, -50%) rotate(-25deg);
    font-size: 60pt; font-weight: 800;
    color: rgba(0,0,0,0.08);
    z-index: -1; pointer-events: none;
    text-transform: uppercase; letter-spacing: 4px;
  }

  .footer-note {
    margin-top: 20px; padding-top: 8px;
    border-top: 1px solid #CCC;
    font-size: 8pt; color: #666; text-align: center;
  }

  .print-btn {
    position: fixed; top: 15px; right: 15px;
    background: #EA580C; color: white; border: none;
    padding: 8px 16px; border-radius: 6px; font-size: 11pt;
    cursor: pointer; font-weight: 600;
  }
  @media print {
    .print-btn { display: none; }
  }
</style>
</head>
<body>

<button class="print-btn" onclick="window.print()">🖨️ Imprimir</button>

@if($requisicion->estatus === 'aprobada')
  <div class="status-stamp">APROBADA</div>
@elseif($requisicion->estatus === 'rechazada')
  <div class="status-stamp">RECHAZADA</div>
@elseif(str_starts_with($requisicion->estatus, 'pendiente'))
  <div class="status-stamp">EN TRÁMITE</div>
@endif

<div class="header">
  <div>
    <h1>Requisición de Materiales</h1>
    <div class="subtitle">Instituto Marakame · {{ $requisicion->area_solicitante }}</div>
  </div>
  <div class="folio-box">
    <div class="label">Folio</div>
    <div class="value">{{ $requisicion->folio_requisicion }}</div>
  </div>
</div>

<table class="meta-table">
  <tr>
    <td class="label">Fecha solicitud</td>
    <td>{{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td>
    <td class="label">Fecha necesaria</td>
    <td>{{ $requisicion->fecha_necesaria?->format('d/m/Y') ?? 'No especificada' }}</td>
  </tr>
  <tr>
    <td class="label">Área solicitante</td>
    <td>{{ $requisicion->area_solicitante }}</td>
    <td class="label">Consecutivo</td>
    <td>#{{ $requisicion->numero_consecutivo }}</td>
  </tr>
  <tr>
    <td class="label">Solicitante</td>
    <td colspan="3">{{ $requisicion->creadoPor?->name ?? '—' }}</td>
  </tr>
</table>

<div class="section-title">Artículos Solicitados</div>
<table class="articulos-table">
  <thead>
    <tr>
      <th class="num">#</th>
      <th class="desc">Descripción</th>
      <th class="unidad">Unidad</th>
      <th class="cant">Cant. Sol.</th>
      <th class="cant">Cant. Apr.</th>
      <th class="precio">Precio U.</th>
      <th class="subtotal">Subtotal</th>
    </tr>
  </thead>
  <tbody>
    @foreach($requisicion->articulos as $i => $art)
    <tr>
      <td class="num">{{ $i + 1 }}</td>
      <td class="desc">
        {{ $art->descripcion }}
        @if($art->suministro)
          <br><span style="font-size:8pt;color:#666;">[{{ $art->suministro->clave }}]</span>
        @endif
      </td>
      <td class="unidad">{{ $art->unidad }}</td>
      <td class="cant">{{ $art->cantidad_solicitada }}</td>
      <td class="cant">{{ $art->cantidad_aprobada ?? '—' }}</td>
      <td class="precio">${{ number_format((float) ($art->precio_unitario ?? 0), 2) }}</td>
      <td class="subtotal">${{ $art->subtotal ?? '0.00' }}</td>
    </tr>
    @endforeach
  </tbody>
  @if($requisicion->total_estimado)
  <tfoot>
    <tr>
      <td colspan="6" style="text-align:right;">TOTAL ESTIMADO</td>
      <td class="subtotal">${{ number_format((float) $requisicion->total_estimado, 2) }}</td>
    </tr>
  </tfoot>
  @endif
</table>

<div class="section-title">Justificación</div>
<div class="justificacion-box">
  {{ $requisicion->justificacion ?? '—' }}
</div>

@if($requisicion->estatus === 'rechazada' && $requisicion->motivo_rechazo)
<div class="section-title" style="color:#DC2626;border-color:#DC2626;">Motivo del Rechazo</div>
<div class="justificacion-box" style="border-color:#DC2626;background:rgba(220,38,38,0.04);">
  {{ $requisicion->motivo_rechazo }}
</div>
@endif

<div class="section-title">Firmas de Autorización</div>
<div class="firmas">
  <div class="firma">
    <div class="firma-name">{{ $requisicion->creadoPor?->name ?? '' }}</div>
    <div class="firma-line">Solicitante</div>
    <div class="firma-meta">{{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '' }}</div>
  </div>
  <div class="firma">
    <div class="firma-name">{{ $requisicion->jefeArea?->name ?? '' }}</div>
    <div class="firma-line">Jefe de Área</div>
    <div class="firma-meta">{{ $requisicion->jefe_area_aprobado_en?->format('d/m/Y') ?? '' }}</div>
  </div>
  <div class="firma">
    <div class="firma-name">{{ $requisicion->administracion?->name ?? '' }}</div>
    <div class="firma-line">Rec. Materiales</div>
    <div class="firma-meta">{{ $requisicion->administracion_aprobado_en?->format('d/m/Y') ?? '' }}</div>
  </div>
  <div class="firma">
    <div class="firma-name"></div>
    <div class="firma-line">Administración</div>
    <div class="firma-meta">&nbsp;</div>
  </div>
  <div class="firma">
    <div class="firma-name">{{ $requisicion->direccion?->name ?? '' }}</div>
    <div class="firma-line">Dirección</div>
    <div class="firma-meta">{{ $requisicion->direccion_aprobado_en?->format('d/m/Y') ?? '' }}</div>
  </div>
</div>

<div class="footer-note">
  Documento generado automáticamente · {{ now()->format('d/m/Y H:i') }} ·
  Conserve este documento para auditoría · Manual de Procedimientos #5
</div>

</body>
</html>
