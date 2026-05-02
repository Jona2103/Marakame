@extends('layouts.clinical')
@section('title', 'Estadísticas de Admisiones')
@section('page-title', 'Estadísticas de Admisiones')

@push('styles')
<style>
.stat-card {
  background: var(--mk-bg);
  border: 1px solid #e8e8e8;
  border-radius: var(--mk-radius);
  padding: 20px 24px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.stat-card .sc-num {
  font-size: 36px;
  font-weight: 800;
  line-height: 1;
  color: var(--mk-text);
}
.stat-card .sc-label {
  font-size: 12px;
  font-weight: 600;
  color: var(--mk-text-secondary);
  text-transform: uppercase;
  letter-spacing: .5px;
}
.stat-card .sc-icon {
  font-size: 28px;
  margin-bottom: 8px;
  opacity: .25;
}
.etapa-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 0;
  border-bottom: 1px solid #f2f2f2;
}
.etapa-row:last-child { border-bottom: none; }
.etapa-bar-wrap {
  flex: 1;
  background: #f0f0f0;
  border-radius: 20px;
  height: 10px;
  overflow: hidden;
}
.etapa-bar-fill {
  height: 100%;
  border-radius: 20px;
  transition: width .4s ease;
}
.stall-table th {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .5px;
  text-transform: uppercase;
  color: var(--mk-text-light);
  padding: 8px 12px;
  border-bottom: 1px solid #eee;
}
.stall-table td {
  font-size: 13px;
  padding: 8px 12px;
  border-bottom: 1px solid #f5f5f5;
  color: var(--mk-text);
}
.stall-table tr:last-child td { border-bottom: none; }
.dias-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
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
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Ingresos y Egresos</a></li>
          <li class="breadcrumb-item active">Estadísticas</li>
        </ol>
      </nav>
      <h1>Estadísticas de seguimiento</h1>
    </div>
    <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-arrow-left me-1"></i>Regresar
    </a>
  </div>
</div>

