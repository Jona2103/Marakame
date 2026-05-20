@extends('layouts.clinical')
@section('title', 'Pipeline de Admisión')
@section('page-title', 'Pipeline de Admisión')

@push('styles')
<style>
/* ── KPI pills ──────────────────────────────────────────────── */
.kpi-pill {
  background: var(--mk-bg);
  border: 1px solid #e8e8e8;
  border-radius: var(--mk-radius);
  padding: 18px 22px;
  display: flex;
  flex-direction: column;
  gap: 3px;
}
.kpi-pill .kp-num {
  font-size: 32px;
  font-weight: 800;
  line-height: 1;
  color: var(--mk-text);
}
.kpi-pill .kp-label {
  font-size: 11px;
  font-weight: 600;
  color: var(--mk-text-secondary);
  letter-spacing: .4px;
}
.kpi-pill .kp-icon {
  font-size: 22px;
  margin-bottom: 6px;
  opacity: .22;
}

/* ── Funnel rows ────────────────────────────────────────────── */
.funnel-row {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 0;
  border-bottom: 1px solid #f2f2f2;
  text-decoration: none;
  transition: background .15s;
  border-radius: 6px;
  padding-left: 8px;
  padding-right: 8px;
  margin: 0 -8px;
}
.funnel-row:last-child { border-bottom: none; }
.funnel-row:hover { background: #f7f7fb; }
.funnel-bar-wrap {
  flex: 1;
  background: #f0f0f0;
  border-radius: 20px;
  height: 11px;
  overflow: hidden;
  min-width: 80px;
}
.funnel-bar-fill {
  height: 100%;
  border-radius: 20px;
  transition: width .5s ease;
}
.conv-badge {
  display: inline-flex;
  align-items: center;
  font-size: 11px;
  font-weight: 700;
  min-width: 46px;
  justify-content: flex-end;
  color: var(--mk-text-secondary);
}
.conv-badge.low { color: #dc3545; }
.conv-badge.mid { color: #d97706; }
.conv-badge.high { color: #15803d; }

/* ── Urgent table ───────────────────────────────────────────── */
.urgent-table th {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .4px;
  text-transform: uppercase;
  color: var(--mk-text-light);
  padding: 8px 12px;
  border-bottom: 1px solid #eee;
}
.urgent-table td {
  font-size: 13px;
  padding: 8px 12px;
  border-bottom: 1px solid #f5f5f5;
  color: var(--mk-text);
}
.urgent-table tr:last-child td { border-bottom: none; }
.dias-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
}

/* ── Monthly bar chart ──────────────────────────────────────── */
.mes-row {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 0;
  border-bottom: 1px solid #f2f2f2;
}
.mes-row:last-child { border-bottom: none; }

/* ── Filter strip ───────────────────────────────────────────── */
.filter-strip {
  display: flex;
  align-items: flex-end;
  flex-wrap: wrap;
  gap: 12px;
  background: var(--mk-bg);
  border: 1px solid #e8e8e8;
  border-radius: var(--mk-radius);
  padding: 14px 18px;
  margin-bottom: 20px;
}
.filter-strip label {
  font-size: 11px;
  font-weight: 700;
  color: var(--mk-text-secondary);
  letter-spacing: .4px;
  display: block;
  margin-bottom: 4px;
}
.filter-strip input[type=date] {
  font-size: 13px;
  padding: 5px 10px;
  border: 1px solid #d0d0d0;
  border-radius: 6px;
  color: var(--mk-text);
  background: #fff;
}
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">Pipeline de admisión</li>
        </ol>
      </nav>
      <h1>Pipeline de admisión</h1>
    </div>
    <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-list me-1"></i>Ver registros
    </a>
  </div>
</div>

{{-- Filtro de fechas --}}
<form method="GET" action="{{ route('ADS.Estadisticas.index') }}" class="filter-strip">
  <div>
    <label>Desde</label>
    <input type="date" name="fecha_desde" value="{{ $fechaDesde }}" max="{{ now()->toDateString() }}">
  </div>
  <div>
    <label>Hasta</label>
    <input type="date" name="fecha_hasta" value="{{ $fechaHasta }}" max="{{ now()->toDateString() }}">
  </div>
  <button type="submit" class="btn btn-primary btn-sm" style="padding:5px 18px;font-size:13px;">
    <i class="fas fa-filter me-1"></i>Filtrar
  </button>
  @if($fechaDesde || $fechaHasta)
  <a href="{{ route('ADS.Estadisticas.index') }}" class="btn btn-outline-mk btn-sm" style="padding:5px 14px;font-size:13px;">
    <i class="fas fa-times me-1"></i>Limpiar
  </a>
  @endif
  @if($errorFecha)
  <span style="font-size:12px;color:#dc3545;font-weight:600;">
    <i class="fas fa-exclamation-circle me-1"></i>{{ $errorFecha }}
  </span>
  @endif
</form>

{{-- KPI pills --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;margin-bottom:22px;">

  <div class="kpi-pill">
    <div class="kp-icon"><i class="fas fa-user-clock" style="color:var(--mk-primary);"></i></div>
    <div class="kp-num">{{ $totalActivos }}</div>
    <div class="kp-label">Prospectos activos</div>
  </div>

  <div class="kpi-pill">
    <div class="kp-icon"><i class="fas fa-check-circle" style="color:#15803d;"></i></div>
    <div class="kp-num" style="color:#15803d;">{{ $ingresadosEsteMes }}</div>
    <div class="kp-label">Ingresados este mes</div>
  </div>

  <div class="kpi-pill">
    <div class="kp-icon"><i class="fas fa-percent" style="color:#d97706;"></i></div>
    <div class="kp-num" style="color:#d97706;">{{ $tasaConversionGlobal }}%</div>
    <div class="kp-label">Conversión global</div>
  </div>

  <div class="kpi-pill">
    <div class="kp-icon"><i class="fas fa-hourglass-half" style="color:#7c3aed;"></i></div>
    @if($tiempoPromedioCiclo !== null)
      <div class="kp-num" style="color:#7c3aed;">{{ $tiempoPromedioCiclo }}<span style="font-size:16px;font-weight:600;"> días</span></div>
    @else
      <div class="kp-num" style="color:#7c3aed;font-size:22px;">—</div>
    @endif
    <div class="kp-label">Tiempo promedio ciclo</div>
  </div>

</div>

{{-- Main grid: funnel + monthly chart --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;margin-bottom:22px;">

  {{-- Funnel --}}
  <div class="content-card animate-in">
    <div class="card-header-custom">
      <h5><i class="fas fa-filter me-2" style="color:var(--mk-primary);"></i>Embudo de admisión</h5>
      <span style="font-size:11px;color:var(--mk-text-light);">Click en etapa → ver prospectos</span>
    </div>
    <div class="card-body">
      @php
        $etapaColors = [
          1 => '#6c757d', 2 => '#0d6efd', 3 => '#0891b2',
          4 => '#7c3aed', 5 => '#d97706', 6 => '#b45309', 7 => '#059669',
        ];
        $base = max(1, $porEtapa->get(1, 0) ?: $porEtapa->max() ?: 1);
      @endphp

      @foreach($etapasConfig as $num => $label)
        @php
          $count = $porEtapa->get($num, 0);
          $pct   = round(($count / $base) * 100);
          $color = $etapaColors[$num];
          $tasa  = $num > 1 ? ($tasasConversion[$num - 1] ?? null) : null;
          if ($tasa !== null) {
            $tasaClass = $tasa >= 75 ? 'high' : ($tasa >= 50 ? 'mid' : 'low');
          }
        @endphp
        <a href="{{ route('ADS.Admisiones.index', ['etapa' => $num]) }}" class="funnel-row">
          <div style="min-width:22px;text-align:center;">
            <span style="font-size:11px;font-weight:800;color:{{ $color }};">{{ $num }}</span>
          </div>
          <div style="flex:0 0 170px;font-size:12px;font-weight:600;color:var(--mk-text);">
            {{ $label }}
          </div>
          <div class="funnel-bar-wrap">
            <div class="funnel-bar-fill" style="width:{{ $pct }}%;background:{{ $color }};"></div>
          </div>
          <div style="min-width:30px;text-align:right;font-size:13px;font-weight:800;color:{{ $color }};">
            {{ $count }}
          </div>
          <div class="conv-badge {{ $tasa !== null ? $tasaClass : '' }}" style="min-width:52px;">
            @if($tasa !== null)
              ↓ {{ $tasa }}%
            @else
              <span style="color:#ccc;">—</span>
            @endif
          </div>
        </a>
      @endforeach

      {{-- Redireccionados --}}
      <a href="{{ route('ADS.Admisiones.index', ['etapa' => 'redireccionado']) }}" class="funnel-row">
        <div style="min-width:22px;text-align:center;">
          <i class="fas fa-arrow-right" style="font-size:10px;color:#dc3545;"></i>
        </div>
        <div style="flex:0 0 170px;font-size:12px;font-weight:600;color:#dc3545;">
          Redireccionados
        </div>
        <div class="funnel-bar-wrap">
          <div class="funnel-bar-fill"
               style="width:{{ round(($redireccionados / $base) * 100) }}%;background:#dc3545;"></div>
        </div>
        <div style="min-width:30px;text-align:right;font-size:13px;font-weight:800;color:#dc3545;">
          {{ $redireccionados }}
        </div>
        <div class="conv-badge" style="min-width:52px;"><span style="color:#ccc;">—</span></div>
      </a>

    </div>
  </div>

  {{-- Monthly admissions --}}
  <div class="content-card animate-in">
    <div class="card-header-custom">
      <h5><i class="fas fa-calendar-alt me-2" style="color:var(--mk-primary);"></i>Admitidos por mes</h5>
    </div>
    <div class="card-body">
      @if($conversionMensual->isEmpty())
        <div style="text-align:center;padding:28px;color:var(--mk-text-light);font-size:13px;">
          <i class="fas fa-chart-line fa-2x mb-2" style="opacity:.3;display:block;"></i>
          Sin datos de los últimos 6 meses
        </div>
      @else
        @php $maxAdm = max(1, $conversionMensual->max('admitidos')); @endphp
        @foreach($conversionMensual as $mes)
        <div class="mes-row">
          <div style="min-width:66px;font-size:11px;font-weight:600;color:var(--mk-text-secondary);">
            {{ \Carbon\Carbon::createFromFormat('Y-m', $mes->mes)->locale('es')->format('M Y') }}
          </div>
          <div class="funnel-bar-wrap">
            <div class="funnel-bar-fill"
                 style="width:{{ round(($mes->admitidos / $maxAdm) * 100) }}%;background:#15803d;"></div>
          </div>
          <div style="min-width:24px;text-align:right;font-size:13px;font-weight:800;color:#15803d;">
            {{ $mes->admitidos }}
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>

</div>

{{-- Atención urgente: top 5 prospectos con más días sin avanzar --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5>
      <i class="fas fa-bell me-2" style="color:#dc3545;"></i>
      Atención urgente
      @if($atencionUrgente->isNotEmpty())
        <span style="background:rgba(220,53,69,.1);color:#dc3545;border:1px solid rgba(220,53,69,.3);
                     border-radius:20px;padding:1px 10px;font-size:12px;font-weight:700;margin-left:6px;">
          Top {{ $atencionUrgente->count() }}
        </span>
      @endif
    </h5>
    <span style="font-size:11px;color:var(--mk-text-light);">Prospectos con más tiempo sin avanzar de etapa</span>
  </div>
  <div class="card-body p-0">
    @if($atencionUrgente->isEmpty())
      <div style="text-align:center;padding:28px;color:var(--mk-text-light);font-size:13px;">
        <i class="fas fa-check-circle fa-2x mb-2" style="color:#15803d;opacity:.5;display:block;"></i>
        Sin prospectos activos en proceso.
      </div>
    @else
      @php
        $etapaColors = [
          1 => '#6c757d', 2 => '#0d6efd', 3 => '#0891b2',
          4 => '#7c3aed', 5 => '#d97706', 6 => '#b45309', 7 => '#059669',
        ];
        $etapasConfig2 = [
          1 => 'Solicitar información', 2 => 'Cita de primera vez',
          3 => 'Valoración médica', 4 => 'Estudio socioeconómico',
          5 => 'Laboratoriales', 6 => 'Cita de ingreso', 7 => 'Firma de documentos',
        ];
      @endphp
      <table class="urgent-table w-100">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Prospecto</th>
            <th>Etapa actual</th>
            <th>Días en etapa</th>
            <th style="text-align:right;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($atencionUrgente as $asp)
          @php
            $ref = $asp->etapa_actualizado_en ?? $asp->fecha_registro;
            $dias = $ref ? (int) \Carbon\Carbon::parse($ref)->diffInDays(now()) : 0;
            $dColor = $dias > 60 ? '#dc3545' : ($dias > 30 ? '#d97706' : '#6c757d');
            $eColor = $etapaColors[$asp->etapa] ?? '#6c757d';
          @endphp
          <tr>
            <td style="font-weight:700;color:var(--mk-primary);">{{ $asp->folio }}</td>
            <td>{{ $asp->nombre ?: '—' }}</td>
            <td>
              <span style="font-size:12px;font-weight:600;color:{{ $eColor }};">
                {{ $asp->etapa }}. {{ $etapasConfig2[$asp->etapa] ?? '—' }}
              </span>
            </td>
            <td>
              <span class="dias-badge"
                    style="background:{{ $dColor }}18;color:{{ $dColor }};border:1px solid {{ $dColor }}30;">
                <i class="fas fa-clock"></i>
                {{ $dias }} días
              </span>
            </td>
            <td style="text-align:right;">
              <a href="{{ route('ADS.Admisiones.show', $asp->id_llamada) }}"
                 style="font-size:12px;font-weight:600;color:var(--mk-primary);text-decoration:none;">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>

@endsection
