<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1a1a; background:#fff; }

  /* ── Header institucional ── */
  .inst-header {
    background:#8B1A2B; color:#fff; padding:14px 28px; margin-bottom:0;
  }
  .inst-name { font-size:16px; font-weight:bold; letter-spacing:.5px; }
  .inst-sub  { font-size:9px; letter-spacing:.8px; opacity:.8; margin-top:2px; text-transform:uppercase; }
  .doc-title { font-size:11px; font-weight:bold; text-align:right; opacity:.9; }

  /* ── Sección paciente ── */
  .patient-bar {
    background:#F8F0F1; border-bottom:2px solid #8B1A2B;
    padding:10px 28px;
  }
  .patient-name { font-size:15px; font-weight:bold; color:#8B1A2B; }
  .patient-meta { font-size:9.5px; color:#555; margin-top:3px; }

  /* ── Contenido principal ── */
  .main { padding:18px 28px; }

  .section { margin-bottom:16px; }
  .section-title {
    font-size:9px; font-weight:bold; text-transform:uppercase;
    letter-spacing:.8px; color:#8B1A2B;
    border-bottom:1px solid #e0c0c4; padding-bottom:4px; margin-bottom:8px;
  }

  .info-table { width:100%; border-collapse:collapse; }
  .info-table td { padding:4px 0; vertical-align:top; font-size:10.5px; }
  .info-table td.lbl { color:#666; width:140px; font-weight:bold; font-size:9.5px; text-transform:uppercase; }

  .content-box {
    background:#FAFAFA; border:1px solid #E5E5E5; border-radius:4px;
    padding:10px 12px; font-size:11px; line-height:1.7; color:#222;
    white-space:pre-wrap; word-break:break-word;
  }

  /* ── Footer ── */
  .doc-footer {
    margin-top:32px; padding-top:14px; border-top:1px solid #E5E5E5;
  }
  .signature-block { display:inline-block; text-align:center; width:220px; }
  .signature-line  { border-top:1px solid #333; margin-top:36px; padding-top:4px; font-size:9.5px; color:#444; }
  .page-number { text-align:right; font-size:9px; color:#999; }

  .badge {
    display:inline-block; padding:2px 8px; border-radius:10px;
    font-size:9px; font-weight:bold;
  }
  .badge-primary { background:#f8e8ea; color:#8B1A2B; }
  .badge-green   { background:#e8f5e9; color:#16A34A; }
</style>
</head>
<body>

{{-- ══ Header ══ --}}
<table class="inst-header" width="100%" cellpadding="0" cellspacing="0">
  <tr>
    <td>
      <div class="inst-name">Instituto Marakame</div>
      <div class="inst-sub">Departamento Clínico · Registro de Sesión</div>
    </td>
    <td style="text-align:right;vertical-align:middle;">
      <div class="doc-title">NOTA DE SESIÓN CLÍNICA</div>
      <div style="font-size:9px;opacity:.75;margin-top:3px;">
        Folio: {{ strtoupper(substr($sesion->UUID, 0, 8)) }}
      </div>
    </td>
  </tr>
</table>

{{-- ══ Barra paciente ══ --}}
@php
  $nombrePaciente = $expediente->nombre_paciente ?? $expediente->nombre ?? 'Sin nombre';
  $clave = $expediente ? 'EXP-' . strtoupper(substr($expediente->ID_PACIENTE_FK ?? $expediente->UUID ?? '', 0, 8)) : '—';
  $fechaSesion = \Carbon\Carbon::parse($sesion->FECHA);
  $terapeuta = trim(($sesion->terapeuta_nombre ?? '') . ' ' . ($sesion->terapeuta_apellido ?? '')) ?: '—';

  $partes = explode(' — ', $sesion->TIPO_SESION ?? '', 2);
  $categoria   = count($partes) > 1 ? $partes[0] : '—';
  $tipoDisplay = count($partes) > 1 ? $partes[1] : ($partes[0] ?? '—');
@endphp

<div class="patient-bar">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td>
        <div class="patient-name">{{ $nombrePaciente }}</div>
        <div class="patient-meta">{{ $clave }} &nbsp;·&nbsp; Expediente Clínico</div>
      </td>
      <td style="text-align:right;vertical-align:middle;">
        <span class="badge badge-primary">{{ $categoria }}</span>
      </td>
    </tr>
  </table>
</div>

{{-- ══ Información general de la sesión ══ --}}
<div class="main">

  <div class="section">
    <div class="section-title">Información de la sesión</div>
    <table class="info-table" cellpadding="0" cellspacing="0">
      <tr>
        <td class="lbl">Fecha</td>
        <td>{{ $fechaSesion->isoFormat('dddd D [de] MMMM [de] YYYY') }}</td>
        <td class="lbl">Hora</td>
        <td>{{ $fechaSesion->format('H:i') }} hrs</td>
      </tr>
      <tr>
        <td class="lbl">Tipo de sesión</td>
        <td>{{ $tipoDisplay }}</td>
        <td class="lbl">Duración</td>
        <td>{{ $sesion->DURACION_MINUTOS ?? '—' }} minutos</td>
      </tr>
      <tr>
        <td class="lbl">Terapeuta</td>
        <td colspan="3">{{ $terapeuta }}</td>
      </tr>
    </table>
  </div>

  {{-- Descripción / Contenido --}}
  @if($sesion->DESCRIPCION)
  <div class="section">
    <div class="section-title">Descripción de la sesión</div>
    <div class="content-box">{{ $sesion->DESCRIPCION }}</div>
  </div>
  @endif

  {{-- Observaciones / Tarea --}}
  @if($sesion->OBSERVACIONES)
  <div class="section">
    <div class="section-title">Observaciones / Tarea asignada</div>
    <div class="content-box">{{ $sesion->OBSERVACIONES }}</div>
  </div>
  @endif

  {{-- Si no hay contenido --}}
  @if(!$sesion->DESCRIPCION && !$sesion->OBSERVACIONES)
  <div class="section">
    <div style="color:#999;font-style:italic;font-size:11px;">Sin contenido registrado.</div>
  </div>
  @endif

  {{-- ══ Footer / Firma ══ --}}
  <div class="doc-footer">
    <table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td>
          <div class="signature-block">
            <div class="signature-line">{{ $terapeuta }}<br>Terapeuta Responsable</div>
          </div>
        </td>
        <td style="text-align:right;vertical-align:bottom;">
          <div style="font-size:9px;color:#aaa;line-height:1.8;">
            Generado: {{ now()->isoFormat('D MMM YYYY, H:mm') }} hrs<br>
            Instituto Marakame · Departamento Clínico<br>
            NOM-028-SSA2 · NOM-004-SSA3
          </div>
        </td>
      </tr>
    </table>
  </div>

</div>
</body>
</html>
