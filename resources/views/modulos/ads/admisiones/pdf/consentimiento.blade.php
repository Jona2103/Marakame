<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size:10px; color:#222; background:#fff; }
  .page { padding:18mm 16mm; }

  .header { display:table; width:100%; border-bottom:2px solid #7B1C2E; padding-bottom:8px; margin-bottom:14px; }
  .header-info { display:table-cell; vertical-align:middle; }
  .header-info h1 { font-size:15px; color:#7B1C2E; font-weight:bold; letter-spacing:1px; }
  .header-info p  { font-size:9px; color:#555; margin-top:2px; }
  .header-folio   { display:table-cell; text-align:right; vertical-align:middle; }
  .header-folio .folio-box { border:1.5px solid #7B1C2E; border-radius:4px; padding:6px 12px; display:inline-block; }
  .header-folio .folio-label { font-size:8px; color:#7B1C2E; text-transform:uppercase; letter-spacing:1px; }
  .header-folio .folio-num   { font-size:14px; font-weight:bold; color:#7B1C2E; }

  .section { margin-bottom:10px; }
  .section-title {
    background:#7B1C2E; color:#fff; font-size:9px; font-weight:bold;
    padding:4px 8px; text-transform:uppercase; letter-spacing:0.5px;
    margin-bottom:6px;
  }

  .grid { display:table; width:100%; border-collapse:collapse; }
  .row  { display:table-row; }
  .cell { display:table-cell; padding:3px 6px; border:0.5px solid #ddd; vertical-align:top; }
  .cell.label { background:#f9f0f2; color:#7B1C2E; font-weight:bold; font-size:9px; width:35%; }
  .cell.value { font-size:10px; color:#333; }

  .texto-box {
    border:1px solid #bbb; border-radius:4px; padding:10px 12px;
    font-size:10px; line-height:1.7; color:#333; background:#fefefe;
    margin-top:4px;
  }

  .firma-row { display:table; width:100%; margin-top:36px; }
  .firma-cell { display:table-cell; width:45%; text-align:center; }
  .firma-cell-space { display:table-cell; width:10%; }
  .firma-line { border-top:1px solid #7B1C2E; margin-top:36px; padding-top:4px; font-size:9px; color:#555; }

  .footer-note { margin-top:20px; padding-top:8px; border-top:1px dashed #ccc;
                 font-size:8px; color:#888; text-align:center; }
  .bold { font-weight:bold; }
  .text-muted { color:#888; font-style:italic; }
</style>
</head>
<body>
<div class="page">

  {{-- ENCABEZADO --}}
  <div class="header">
    <div class="header-info">
      <h1>INSTITUTO MARAKAME</h1>
      <p>Centro de Tratamiento de Adicciones · NOM-028-SSA2 · NOM-004-SSA3</p>
      <p style="margin-top:4px;font-size:10px;font-weight:bold;color:#7B1C2E;">CONSENTIMIENTO INFORMADO PARA TRATAMIENTO RESIDENCIAL</p>
    </div>
    <div class="header-folio">
      <div class="folio-box">
        <div class="folio-label">Folio</div>
        <div class="folio-num">{{ $llamada->folio ?? '—' }}</div>
      </div>
    </div>
  </div>

  {{-- DATOS DEL PACIENTE --}}
  <div class="section">
    <div class="section-title">1. Datos del paciente</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Nombre del paciente</div>
        <div class="cell value bold">{{ $personaAspirante->nombre ?? '—' }}</div>
        <div class="cell label">Edad</div>
        <div class="cell value">{{ $personaAspirante->edad ? $personaAspirante->edad . ' años' : '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Tipo de tratamiento</div>
        <div class="cell value">Residencial</div>
        <div class="cell label">Fecha de registro</div>
        <div class="cell value">{{ $consentimiento->fecha_firma ? \Carbon\Carbon::parse($consentimiento->fecha_firma)->format('d/m/Y') : '—' }}</div>
      </div>
    </div>
  </div>

  {{-- DATOS DEL FIRMANTE --}}
  <div class="section">
    <div class="section-title">2. Datos del firmante</div>
    <div class="grid">
      <div class="row">
        <div class="cell label">Nombre del firmante</div>
        <div class="cell value bold">{{ $consentimiento->firmante ?? '—' }}</div>
        <div class="cell label">Parentesco</div>
        <div class="cell value">{{ $consentimiento->parentesco ?? '—' }}</div>
      </div>
      <div class="row">
        <div class="cell label">Tipo de firmante</div>
        <div class="cell value">
          @php
            $tipoMap = ['paciente' => 'Paciente', 'familiar' => 'Familiar', 'representante_legal' => 'Representante legal'];
          @endphp
          {{ $tipoMap[$consentimiento->tipo_firmante] ?? $consentimiento->tipo_firmante }}
        </div>
        <div class="cell label">Versión del texto</div>
        <div class="cell value">{{ $consentimiento->texto_version ?? '1.0' }}</div>
      </div>
    </div>
  </div>

  {{-- TEXTO DEL CONSENTIMIENTO --}}
  <div class="section">
    <div class="section-title">3. Declaración de consentimiento</div>
    <div class="texto-box">{{ $texto }}</div>
  </div>

  {{-- FIRMAS --}}
  <div class="firma-row">
    <div class="firma-cell">
      <div class="firma-line">
        <span class="bold">{{ $consentimiento->firmante ?? '___________________________' }}</span><br>
        Firmante ({{ $tipoMap[$consentimiento->tipo_firmante ?? ''] ?? 'Firmante' }})
      </div>
    </div>
    <div class="firma-cell-space"></div>
    <div class="firma-cell">
      <div class="firma-line">
        ___________________________<br>
        Personal de Admisiones · Instituto Marakame
      </div>
    </div>
  </div>

  <div class="footer-note">
    Documento clínico oficial · No se puede modificar una vez firmado · NOM-004-SSA3-2012 §7.1 · Folio: {{ $llamada->folio ?? '—' }}
  </div>

</div>
</body>
</html>
