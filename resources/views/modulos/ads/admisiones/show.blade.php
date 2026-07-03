@extends('layouts.clinical')
@section('title', 'Detalle de Llamada')
@section('page-title', 'Registro de Llamada')

@push('styles')
<style>
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px);
  margin: 0 -24px 20px;
}
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}
.llamada-hero {
  background: linear-gradient(135deg, var(--mk-primary) 0%, var(--mk-primary-dark) 100%);
  border-radius: var(--mk-radius); padding: 22px 28px;
  color: #fff; margin-bottom: 20px; position: relative; overflow: hidden;
}
.llamada-hero::before {
  content: ''; position: absolute; top: -30px; right: -30px;
  width: 160px; height: 160px; border-radius: 50%;
  background: rgba(255,255,255,.06);
}
.llamada-hero::after {
  content: ''; position: absolute; bottom: -50px; right: 60px;
  width: 100px; height: 100px; border-radius: 50%;
  background: rgba(196,168,130,.15);
}
.llamada-hero .hero-folio  { font-size: 12px; opacity: .7; letter-spacing: 0.2px; }
.llamada-hero .hero-name   { font-size: 22px; font-weight: 800; margin: 4px 0 2px; line-height: 1.2; }
.llamada-hero .hero-meta   { font-size: 13px; opacity: .8; }
.hero-badge {
  display: inline-flex; align-items: center;
  padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
  background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
  letter-spacing: 0.2px;
}
.section-num {
  display: inline-flex; align-items: center; justify-content: center;
  width: 22px; height: 22px; border-radius: 50%;
  background: var(--mk-primary); color: #fff; font-size: 11px; font-weight: 800;
  margin-right: 8px; flex-shrink: 0;
}
.data-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px 20px; }
.data-grid.dg-wide { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
.dg-label { font-size: 10px; font-weight: 700; letter-spacing: 0.2px; color: var(--mk-text-light); margin-bottom: 3px; }
.dg-value { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.dg-value.dg-muted { font-weight: 400; color: var(--mk-text-secondary); }
.tag-pill {
  display: inline-flex; align-items: center;
  background: rgba(139,26,43,.07); border: 1px solid rgba(139,26,43,.18);
  color: var(--mk-primary); border-radius: 20px;
  padding: 3px 10px; font-size: 11px; font-weight: 600; margin: 2px;
}
.tag-pill.tp-neutral {
  background: rgba(196,168,130,.12); border-color: rgba(196,168,130,.3); color: #7a6040;
}
.bool-yes { background: rgba(62,142,94,.1); color: var(--mk-success); border: 1px solid rgba(62,142,94,.2); border-radius: 20px; padding: 2px 10px; font-size: 12px; font-weight: 600; display: inline-block; }
.bool-no  { background: rgba(108,117,125,.1); color: #6c757d; border: 1px solid rgba(108,117,125,.2); border-radius: 20px; padding: 2px 10px; font-size: 12px; font-weight: 600; display: inline-block; }
.bool-nd  { background: var(--mk-bg); color: var(--mk-text-light); border: 1px solid #dee2e6; border-radius: 20px; padding: 2px 10px; font-size: 12px; display: inline-block; }
.socio-ok-card .card-header-custom { background: rgba(62,142,94,.07); border-bottom-color: rgba(62,142,94,.15); }
.socio-ok-card .card-header-custom h5 { color: var(--mk-success); }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div class="wx-stripe"></div>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Ingresos y Egresos</a></li>
          <li class="breadcrumb-item active">{{ $llamada->folio ?? '--' }}</li>
        </ol>
      </nav>
      <h1>Registro de Llamada <span class="wx-diamond" aria-hidden="true"></span></h1>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      @canWrite
      <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}" class="btn btn-outline-mk">
        <i class="fas fa-pen me-1"></i>Editar
      </a>
      @endcanWrite
      <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}" class="btn btn-outline-mk" target="_blank">
        <i class="fas fa-file-pdf me-1"></i>PDF Llamada
      </a>
      @if($socioeconomico)
        @canWrite
        <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $llamada->id_llamada) }}" class="btn btn-outline-mk">
          <i class="fas fa-clipboard-check me-1"></i>Editar Socioec.
        </a>
        @endcanWrite
        <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}" class="btn btn-outline-mk" target="_blank">
          <i class="fas fa-file-invoice me-1"></i>PDF Socioec.
        </a>
      @elseif($aspirante && !empty($aspirante->redireccionado))
        {{-- Redireccionado: no aplica --}}
      @elseif($aspirante && $aspirante->etapa >= 4)
        @canWrite
        <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}" class="btn btn-primary-mk">
          <i class="fas fa-clipboard-list me-1"></i>Crear Socioec.
        </a>
        @endcanWrite
      @endif
      @canWrite
      @if($aspirante && !empty($aspirante->etapa) && $aspirante->etapa >= 2 && empty($aspirante->redireccionado))
        <a href="{{ route('MED.ValoracionMedica.create', ['aspirante_id' => $aspirante->id_aspirante]) }}"
           class="btn btn-outline-mk" style="border-color:#0891b2;color:#0891b2;">
          <i class="fas fa-stethoscope me-1"></i>Nueva Valoración Médica
        </a>
      @endif
      @endcanWrite
      @if($aspirante && $socioeconomico && empty($aspirante->redireccionado))
        @if($pacienteRegistrado)
          <a href="{{ route('ADS.Pacientes.show', $pacienteRegistrado) }}"
             class="btn btn-outline-mk" style="border-color:#15803d;color:#15803d;">
            <i class="fas fa-user-check me-1"></i>Ver Paciente
          </a>
          @canWrite
          <a href="{{ route('ADM.Recibos.create', ['patient_id' => $pacienteRegistrado->id]) }}"
             class="btn btn-outline-mk" style="border-color:#7c3aed;color:#7c3aed;">
            <i class="fas fa-file-invoice-dollar me-1"></i>Crear Recibo
          </a>
          @endcanWrite
        @else
          @canWrite
          <a href="{{ route('ADS.Pacientes.create', ['aspirante_id' => $aspirante->id_aspirante]) }}"
             class="btn btn-primary-mk" style="background:#15803d;border-color:#15803d;">
            <i class="fas fa-user-plus me-1"></i>Convertir a Paciente
          </a>
          @endcanWrite
        @endif
      @endif
      <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Regresar
      </a>
    </div>
  </div>
