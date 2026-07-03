<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:10.5px; color:#1a1a1a; background:#fff; }

  .inst-header { background:#8B1A2B; color:#fff; padding:14px 28px; }
  .inst-name   { font-size:15px; font-weight:bold; letter-spacing:.5px; }
  .inst-sub    { font-size:8.5px; letter-spacing:.8px; opacity:.8; margin-top:2px; text-transform:uppercase; }
  .doc-title   { font-size:10px; font-weight:bold; text-align:right; opacity:.9; }
  .doc-folio   { font-size:8.5px; opacity:.75; margin-top:3px; text-align:right; }

  .patient-bar { background:#F8F0F1; border-bottom:2px solid #8B1A2B; padding:10px 28px; }
  .patient-name { font-size:14px; font-weight:bold; color:#8B1A2B; }
  .patient-meta { font-size:9px; color:#555; margin-top:2px; }

  .main { padding:14px 28px; }

  .section      { margin-bottom:14px; }
  .section-title {
    font-size:8.5px; font-weight:bold; text-transform:uppercase;
    letter-spacing:.8px; color:#8B1A2B;
    border-bottom:1px solid #e0c0c4; padding-bottom:4px; margin-bottom:6px;
  }

  .items-tbl { width:100%; border-collapse:collapse; }
  .items-tbl th {
    background:#F8F0F1; color:#8B1A2B; font-size:8px; text-transform:uppercase;
    letter-spacing:.5px; padding:5px 8px; text-align:left; border:1px solid #e0c0c4;
  }
  .items-tbl td { padding:4px 8px; border:1px solid #E5E5E5; vertical-align:top; font-size:10px; }
  .items-tbl tr:nth-child(even) td { background:#FAFAFA; }
  .qty-cell { text-align:center; font-weight:bold; color:#8B1A2B; }

  .warn-tag { font-size:8px; font-weight:bold; color:#92400E; background:#FEF3C7;
              border-radius:3px; padding:0 4px; margin-right:3px; }

  .obs-text { color:#666; font-size:9.5px; }

  .info-row { display:flex; gap:40px; margin-bottom:10px; }
  .info-lbl { font-size:8.5px; text-transform:uppercase; letter-spacing:.5px; color:#888; font-weight:bold; }
  .info-val { font-size:11px; font-weight:bold; color:#1a1a1a; }

  .firma-section { margin-top:20px; padding-top:12px; border-top:1px solid #E5E5E5; }
  .firma-col { display:inline-block; width:46%; vertical-align:top; }
  .firma-line { border-top:1px solid #333; margin-top:36px; padding-top:5px; font-size:9px; color:#444; text-align:center; }
  .firma-name { font-size:10px; font-weight:bold; text-align:center; margin-bottom:2px; }

  .page-footer { text-align:right; font-size:8.5px; color:#AAA; margin-top:20px;
                 padding-top:8px; border-top:1px dashed #E5E5E5; line-height:1.6; }

  .empty-note { font-size:10px; color:#999; font-style:italic; padding:6px 0; }
</style>
</head>
<body>

{{-- ══ Header ══ --}}
<table width="100%" cellpadding="0" cellspacing="0" style="background:#8B1A2B;color:#fff;padding:14px 28px;">
  <tr>
    <td>
      <div class="inst-name">Instituto Marakame</div>
      <div class="inst-sub">Departamento Clínico · Inventario de Pertenencias</div>
    </td>
    <td style="text-align:right;vertical-align:middle;">
      <div class="doc-title">INVENTARIO DE PERTENENCIAS</div>
      <div class="doc-folio">Folio: INV-{{ str_pad($inv->id, 6, '0', STR_PAD_LEFT) }}</div>
    </td>
  </tr>
</table>

{{-- ══ Barra paciente ══ --}}
<div class="patient-bar">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td>
        <div class="patient-name">{{ $inv->paciente_nombre ?? '—' }}</div>
        <div class="patient-meta">
          Fecha de registro: {{ \Carbon\Carbon::parse($inv->fecha)->isoFormat('D [de] MMMM [de] YYYY') }}
          &nbsp;·&nbsp;
          Consejero: {{ $inv->terapeuta_nombre ?? '—' }}
        </div>
      </td>
    </tr>
  </table>
</div>

<div class="main">

@php
  $renderSection = function(string $title, array $items, ?array $data) {
    $data = $data ?? [];
    $rows = [];
    foreach ($items as $key => $label) {
      $row = $data[$key] ?? [];
      $qty = (int) ($row['cantidad'] ?? 0);
      $obs = $row['observaciones'] ?? '';
      $rows[] = compact('key', 'label', 'qty', 'obs');
    }
    return $rows;
  };

  $ropaSections   = $renderSection('', $ropaItems,    $inv->ropa);
  $calzadoRows    = $renderSection('', $calzadoItems, $inv->calzado);
  $higieneRows    = $renderSection('', $higieneItems, $inv->higiene);

  $warnKeys = ['desodorante', 'enjuague_bucal', 'reloj_pulso'];
@endphp

{{-- ── Ropa de uso diario ── --}}
<div class="section">
  <div class="section-title">Ropa de Uso Diario</div>
  <table class="items-tbl" cellspacing="0" cellpadding="0">
    <thead>
      <tr>
        <th style="width:55%">Artículo</th>
        <th style="width:12%">Cantidad</th>
        <th>Observaciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($ropaSections as $r)
      <tr>
        <td>{{ $r['label'] }}</td>
        <td class="qty-cell">{{ $r['qty'] > 0 ? $r['qty'] : '—' }}</td>
        <td class="obs-text">{{ $r['obs'] ?: '' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- ── Calzado ── --}}
<div class="section">
  <div class="section-title">Calzado</div>
  <table class="items-tbl" cellspacing="0" cellpadding="0">
    <thead>
      <tr>
        <th style="width:55%">Artículo</th>
        <th style="width:12%">Cantidad</th>
        <th>Observaciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($calzadoRows as $r)
      <tr>
        <td>{{ $r['label'] }}</td>
        <td class="qty-cell">{{ $r['qty'] > 0 ? $r['qty'] : '—' }}</td>
        <td class="obs-text">{{ $r['obs'] ?: '' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- ── Higiene y accesorios ── --}}
<div class="section">
  <div class="section-title">Higiene Personal y Accesorios</div>
  <table class="items-tbl" cellspacing="0" cellpadding="0">
    <thead>
      <tr>
        <th style="width:55%">Artículo</th>
        <th style="width:12%">Cantidad</th>
        <th>Observaciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($higieneRows as $r)
      <tr>
        <td>
          @if(in_array($r['key'], ['desodorante', 'enjuague_bucal']))<span class="warn-tag">SIN ALCOHOL</span>@endif
          @if($r['key'] === 'reloj_pulso')<span class="warn-tag">NO OSTENTOSO</span>@endif
          {{ str_replace([' (SIN ALCOHOL ⚠️)', ' (sin ostentación)'], '', $r['label']) }}
        </td>
        <td class="qty-cell">{{ $r['qty'] > 0 ? $r['qty'] : '—' }}</td>
        <td class="obs-text">{{ $r['obs'] ?: '' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@if($inv->observaciones)
<div class="section">
  <div class="section-title">Observaciones Generales</div>
  <div style="font-size:10.5px; line-height:1.6; padding:6px 0;">{{ $inv->observaciones }}</div>
</div>
@endif

{{-- ══ Firmas ══ --}}
<div class="firma-section">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td style="width:48%; text-align:center; padding-right:16px;">
        <div class="firma-name">{{ $inv->paciente_nombre ?? '______________________________' }}</div>
        <div class="firma-line">Nombre y Firma del Paciente</div>
      </td>
      <td style="width:4%;"></td>
      <td style="width:48%; text-align:center; padding-left:16px;">
        <div class="firma-name">{{ $inv->terapeuta_nombre ?? '______________________________' }}</div>
        <div class="firma-line">Nombre y Firma del Consejero</div>
      </td>
    </tr>
  </table>
</div>

{{-- ══ Footer ══ --}}
<div class="page-footer">
  Generado: {{ now()->isoFormat('D MMM YYYY, H:mm') }} hrs &nbsp;·&nbsp;
  Instituto Marakame · Departamento Clínico &nbsp;·&nbsp;
  NOM-028-SSA2 · NOM-004-SSA3
</div>

</div>
</body>
</html>