{{-- KPI Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;margin-bottom:24px;">
  <div class="stat-card">
    <div class="sc-icon"><i class="fas fa-users" style="color:var(--mk-primary);"></i></div>
    <div class="sc-num">{{ $total }}</div>
    <div class="sc-label">Aspirantes totales</div>
  </div>
  <div class="stat-card">
    <div class="sc-icon"><i class="fas fa-spinner" style="color:#0d6efd;"></i></div>
    <div class="sc-num" style="color:#0d6efd;">{{ $enProceso }}</div>
    <div class="sc-label">En proceso</div>
  </div>
  <div class="stat-card">
    <div class="sc-icon"><i class="fas fa-check-circle" style="color:#15803d;"></i></div>
    <div class="sc-num" style="color:#15803d;">{{ $admitidos }}</div>
    <div class="sc-label">Admitidos</div>
  </div>
  <div class="stat-card">
    <div class="sc-icon"><i class="fas fa-arrow-right" style="color:#dc3545;"></i></div>
    <div class="sc-num" style="color:#dc3545;">{{ $redireccionados }}</div>
    <div class="sc-label">Redireccionados</div>
  </div>
  <div class="stat-card">
    @php
      $tasaAdmision = $total > 0 ? round(($admitidos / $total) * 100, 1) : 0;
    @endphp
    <div class="sc-icon"><i class="fas fa-percent" style="color:#d97706;"></i></div>
    <div class="sc-num" style="color:#d97706;">{{ $tasaAdmision }}%</div>
    <div class="sc-label">Tasa de conversión</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">

  {{-- Distribución por etapa --}}
  <div class="content-card animate-in">
    <div class="card-header-custom">
      <h5><i class="fas fa-chart-bar me-2" style="color:var(--mk-primary);"></i>Aspirantes por etapa</h5>
    </div>
    <div class="card-body">
      @php
        $etapaColors = [
          1 => '#6c757d', 2 => '#0d6efd', 3 => '#0891b2',
          4 => '#7c3aed', 5 => '#d97706', 6 => '#b45309',
          7 => '#059669', 8 => '#15803d',
        ];
        $maxEnEtapa = max(1, $porEtapa->max());
      @endphp
      @foreach($etapasConfig as $num => $label)
      @php $count = $porEtapa->get($num, 0); @endphp
      <div class="etapa-row">
        <div style="min-width:24px;text-align:center;">
          <span style="font-size:11px;font-weight:800;color:{{ $etapaColors[$num] }};">{{ $num }}</span>
        </div>
        <div style="flex:1;font-size:12px;font-weight:600;color:var(--mk-text);min-width:150px;">
          {{ $label }}
        </div>
        <div class="etapa-bar-wrap" style="max-width:120px;">
          <div class="etapa-bar-fill"
               style="width:{{ $maxEnEtapa > 0 ? round(($count / $maxEnEtapa) * 100) : 0 }}%;
                      background:{{ $etapaColors[$num] }};"></div>
        </div>
        <div style="min-width:28px;text-align:right;font-size:13px;font-weight:800;color:{{ $etapaColors[$num] }};">
          {{ $count }}
        </div>
      </div>
      @endforeach
      {{-- Redireccionados --}}
      <div class="etapa-row">
        <div style="min-width:24px;text-align:center;">
          <i class="fas fa-arrow-right" style="font-size:11px;color:#dc3545;"></i>
        </div>
        <div style="flex:1;font-size:12px;font-weight:600;color:#dc3545;min-width:150px;">
          Redireccionados
        </div>
        <div class="etapa-bar-wrap" style="max-width:120px;">
          <div class="etapa-bar-fill"
               style="width:{{ $maxEnEtapa > 0 ? round(($redireccionados / $maxEnEtapa) * 100) : 0 }}%;
                      background:#dc3545;"></div>
        </div>
        <div style="min-width:28px;text-align:right;font-size:13px;font-weight:800;color:#dc3545;">
          {{ $redireccionados }}
        </div>
      </div>
    </div>
  </div>

  {{-- Admisiones por mes (últimos 6 meses) --}}
  <div class="content-card animate-in">
    <div class="card-header-custom">
      <h5><i class="fas fa-calendar-alt me-2" style="color:var(--mk-primary);"></i>Admitidos por mes</h5>
    </div>
    <div class="card-body">
      @if($conversionMensual->isEmpty())
        <div style="text-align:center;padding:32px;color:var(--mk-text-light);font-size:13px;">
          <i class="fas fa-chart-line fa-2x mb-2" style="opacity:.3;display:block;"></i>
          Sin datos de los últimos 6 meses
        </div>
      @else
        @php $maxAdmitidos = max(1, $conversionMensual->max('admitidos')); @endphp
        @foreach($conversionMensual as $mes)
        <div class="etapa-row">
          <div style="min-width:70px;font-size:12px;font-weight:600;color:var(--mk-text-secondary);">
            {{ \Carbon\Carbon::createFromFormat('Y-m', $mes->mes)->locale('es')->format('M Y') }}
          </div>
          <div class="etapa-bar-wrap">
            <div class="etapa-bar-fill"
                 style="width:{{ round(($mes->admitidos / $maxAdmitidos) * 100) }}%;background:#15803d;"></div>
          </div>
          <div style="min-width:28px;text-align:right;font-size:13px;font-weight:800;color:#15803d;">
            {{ $mes->admitidos }}
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>

</div>

{{-- Aspirantes estancados --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5>
      <i class="fas fa-hourglass-half me-2" style="color:#d97706;"></i>
      Aspirantes sin avance en más de 30 días
      @if($estancados->isNotEmpty())
        <span style="background:rgba(217,119,6,.12);color:#d97706;border:1px solid #d97706;
                     border-radius:20px;padding:1px 10px;font-size:12px;font-weight:700;margin-left:8px;">
          {{ $estancados->count() }}
        </span>
      @endif
    </h5>
  </div>
  <div class="card-body p-0">
    @if($estancados->isEmpty())
      <div style="text-align:center;padding:32px;color:var(--mk-text-light);font-size:13px;">
        <i class="fas fa-check-circle fa-2x mb-2" style="color:#15803d;opacity:.5;display:block;"></i>
        Ningún aspirante estancado. ¡Buen trabajo!
      </div>
    @else
      <table class="stall-table w-100">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Aspirante</th>
            <th>Etapa actual</th>
            <th>Días sin avance</th>
            <th style="text-align:right;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($estancados as $asp)
          @php
            $diasSinAvance = $asp->etapa_actualizado_en
              ? (int) \Carbon\Carbon::parse($asp->etapa_actualizado_en)->diffInDays(now())
              : (int) \Carbon\Carbon::parse($asp->fecha_registro)->diffInDays(now());

            $dColor = $diasSinAvance > 60 ? '#dc3545' : ($diasSinAvance > 30 ? '#d97706' : '#6c757d');
          @endphp
          <tr>
            <td style="font-weight:700;color:var(--mk-primary);">{{ $asp->folio }}</td>
            <td>{{ $asp->nombre }}</td>
            <td>
              <span style="font-size:12px;font-weight:600;
                           color:{{ $etapaColors[$asp->etapa] ?? '#6c757d' }};">
                {{ $asp->etapa }}. {{ $etapasConfig[$asp->etapa] ?? '—' }}
              </span>
            </td>
            <td>
              <span class="dias-badge"
                    style="background:{{ $dColor }}18;color:{{ $dColor }};border:1px solid {{ $dColor }}30;">
                <i class="fas fa-clock"></i>
                {{ $diasSinAvance }} días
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
