<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }

  .header { border-bottom: 2px solid #7B1C2E; padding-bottom: 8px; margin-bottom: 10px; }
  .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
  .inst-name { font-size: 13px; font-weight: bold; color: #7B1C2E; }
  .inst-sub  { font-size: 9px; color: #555; margin-top: 2px; }
  .doc-title { font-size: 12px; font-weight: bold; color: #7B1C2E; text-align: right; }
  .doc-folio { font-size: 9px; color: #555; text-align: right; margin-top: 2px; }

  .section { margin-bottom: 10px; }
  .section-title {
    background: #7B1C2E; color: #fff;
    font-size: 9px; font-weight: bold; letter-spacing: 0.05em;
    padding: 3px 8px; margin-bottom: 6px;
    text-transform: uppercase;
  }

  table.data { width: 100%; border-collapse: collapse; }
  table.data td { padding: 3px 6px; vertical-align: top; }
  table.data td.lbl { font-weight: bold; color: #555; width: 13%; font-size: 9px; white-space: nowrap; }
  table.data td.val { color: #222; width: 20%; }
  table.data td.val-wide { color: #222; width: 34%; }

  table.grid { width: 100%; border-collapse: collapse; margin-top: 4px; }
  table.grid th { background: #f0e8ea; color: #7B1C2E; font-size: 9px; padding: 3px 6px; border: 0.5px solid #d4b8be; text-align: center; }
  table.grid td { font-size: 9px; padding: 3px 6px; border: 0.5px solid #d4b8be; text-align: center; }

  .text-block { background: #faf7f7; border: 0.5px solid #e0d0d3; border-radius: 3px; padding: 6px 8px; font-size: 9.5px; line-height: 1.5; min-height: 20px; white-space: pre-wrap; }
  .empty-block { color: #aaa; font-style: italic; }

  .footer { border-top: 1px solid #7B1C2E; margin-top: 14px; padding-top: 6px; display: flex; justify-content: space-between; font-size: 8px; color: #777; }

  .firma-row { display: flex; justify-content: space-around; margin-top: 30px; }
  .firma-box { text-align: center; width: 40%; }
  .firma-line { border-top: 1px solid #333; margin-bottom: 4px; }
  .firma-label { font-size: 9px; color: #555; }

  .badge-alert { color: #c0392b; font-weight: bold; }
  .two-col { display: flex; gap: 10px; }
  .two-col > div { flex: 1; }
</style>
</head>
<body>

@php
  $logoMK  = 'file://' . public_path('images/logos/logo_marakame.png');
  $escudo  = 'file://' . public_path('images/logos/escudo_nay.png');
@endphp
{{-- ── Encabezado ──────────────────────────────────────────────── --}}
<div class="header">
  <div style="display:table;width:100%;">
    <div style="display:table-cell;vertical-align:middle;width:14%;">
      <img src="{{ $logoMK }}" style="height:48px;background:#fff;">
    </div>
    <div style="display:table-cell;vertical-align:middle;text-align:center;">
      <div class="inst-name">Instituto Marakame</div>
      <div class="inst-sub">Tratamiento de Adicciones · Departamento Médico</div>
      <div class="doc-title" style="text-align:center;margin-top:3px;">Nota de Evolución Médica</div>
      <div class="doc-folio" style="text-align:center;">Sesión #{{ $nota->no_sesion ?? '—' }} &nbsp;|&nbsp; Folio {{ $nota->id }}</div>
    </div>
    <div style="display:table-cell;vertical-align:middle;text-align:right;width:14%;">
      <img src="{{ $escudo }}" style="height:48px;background:#fff;">
    </div>
  </div>
</div>

{{-- ── Datos generales ─────────────────────────────────────────── --}}
<div class="section">
  <div class="section-title">Datos de la sesión</div>
  <table class="data">
    <tr>
      <td class="lbl">Paciente:</td>
      <td class="val-wide">{{ $nota->patient?->full_name ?? '—' }}</td>
      <td class="lbl">Fecha:</td>
      <td class="val">{{ $nota->fecha?->format('d/m/Y') ?? '—' }}</td>
      <td class="lbl">Hora:</td>
      <td class="val">{{ $nota->hora ? \Carbon\Carbon::parse($nota->hora)->format('H:i') : '—' }}</td>
    </tr>
    <tr>
      <td class="lbl">Médico:</td>
      <td class="val-wide">{{ $nota->medico?->nombre ?? $nota->medico?->name ?? '—' }}</td>
      <td class="lbl">Cédula:</td>
      <td class="val">{{ $nota->cedula_profesional ?? '—' }}</td>
      <td class="lbl">Ingreso:</td>
      <td class="val">{{ $nota->admission?->admission_date?->format('d/m/Y') ?? 'Sin ingreso' }}</td>
    </tr>
  </table>
</div>

{{-- ── Signos vitales ──────────────────────────────────────────── --}}
<div class="section">
  <div class="section-title">Signos vitales</div>
  <table class="grid">
    <thead>
      <tr>
        <th>F.C. (bpm)</th>
        <th>F.R. (rpm)</th>
        <th>Temperatura (°C)</th>
        <th>T.A. Sistólica</th>
        <th>T.A. Diastólica</th>
        <th>Peso (kg)</th>
        <th>Talla (m)</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td @if($nota->frecuencia_cardiaca && ($nota->frecuencia_cardiaca < 50 || $nota->frecuencia_cardiaca > 150)) class="badge-alert" @endif>
          {{ $nota->frecuencia_cardiaca ?? '—' }}
        </td>
        <td @if($nota->frecuencia_respiratoria && ($nota->frecuencia_respiratoria < 8 || $nota->frecuencia_respiratoria > 30)) class="badge-alert" @endif>
          {{ $nota->frecuencia_respiratoria ?? '—' }}
        </td>
        <td @if($nota->temperatura && $nota->temperatura > 39) class="badge-alert" @endif>
          {{ $nota->temperatura ?? '—' }}
        </td>
        <td @if($nota->ta_sistolica && $nota->ta_sistolica > 180) class="badge-alert" @endif>
          {{ $nota->ta_sistolica ?? '—' }}
        </td>
        <td @if($nota->ta_diastolica && $nota->ta_diastolica > 110) class="badge-alert" @endif>
          {{ $nota->ta_diastolica ?? '—' }}
        </td>
        <td>{{ $nota->peso ?? '—' }}</td>
        <td>{{ $nota->talla ?? '—' }}</td>
      </tr>
    </tbody>
  </table>
  @if($nota->tension_arterial)
    <div style="font-size:9px;color:#555;margin-top:3px;text-align:right;">T.A.: {{ $nota->tension_arterial }} mmHg</div>
  @endif
</div>

{{-- ── Evolución del cuadro ────────────────────────────────────── --}}
@if($nota->evolucion_cuadro)
<div class="section">
  <div class="section-title">Evolución y actualización del cuadro clínico</div>
  <div class="text-block">{{ $nota->evolucion_cuadro }}</div>
</div>
@endif

{{-- ── Exploración física ──────────────────────────────────────── --}}
@if($nota->exploracion_fisica)
<div class="section">
  <div class="section-title">Exploración física</div>
  <div class="text-block">{{ $nota->exploracion_fisica }}</div>
</div>
@endif

{{-- ── Estudios auxiliares ─────────────────────────────────────── --}}
@if($nota->estudios_auxiliares)
<div class="section">
  <div class="section-title">Resultados de estudios auxiliares</div>
  <div class="text-block">{{ $nota->estudios_auxiliares }}</div>
</div>
@endif

{{-- ── Diagnóstico, pronóstico y tratamiento ──────────────────── --}}
<div class="section">
  <div class="section-title">Diagnóstico, pronóstico y tratamiento</div>
  <div class="two-col">
    <div>
      <div style="font-size:9px;font-weight:bold;color:#555;margin-bottom:3px;">Diagnóstico / Problemas clínicos</div>
      <div class="text-block {{ $nota->diagnostico ? '' : 'empty-block' }}">{{ $nota->diagnostico ?: 'Sin registro' }}</div>
    </div>
    <div>
      <div style="font-size:9px;font-weight:bold;color:#555;margin-bottom:3px;">Pronóstico</div>
      <div class="text-block {{ $nota->pronostico ? '' : 'empty-block' }}">{{ $nota->pronostico ?: 'Sin registro' }}</div>
    </div>
  </div>
  @if($nota->tratamiento_indicaciones)
  <div style="margin-top:6px;">
    <div style="font-size:9px;font-weight:bold;color:#555;margin-bottom:3px;">Tratamiento e indicaciones médicas</div>
    <div class="text-block">{{ $nota->tratamiento_indicaciones }}</div>
  </div>
  @endif
  @if($nota->observaciones)
  <div style="margin-top:6px;">
    <div style="font-size:9px;font-weight:bold;color:#555;margin-bottom:3px;">Observaciones</div>
    <div class="text-block">{{ $nota->observaciones }}</div>
  </div>
  @endif
  @if($nota->proxima_sesion)
  <div style="margin-top:6px;font-size:9px;">
    <strong>Fecha de próxima sesión:</strong> {{ $nota->proxima_sesion->format('d/m/Y') }}
  </div>
  @endif
</div>

{{-- ── Firma ───────────────────────────────────────────────────── --}}
<div class="firma-row">
  <div class="firma-box">
    <div class="firma-line"></div>
    <div class="firma-label">Firma del médico responsable</div>
    <div style="font-size:9px;margin-top:2px;">{{ $nota->medico?->nombre ?? $nota->medico?->name ?? '' }}</div>
    @if($nota->cedula_profesional)
      <div style="font-size:8px;color:#777;">Cédula: {{ $nota->cedula_profesional }}</div>
    @endif
  </div>
</div>

{{-- ── Pie de página ───────────────────────────────────────────── --}}
<div class="footer">
  <div>NOM-004-SSA3-2012 — Expediente Clínico · Instituto Marakame</div>
  <div>Generado: {{ now()->format('d/m/Y H:i') }}</div>
</div>

</body>
</html>