</div>

{{-- Hero banner --}}
<div class="llamada-hero animate-in">
  <div class="hero-folio">Registro de llamada</div>
  <div class="hero-name">{{ $personaAspirante->nombre ?? '--' }}</div>
  <div class="hero-meta d-flex flex-wrap gap-3 mt-1">
    <span><i class="fas fa-hashtag me-1" style="opacity:.6;"></i>{{ $llamada->folio ?? '--' }}</span>
    @if($llamada->fecha)
      <span><i class="fas fa-calendar me-1" style="opacity:.6;"></i>{{ \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y') }}</span>
    @endif
    @if($llamada->quien_atendio)
      <span><i class="fas fa-user me-1" style="opacity:.6;"></i>Atendió: {{ $llamada->quien_atendio }}</span>
    @endif
  </div>
  <div class="mt-2">
    @php $st = strtolower($llamada->status ?? ''); @endphp
    @if($st === 'cerrado')
      <span class="hero-badge">Cerrado</span>
    @elseif(in_array($st, ['activo', '']))
      <span class="hero-badge" style="background:rgba(62,142,94,.25);border-color:rgba(62,142,94,.4);">Activo</span>
    @else
      <span class="hero-badge">{{ ucfirst($llamada->status) }}</span>
    @endif
    @if($socioeconomico)
      <span class="hero-badge ms-2" style="background:rgba(13,110,253,.2);border-color:rgba(13,110,253,.35);">
        <i class="fas fa-check me-1"></i>Con Socioec.
      </span>
    @endif
  </div>
</div>

{{-- ── Seguimiento del proceso ── --}}
@if($aspirante)
@php
$etapasShow = [
    1 => ['label' => 'Solicitar información',  'icon' => 'fa-phone',           'color' => '#6c757d'],
    2 => ['label' => 'Cita de primera vez',    'icon' => 'fa-stethoscope',     'color' => '#0d6efd'],
    3 => ['label' => 'Valoración médica',      'icon' => 'fa-user-md',         'color' => '#0891b2'],
    4 => ['label' => 'Estudio socioeconómico', 'icon' => 'fa-file-alt',        'color' => '#7c3aed'],
    5 => ['label' => 'Laboratoriales',         'icon' => 'fa-flask',           'color' => '#d97706'],
    6 => ['label' => 'Cita de ingreso',        'icon' => 'fa-hospital',        'color' => '#059669'],
    7 => ['label' => 'Firma de documentos',    'icon' => 'fa-signature',       'color' => '#15803d'],
];
$etapaActual    = (int) ($aspirante->etapa ?? 1);
$esRedireccionado = !empty($aspirante->redireccionado);
$puedeAvanzar   = !$esRedireccionado && $etapaActual < 7;
$puedeRedireccionar = !$esRedireccionado;
@endphp

<div class="content-card mb-3 animate-in">
  <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h5 style="margin:0;"><i class="fas fa-route me-2" style="color:var(--mk-primary);"></i>Seguimiento del proceso</h5>
    @if($esRedireccionado)
      <span style="background:rgba(220,53,69,.12);color:#dc3545;border:1px solid #dc354530;
                   border-radius:20px;padding:4px 14px;font-size:12px;font-weight:700;">
        <i class="fas fa-arrow-right me-1"></i>Redireccionado a otra institución
      </span>
    @elseif($etapaActual === 7)
      <span style="background:rgba(21,128,61,.12);color:#15803d;border:1px solid #15803d30;
                   border-radius:20px;padding:4px 14px;font-size:12px;font-weight:700;">
        <i class="fas fa-check-circle me-1"></i>Proceso completado
      </span>
    @endif
  </div>
  <div class="card-body">

    {{-- Pipeline visual --}}
    <div style="display:flex;gap:0;overflow-x:auto;padding-bottom:6px;">
      @foreach($etapasShow as $num => $e)
      @php
        $isDone    = $num < $etapaActual && !$esRedireccionado;
        $isCurrent = $num === $etapaActual && !$esRedireccionado;
        $isPending = $num > $etapaActual || $esRedireccionado;
      @endphp
      <div style="flex:1;min-width:80px;text-align:center;position:relative;">
        {{-- Connector line left --}}
        @if($num > 1)
        <div style="position:absolute;top:18px;left:0;width:50%;height:2px;
                    background:{{ $isDone || $isCurrent ? $e['color'] : '#dee2e6' }};"></div>
        @endif
        {{-- Connector line right --}}
        @if($num < 7)
        <div style="position:absolute;top:18px;right:0;width:50%;height:2px;
                    background:{{ $isDone ? $etapasShow[$num+1]['color'] ?? '#dee2e6' : '#dee2e6' }};"></div>
        @endif

        {{-- Circle --}}
        <div style="width:36px;height:36px;border-radius:50%;margin:0 auto;
                    display:flex;align-items:center;justify-content:center;
                    position:relative;z-index:1;font-size:13px;
                    @if($isDone) background:{{ $e['color'] }};color:#fff;
                    @elseif($isCurrent) background:#fff;color:{{ $e['color'] }};border:2px solid {{ $e['color'] }};box-shadow:0 0 0 3px {{ $e['color'] }}22;
                    @else background:#f0f0f0;color:#aaa;border:1px solid #dee2e6;
                    @endif">
          @if($isDone)
            <i class="fas fa-check"></i>
          @else
            <i class="fas {{ $e['icon'] }}"></i>
          @endif
        </div>

        {{-- Label --}}
        <div style="margin-top:6px;font-size:10px;font-weight:{{ $isCurrent ? 700 : 500 }};
                    color:{{ $isCurrent ? $e['color'] : ($isDone ? '#555' : '#aaa') }};
                    line-height:1.2;padding:0 4px;">
          <span>{{ $num }}</span>. {{ $e['label'] }}
        </div>

        {{-- Indicador de cita agendada en etapa 2 --}}
        @if($num === 2 && $isCurrent && isset($avisoActual) && $avisoActual->status === 'pendiente' && $avisoActual->fecha_hora_cita)
          @php $fhcShow = \Carbon\Carbon::parse($avisoActual->fecha_hora_cita); @endphp
          <div style="margin-top:4px;font-size:9px;font-weight:700;color:#0d6efd;
                      background:#0d6efd10;border:1px solid #0d6efd30;border-radius:10px;
                      padding:1px 6px;display:inline-block;">
            <i class="fas fa-calendar-alt"></i> {{ $fhcShow->format('d/m H:i') }}
          </div>
        @endif

        {{-- Indicador de aviso médico en etapa 3 --}}
        @if($num === 3 && $isCurrent && isset($avisoActual))
          @php $avisoStatus = $avisoActual->status ?? null; @endphp
          @if($avisoStatus === 'pendiente')
            <div style="margin-top:4px;font-size:9px;font-weight:700;color:#d97706;
                        background:#fef3c710;border:1px solid #d9780630;border-radius:10px;
                        padding:1px 6px;display:inline-block;">
              <i class="fas fa-clock"></i> Cita agendada
            </div>
          @elseif($avisoStatus === 'en_espera')
            <div style="margin-top:4px;font-size:9px;font-weight:700;color:#0d6efd;
                        background:#0d6efd10;border:1px solid #0d6efd30;border-radius:10px;
                        padding:1px 6px;display:inline-block;">
              <i class="fas fa-user-clock"></i> Esperando al médico
            </div>
          @elseif($avisoStatus === 'rechazado')
            <div style="margin-top:4px;font-size:9px;font-weight:700;color:#dc3545;
                        background:#dc354510;border:1px solid #dc354530;border-radius:10px;
                        padding:1px 6px;display:inline-block;">
              <i class="fas fa-times-circle"></i> No apto por ahora
            </div>
          @elseif($avisoStatus === 'aprobado')
            <div style="margin-top:4px;font-size:9px;font-weight:700;color:#15803d;
                        background:#15803d10;border:1px solid #15803d30;border-radius:10px;
                        padding:1px 6px;display:inline-block;">
              <i class="fas fa-check-circle"></i> Aprobado por médico
            </div>
          @endif
        @endif
      </div>
      @endforeach
    </div>

    {{-- Acciones de avance / redirección --}}
    @canmodule('admissions', 'full')
    <div class="d-flex gap-2 flex-wrap mt-3" style="border-top:1px solid #f0f0f0;padding-top:14px;">
      @if($puedeAvanzar)
      <div x-data="{ open: false, confirmado: false }" style="position:relative;">
        <button @click="open = !open; confirmado = false" class="btn btn-primary-mk" style="font-size:13px;">
          <i class="fas fa-arrow-right me-1"></i>
          Confirmar etapa {{ $etapaActual }} y avanzar a {{ $etapasShow[$etapaActual + 1]['label'] ?? '' }}
        </button>
        <div x-show="open" x-cloak
             style="position:absolute;left:0;top:calc(100% + 6px);z-index:100;
                    background:#fff;border:1px solid #dee2e6;border-radius:10px;
                    box-shadow:0 4px 16px rgba(0,0,0,.12);padding:16px;min-width:340px;">
          <form method="POST" action="{{ route('ADS.Admisiones.avanzarEtapa', $llamada->id_llamada) }}">
            @csrf
            <div style="font-size:13px;font-weight:600;margin-bottom:10px;color:var(--mk-text);">
              Confirmar avance a: <strong>{{ $etapasShow[$etapaActual + 1]['label'] ?? '' }}</strong>
            </div>
            <textarea name="notas" rows="2" class="form-control"
                      style="font-size:12px;margin-bottom:10px;"
                      placeholder="Notas opcionales (observaciones, resultado de revisión…)"></textarea>
            <div class="form-check mb-3 text-start">
              <input class="form-check-input" type="checkbox" id="confirmAvanzar" x-model="confirmado" style="cursor:pointer;">
              <label class="form-check-label text-muted" for="confirmAvanzar" style="font-size:11px;cursor:pointer;user-select:none;">
                Confirmo que se han cumplido todos los requisitos de la etapa actual.
              </label>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary-mk" style="font-size:12px;" :disabled="!confirmado">
                <i class="fas fa-check me-1"></i>Confirmar
              </button>
              <button type="button" @click="open = false; confirmado = false" class="btn btn-outline-secondary" style="font-size:12px;">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
      @endif

      {{-- Botón renotificar médico cuando etapa 3 y aviso rechazado (pendiente B) --}}
      @if($etapaActual === 3 && !$esRedireccionado && isset($avisoActual) && $avisoActual->status === 'rechazado')
      <form method="POST" action="{{ route('ADS.Admisiones.renotificarMedico', $llamada->id_llamada) }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary" style="font-size:13px;color:#d97706;border-color:#d9780660;">
          <i class="fas fa-bell me-1"></i>Volver a notificar al área médica
        </button>
      </form>
      @endif

      @if($puedeRedireccionar)
      @canWrite
      <div x-data="{ open: false, confirmado: false }" style="position:relative;">
        <button @click="open = !open; confirmado = false"
                class="btn btn-outline-secondary" style="font-size:13px;color:#dc3545;border-color:#dc354560;">
          <i class="fas fa-arrow-right me-1"></i>Redireccionar
        </button>
        <div x-show="open" x-cloak
             style="position:absolute;left:0;top:calc(100% + 6px);z-index:100;
                    background:#fff;border:1px solid #dc354530;border-radius:10px;
                    box-shadow:0 4px 16px rgba(0,0,0,.12);padding:16px;min-width:320px;">
          <form method="POST"
                action="{{ route('ADS.Admisiones.redireccionar', $llamada->id_llamada) }}">
            @csrf
            @method('PATCH')
            <div style="font-size:13px;font-weight:600;margin-bottom:6px;color:#dc3545;">
              <i class="fas fa-exclamation-triangle me-1"></i>Redireccionar a otra institución
            </div>
            <div style="font-size:12px;color:#666;margin-bottom:10px;">
              El aspirante no continúa en el proceso. Esta acción quedará registrada.
            </div>
            <textarea name="notas" rows="2" class="form-control"
                      style="font-size:12px;margin-bottom:10px;"
                      placeholder="Motivo del redireccionamiento…"></textarea>
            <div class="form-check mb-3 text-start">
              <input class="form-check-input" type="checkbox" id="confirmRedir" x-model="confirmado" style="cursor:pointer;">
              <label class="form-check-label text-muted" for="confirmRedir" style="font-size:11px;cursor:pointer;user-select:none;">
                Confirmo que deseo redireccionar este aspirante de forma permanente.
              </label>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-outline-secondary"
                      style="font-size:12px;color:#dc3545;border-color:#dc354560;" :disabled="!confirmado">
                <i class="fas fa-check me-1"></i>Confirmar
              </button>
              <button type="button" @click="open = false; confirmado = false" class="btn btn-outline-secondary" style="font-size:12px;">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
      @endcanWrite
      @endif

      {{-- Botón llegada — etapa ≥ 5 --}}
      @if(!$esRedireccionado && $etapaActual >= 5)
      @php $fechaLlegada = $llamada->fecha_llegada ?? null; @endphp
      @if($fechaLlegada)
        <div style="display:inline-flex;align-items:center;gap:6px;
                    padding:5px 12px;border-radius:8px;font-size:12px;font-weight:600;
                    background:rgba(62,142,94,.08);border:1px solid rgba(62,142,94,.25);
                    color:var(--mk-success);">
          <i class="fas fa-check-circle"></i>
          Llegó a las {{ \Carbon\Carbon::parse($fechaLlegada)->format('H:i') }} — {{ \Carbon\Carbon::parse($fechaLlegada)->format('d/m/Y') }}
        </div>
      @else
        <form method="POST" action="{{ route('ADS.Admisiones.registrarLlegada', $llamada->id_llamada) }}" style="display:inline;">
          @csrf
          @method('PATCH')
          <button type="submit"
                  class="btn btn-primary-mk"
                  style="font-size:13px;background:rgba(62,142,94,.9);border-color:rgba(62,142,94,.9);"
                  onclick="return confirm('¿Confirmar llegada de {{ addslashes($personaAspirante->nombre ?? 'este aspirante') }} al centro?')">
            <i class="fas fa-door-open me-1"></i> Registrar llegada
          </button>
        </form>
      @endif
      @endif
    </div>
    @endcanmodule

    {{-- Citas relacionadas --}}
    @if($citasAspirante->isNotEmpty())
    <div style="margin-top:14px;border-top:1px solid #f0f0f0;padding-top:14px;">
      <div style="font-size:11px;font-weight:700;letter-spacing:0.2px;
                  color:var(--mk-text-light);margin-bottom:8px;">Citas registradas</div>
      <div style="display:flex;flex-direction:column;gap:6px;">
        @foreach($citasAspirante as $cita)
        @php
          $tipos = is_array($cita->tipo) ? $cita->tipo : json_decode($cita->tipo ?? '[]', true);
          $statusMap = [1=>'Agendada',2=>'Terminada',3=>'Cancelada',4=>'Reprogramada',5=>'No asistió'];
          $statusColors = [1=>'#0d6efd',2=>'#15803d',3=>'#dc3545',4=>'#d97706',5=>'#6c757d'];
          $sColor = $statusColors[$cita->status ?? 1] ?? '#6c757d';
          $sLabel = $statusMap[$cita->status ?? 1] ?? '—';
        @endphp
        <div style="display:flex;align-items:center;gap:10px;font-size:12px;
                    padding:6px 10px;background:#fafafa;border-radius:8px;">
          <span style="color:var(--mk-text-light);min-width:80px;">
            {{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y') }}
          </span>
          <span style="flex:1;color:var(--mk-text);">
            {{ implode(', ', array_map(fn($t) => str_replace('_', ' ', ucfirst($t)), $tipos)) }}
          </span>
          <span style="background:{{ $sColor }}18;color:{{ $sColor }};border:1px solid {{ $sColor }}30;
                       border-radius:20px;padding:2px 8px;font-size:10px;font-weight:700;">
            {{ $sLabel }}
          </span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Bitácora de cambios --}}
    @if($etapaBitacora->isNotEmpty())
    <div style="margin-top:14px;border-top:1px solid #f0f0f0;padding-top:14px;">
      <div style="font-size:11px;font-weight:700;letter-spacing:0.2px;
                  color:var(--mk-text-light);margin-bottom:8px;">Historial de etapas</div>
      <div style="display:flex;flex-direction:column;gap:5px;">
        @foreach($etapaBitacora as $entrada)
        @php
          $etNombres = [1=>'Solicitar información',2=>'Cita de primera vez',
                        3=>'Valoración médica',4=>'Estudio socioeconómico',5=>'Laboratoriales',
                        6=>'Cita de ingreso',7=>'Firma de documentos'];
        @endphp
        <div style="font-size:11px;display:flex;gap:8px;align-items:flex-start;
                    padding:5px 8px;border-radius:6px;background:#fafafa;">
          <span style="color:var(--mk-text-light);min-width:120px;flex-shrink:0;">
            {{ \Carbon\Carbon::parse($entrada->created_at)->format('d/m/Y H:i') }}
          </span>
          <span style="flex:1;color:var(--mk-text);">
            @if($entrada->redireccionado)
              <strong style="color:#dc3545;">Redireccionado</strong>
            @elseif($entrada->etapa_anterior && $entrada->etapa_anterior != $entrada->etapa_nueva)
              {{ $etNombres[$entrada->etapa_anterior] ?? "Etapa {$entrada->etapa_anterior}" }}
              <i class="fas fa-arrow-right mx-1" style="color:var(--mk-text-light);"></i>
              <strong>{{ $etNombres[$entrada->etapa_nueva] ?? "Etapa {$entrada->etapa_nueva}" }}</strong>
            @else
              Etapa establecida: <strong>{{ $etNombres[$entrada->etapa_nueva] ?? "Etapa {$entrada->etapa_nueva}" }}</strong>
            @endif
            @if($entrada->notas)
              <span style="color:var(--mk-text-secondary);"> — {{ $entrada->notas }}</span>
            @endif
          </span>
          <span style="color:var(--mk-text-light);flex-shrink:0;">{{ $entrada->usuario_nombre ?? '—' }}</span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</div>
@endif

{{-- 1. Datos de la Llamada --}}
<div class="content-card mb-3 animate-in">
  <div class="card-header-custom">
    <h5><span class="section-num">1</span>Datos de la Llamada</h5>
  </div>
  <div class="card-body">
    <div class="data-grid">
      <div>
        <div class="dg-label">Folio</div>
        <div class="dg-value" style="color:var(--mk-primary);">{{ $llamada->folio ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Fecha</div>
        <div class="dg-value">{{ $llamada->fecha ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y') : '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Hora</div>
        <div class="dg-value">{{ $llamada->hora ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Atendió</div>
        <div class="dg-value">{{ $llamada->quien_atendio ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Fuente de referencia</div>
        <div class="dg-value">
          {{ $llamada->f_referencia ?? '--' }}
          @if($llamada->f_referencia_otro)
            <span class="dg-muted ms-1"> &middot; {{ $llamada->f_referencia_otro }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- 2. Solicitante --}}
<div class="content-card mb-3 animate-in animate-delay-1">
  <div class="card-header-custom">
    <h5><span class="section-num">2</span>Datos del Solicitante</h5>
  </div>
  <div class="card-body">
    <div class="data-grid dg-wide">
      <div style="grid-column:span 2;">
        <div class="dg-label">Nombre</div>
        <div class="dg-value">{{ $personaSolicitante->nombre ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Ocupación</div>
        <div class="dg-value">{{ $personaSolicitante->ocupacion ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Tel. casa</div>
        <div class="dg-value">{{ $personaSolicitante->tel_casa ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Celular</div>
        <div class="dg-value">{{ $personaSolicitante->celular ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Lugar</div>
        <div class="dg-value">
          @if(!empty($personaSolicitante->ciudad) || !empty($personaSolicitante->estado))
            {{ trim(implode(', ', array_filter([$personaSolicitante->ciudad ?? '', $personaSolicitante->estado ?? '']))) }}
          @else
            {{ $personaSolicitante->lugar ?? '--' }}
          @endif
        </div>
      </div>
      <div style="grid-column:span 3;">
        <div class="dg-label">Dirección</div>
        <div class="dg-value dg-muted">{{ $personaSolicitante->direccion ?? '--' }}</div>
      </div>
    </div>
  </div>
</div>

{{-- 3. Prospecto --}}
<div class="content-card mb-3 animate-in animate-delay-1">
  <div class="card-header-custom">
    <h5><span class="section-num">3</span>Datos del Prospecto</h5>
  </div>
  <div class="card-body">
    <div class="data-grid dg-wide mb-3">
      <div style="grid-column:span 2;">
        <div class="dg-label">Nombre</div>
        <div class="dg-value">{{ $personaAspirante->nombre ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Edad</div>
        <div class="dg-value">{{ $personaAspirante->edad ? $personaAspirante->edad . ' años' : '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Estado civil</div>
        <div class="dg-value">{{ $personaAspirante->estado_civil ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Hijos</div>
        <div class="dg-value">{{ $personaAspirante->hijos ?? '0' }}</div>
      </div>
      <div>
        <div class="dg-label">Escolaridad</div>
        <div class="dg-value">{{ $personaAspirante->escolaridad ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Ocupación</div>
        <div class="dg-value">{{ $personaAspirante->ocupacion ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Tel. contacto</div>
        <div class="dg-value">{{ $personaAspirante->tel_contacto ?? '--' }}</div>
      </div>
      <div style="grid-column:span 3;">
        <div class="dg-label">Dirección</div>
        <div class="dg-value dg-muted">{{ $personaAspirante->direccion ?? '--' }}</div>
      </div>
    </div>
    @php $parentesco = json_decode($aspirante->parentesco ?? '[]', true); @endphp
    @if(!empty($parentesco))
      <div class="dg-label mb-2">Parentesco con solicitante</div>
      @foreach($parentesco as $p)
        <span class="tag-pill tp-neutral">{{ $p }}</span>
      @endforeach
    @endif
  </div>
</div>

{{-- 4. Sustancias --}}
<div class="content-card mb-3 animate-in animate-delay-2">
  <div class="card-header-custom">
    <h5><span class="section-num">4</span>Sustancias y Diagnóstico</h5>
  </div>
  <div class="card-body">
    @php $sustancias = json_decode($llamada->sustancias ?? '[]', true); @endphp
    <div class="mb-3">
      <div class="dg-label mb-2">Sustancias de consumo</div>
      @if(!empty($sustancias))
        @foreach($sustancias as $s)<span class="tag-pill">{{ $s }}</span>@endforeach
        @if($llamada->sustancias_otro)
          <span class="tag-pill tp-neutral">Otro: {{ $llamada->sustancias_otro }}</span>
        @endif
      @else
        <span style="font-size:13px;color:var(--mk-text-secondary);">No especificado</span>
      @endif
    </div>
    <div class="data-grid">
      <div>
        <div class="dg-label">Dispuesto a internarse</div>
        <div class="mt-1">
          @if($llamada->dispuesto_internarse === null)<span class="bool-nd">N/D</span>
          @elseif($llamada->dispuesto_internarse)<span class="bool-yes"><i class="fas fa-check me-1"></i>Si</span>
          @else<span class="bool-no">No</span>@endif
        </div>
      </div>
      <div>
        <div class="dg-label">Se realizó intervención</div>
        <div class="mt-1">
          @if($llamada->se_realizo_intervencion === null)<span class="bool-nd">N/D</span>
          @elseif($llamada->se_realizo_intervencion)<span class="bool-yes"><i class="fas fa-check me-1"></i>Si</span>
          @else<span class="bool-no">No</span>@endif
        </div>
      </div>
      <div>
        <div class="dg-label">Ha estado en tratamiento</div>
        <div class="mt-1">
          @if($llamada->ha_estado_tratamiento === null)<span class="bool-nd">N/D</span>
          @elseif($llamada->ha_estado_tratamiento)<span class="bool-yes"><i class="fas fa-check me-1"></i>Si</span>
          @else<span class="bool-no">No</span>@endif
        </div>
      </div>
      @if($llamada->donde_tratamiento)
      <div>
        <div class="dg-label">Dónde trató</div>
        <div class="dg-value">{{ $llamada->donde_tratamiento }}</div>
      </div>
      @endif
    </div>
    @if($llamada->conclusion_intervencion)
    <div class="mt-3 p-3 rounded" style="background:rgba(196,168,130,.08);border:1px solid rgba(196,168,130,.25);border-radius:8px;">
      <div class="dg-label mb-1">Conclusión de intervención</div>
      <div style="font-size:13px;color:var(--mk-text);">{{ $llamada->conclusion_intervencion }}</div>
    </div>
    @endif
  </div>
</div>

{{-- 5. Acuerdo y Cierre --}}
<div class="content-card mb-3 animate-in animate-delay-2">
  <div class="card-header-custom">
    <h5><span class="section-num">5</span>Acuerdo y Cierre</h5>
  </div>
  <div class="card-body">
    <div class="data-grid mb-3">
      <div>
        <div class="dg-label">Posibilidades económicas</div>
        <div class="dg-value">{{ $llamada->posibilidades_economicas ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Médico que valoró</div>
        <div class="dg-value">{{ $llamada->nombre_medico ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Llamarle en fecha</div>
        <div class="dg-value">{{ $llamada->llamarle_fecha ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Esperar llamada</div>
        <div class="dg-value">{{ $llamada->esperar_llamada ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Esperar visita</div>
        <div class="dg-value">{{ $llamada->esperar_visita ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Posible ingreso</div>
        <div class="dg-value">{{ $llamada->posible_ingreso ?? '--' }}</div>
      </div>
    </div>
    @if($llamada->otro_acuerdo)
    <div class="mb-2 p-3 rounded" style="background:rgba(196,168,130,.08);border:1px solid rgba(196,168,130,.25);border-radius:8px;">
      <div class="dg-label mb-1">Otro acuerdo</div>
      <div style="font-size:13px;color:var(--mk-text);">{{ $llamada->otro_acuerdo }}</div>
    </div>
    @endif
    @if($llamada->conclusion_medica)
    <div class="p-3 rounded" style="background:rgba(139,26,43,.06);border:1px solid rgba(139,26,43,.18);border-radius:8px;">
      <div class="dg-label mb-1">Conclusión médica</div>
      <div style="font-size:13px;color:var(--mk-text);">{{ $llamada->conclusion_medica }}</div>
    </div>
    @endif
  </div>
</div>

{{-- Estudio Socioeconómico --}}
@if($socioeconomico)
<div class="content-card mb-3 socio-ok-card animate-in animate-delay-3">
  <div class="card-header-custom">
    <h5><i class="fas fa-check-circle me-2"></i>Estudio Socioeconómico registrado</h5>
    <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
       class="btn btn-sm btn-outline-mk" target="_blank">
      <i class="fas fa-file-invoice me-1"></i>Descargar PDF
    </a>
  </div>
  <div class="card-body">
    <div class="data-grid">
      <div>
        <div class="dg-label">Fecha de registro</div>
        <div class="dg-value">
          {{ $socioeconomico->created_at ? \Carbon\Carbon::parse($socioeconomico->created_at)->format('d/m/Y') : '--' }}
        </div>
      </div>
      <div>
        <div class="dg-label">Diagnóstico socioec.</div>
        <div class="dg-value">{{ $socioeconomico->diagnostico_observaciones ?? '--' }}</div>
      </div>
      @if($socioeconomico->costo_tratamiento)
      <div>
        <div class="dg-label">Costo de tratamiento</div>
        <div class="dg-value" style="color:#15803d;font-weight:700;">
          ${{ number_format($socioeconomico->costo_tratamiento, 2) }}
          @if($socioeconomico->dias_tratamiento)
            <span style="font-size:11px;font-weight:400;color:var(--mk-text-secondary);"> / {{ $socioeconomico->dias_tratamiento }} días</span>
          @endif
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endif

{{-- Consentimiento Informado — visible en etapa 7+ --}}
@if($aspirante && (int)($aspirante->etapa ?? 0) >= 7 && empty($aspirante->redireccionado))
<div class="content-card mb-3 animate-in animate-delay-3
            {{ $consentimiento ? 'socio-ok-card' : '' }}">
  <div class="card-header-custom d-flex justify-content-between align-items-center">
    @if($consentimiento)
      <h5>
        <i class="fas fa-check-circle me-2" style="color:var(--mk-success);"></i>
        Consentimiento Informado registrado
      </h5>
      <a href="{{ route('ADS.Admisiones.consentimiento.pdf', $llamada->id_llamada) }}"
         class="btn btn-sm btn-outline-mk" target="_blank">
        <i class="fas fa-file-pdf me-1"></i>Descargar PDF
      </a>
    @else
      <h5>
        <i class="fas fa-file-signature me-2" style="color:var(--mk-primary);"></i>
        Consentimiento Informado
      </h5>
      @canWrite
      <a href="{{ route('ADS.Admisiones.consentimiento.crear', $llamada->id_llamada) }}"
         class="btn btn-sm btn-primary-mk">
        <i class="fas fa-file-signature me-1"></i>Registrar consentimiento
      </a>
      @endcanWrite
    @endif
  </div>
  <div class="card-body">
    @if($consentimiento)
      <div class="data-grid">
        <div>
          <div class="dg-label">Firmante</div>
          <div class="dg-value">{{ $consentimiento->firmante }}</div>
        </div>
        <div>
          <div class="dg-label">Parentesco</div>
          <div class="dg-value">{{ $consentimiento->parentesco }}</div>
        </div>
        <div>
          <div class="dg-label">Tipo de firmante</div>
          <div class="dg-value">
            @php
              $tipoLabels = ['paciente' => 'Paciente', 'familiar' => 'Familiar', 'representante_legal' => 'Representante legal'];
            @endphp
            {{ $tipoLabels[$consentimiento->tipo_firmante] ?? $consentimiento->tipo_firmante }}
          </div>
        </div>
        <div>
          <div class="dg-label">Fecha de firma</div>
          <div class="dg-value">{{ \Carbon\Carbon::parse($consentimiento->fecha_firma)->format('d/m/Y') }}</div>
        </div>
        <div>
          <div class="dg-label">Versión del texto</div>
          <div class="dg-value">{{ $consentimiento->texto_version }}</div>
        </div>
        <div>
          <div class="dg-label">Registrado</div>
          <div class="dg-value">{{ \Carbon\Carbon::parse($consentimiento->created_at)->format('d/m/Y H:i') }}</div>
        </div>
      </div>
    @else
      <p class="text-muted mb-0" style="font-size:13px;">
        <i class="fas fa-info-circle me-1"></i>
        El consentimiento informado aún no ha sido registrado.
        @canWrite
        Haga clic en "Registrar consentimiento" para capturarlo.
        @endcanWrite
      </p>
    @endif
  </div>
</div>
@endif

@endsection
