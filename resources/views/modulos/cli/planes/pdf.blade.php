<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Plan de Tratamiento — {{ $plan->patient?->full_name }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:9.5px; color:#222; background:#fff; line-height:1.3; }

  /* Cabecera */
  .hdr { display:table; width:100%; border-bottom:2px solid #7b1c2e; padding-bottom:6px; margin-bottom:10px; }
  .inst-name { font-size:13px; font-weight:700; color:#7b1c2e; }
  .inst-sub  { font-size:8px; color:#666; margin-top:2px; }
  .doc-title { font-size:12px; font-weight:700; color:#7b1c2e; }
  .doc-folio { font-size:8px; color:#555; margin-top:2px; }

  /* Secciones */
  .seccion { margin-bottom:8px; }
  .sec-title { background:#7b1c2e; color:#fff; font-size:9px; font-weight:700;
               padding:3px 7px; text-transform:uppercase; letter-spacing:0.04em; }
  .sec-body  { border:0.5px solid #c5a8b0; border-top:none; padding:5px 7px; }

  /* Tabla de datos */
  table.data { width:100%; border-collapse:collapse; }
  table.data td { padding:3px 5px; vertical-align:top; font-size:9.5px; }
  table.data td.lbl { font-weight:700; color:#7b1c2e; width:18%; white-space:nowrap; font-size:8.5px; }
  table.data td.val { color:#222; }
  table.data td.val-wide { color:#222; width:35%; }

  /* Bloque de texto narrativo */
  .text-block { background:#faf5f6; border:0.5px solid #ddc8cc; border-radius:2px;
                padding:5px 7px; font-size:9.5px; line-height:1.55; white-space:pre-wrap;
                min-height:18px; }
  .empty-block { color:#aaa; font-style:italic; }

  /* Badge estado */
  .badge { display:inline-block; padding:1px 7px; border-radius:8px; font-size:8.5px;
           font-weight:700; }
  .badge-active    { background:#d1fae5; color:#065f46; }
  .badge-draft     { background:#fef3c7; color:#92400e; }
  .badge-completed { background:#e0e7ff; color:#3730a3; }
  .badge-revised   { background:#f3f4f6; color:#374151; }

  /* Firmas */
  .firma-row  { display:table; width:100%; margin-top:24px; }
  .firma-cell { display:table-cell; text-align:center; width:33.3%; padding:0 10px; }
  .firma-line { border-top:0.5px solid #555; margin-bottom:3px; }
  .firma-txt  { font-size:8px; color:#555; line-height:1.5; }

  /* Pie */
  .pie { font-size:7.5px; color:#999; margin-top:8px; display:table; width:100%; border-top:0.5px solid #ccc; padding-top:4px; }
  .pie-left  { display:table-cell; }
  .pie-right { display:table-cell; text-align:right; }
</style>
</head>
<body>

@php
  $logoMK = 'file://' . public_path('images/logos/logo_marakame.png');
  $escudo = 'file://' . public_path('images/logos/escudo_nay.png');
@endphp
{{-- ── Encabezado ────────────────────────────────────────────── --}}
<div class="hdr">
  <div style="display:table-cell;vertical-align:middle;width:14%;">
    <img src="{{ $logoMK }}" style="height:48px;background:#fff;">
  </div>
  <div style="display:table-cell;vertical-align:middle;text-align:center;">
    <div class="inst-name">Instituto Marakame</div>
    <div class="inst-sub">Tratamiento de Adicciones · Departamento Clínico</div>
    <div class="doc-title" style="text-align:center;margin-top:3px;">Plan de Tratamiento</div>
    <div class="doc-folio" style="text-align:center;">Folio {{ $plan->id }} &nbsp;|&nbsp; {{ $plan->plan_date->format('d/m/Y') }}</div>
  </div>
  <div style="display:table-cell;vertical-align:middle;text-align:right;width:14%;">
    <img src="{{ $escudo }}" style="height:48px;background:#fff;">
  </div>
</div>

{{-- ── Datos generales ────────────────────────────────────────── --}}
<div class="seccion">
  <div class="sec-title">Datos del paciente y plan</div>
  <div class="sec-body">
    <table class="data">
      <tr>
        <td class="lbl">Paciente:</td>
        <td class="val-wide">{{ $plan->patient?->full_name ?? '—' }}</td>
        <td class="lbl">Fecha del plan:</td>
        <td class="val">{{ $plan->plan_date->format('d/m/Y') }}</td>
        <td class="lbl">Estado:</td>
        <td class="val">
          @switch($plan->status)
            @case('active')    <span class="badge badge-active">Activo</span>@break
            @case('draft')     <span class="badge badge-draft">Borrador</span>@break
            @case('completed') <span class="badge badge-completed">Completado</span>@break
            @case('revised')   <span class="badge badge-revised">Revisado</span>@break
            @default           <span class="badge badge-revised">{{ ucfirst($plan->status) }}</span>
          @endswitch
        </td>
      </tr>
      <tr>
        <td class="lbl">Elaboró:</td>
        <td class="val-wide">{{ $plan->createdBy?->name ?? '—' }}</td>
        <td class="lbl">Rol:</td>
        <td class="val">{{ $plan->author_role ? ucfirst($plan->author_role) : '—' }}</td>
        <td class="lbl">Estancia est.:</td>
        <td class="val">{{ $plan->estimated_stay_days ? $plan->estimated_stay_days . ' días' : '—' }}</td>
      </tr>
      <tr>
        <td class="lbl">Aprobó:</td>
        <td class="val-wide">{{ $plan->approvedBy?->name ?? 'Pendiente de aprobación' }}</td>
        <td class="lbl">Próx. revisión:</td>
        <td class="val" colspan="3">
          {{ $plan->next_review_date ? $plan->next_review_date->format('d/m/Y') : 'Sin fecha programada' }}
          @if($plan->needs_review) &nbsp;<strong style="color:#c0392b;">(REVISIÓN VENCIDA)</strong> @endif
        </td>
      </tr>
    </table>
  </div>
</div>

{{-- ── Resumen diagnóstico ──────────────────────────────────── --}}
<div class="seccion">
  <div class="sec-title">Resumen diagnóstico</div>
  <div class="sec-body">
    <div class="text-block {{ $plan->diagnosis_summary ? '' : 'empty-block' }}">{{ $plan->diagnosis_summary ?: 'Sin registro' }}</div>
  </div>
</div>

{{-- ── Objetivos del tratamiento ───────────────────────────── --}}
<div class="seccion">
  <div class="sec-title">Objetivos del tratamiento</div>
  <div class="sec-body">
    <div class="text-block {{ $plan->treatment_objectives ? '' : 'empty-block' }}">{{ $plan->treatment_objectives ?: 'Sin registro' }}</div>
  </div>
</div>

{{-- ── Planes por área ─────────────────────────────────────── --}}
@php
  $areas = [
    'pharmacological_plan' => 'Plan Farmacológico',
    'psychological_plan'   => 'Plan Psicológico',
    'nursing_plan'         => 'Plan de Enfermería',
    'nutritional_plan'     => 'Plan Nutricional',
    'social_work_plan'     => 'Plan de Trabajo Social',
  ];
@endphp

@foreach($areas as $field => $label)
  @if($plan->$field)
  <div class="seccion">
    <div class="sec-title">{{ $label }}</div>
    <div class="sec-body">
      <div class="text-block">{{ $plan->$field }}</div>
    </div>
  </div>
  @endif
@endforeach

{{-- ── Firmas ──────────────────────────────────────────────── --}}
<div class="firma-row">
  <div class="firma-cell">
    <div class="firma-line"></div>
    <div class="firma-txt">
      Elaboró<br>
      {{ $plan->createdBy?->name ?? '' }}<br>
      {{ $plan->author_role ? ucfirst($plan->author_role) : '' }}
    </div>
  </div>
  <div class="firma-cell">
    <div class="firma-line"></div>
    <div class="firma-txt">
      Autorizó / Aprobó<br>
      {{ $plan->approvedBy?->name ?? '' }}<br>
      &nbsp;
    </div>
  </div>
  <div class="firma-cell">
    <div class="firma-line"></div>
    <div class="firma-txt">
      Dirección General<br>
      &nbsp;<br>
      &nbsp;
    </div>
  </div>
</div>

{{-- ── Pie de página ──────────────────────────────────────── --}}
<div class="pie">
  <div class="pie-left">NOM-028-SSA2-2009 · NOM-004-SSA3-2012 — Expediente Clínico · Instituto Marakame</div>
  <div class="pie-right">Generado: {{ now()->format('d/m/Y H:i') }}</div>
</div>

</body>
</html>
