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
.llamada-hero .hero-folio  { font-size: 12px; opacity: .7; letter-spacing: .8px; text-transform: uppercase; }
.llamada-hero .hero-name   { font-size: 22px; font-weight: 800; margin: 4px 0 2px; line-height: 1.2; }
.llamada-hero .hero-meta   { font-size: 13px; opacity: .8; }
.hero-badge {
  display: inline-flex; align-items: center;
  padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
  background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
  letter-spacing: .4px; text-transform: uppercase;
}
.section-num {
  display: inline-flex; align-items: center; justify-content: center;
  width: 22px; height: 22px; border-radius: 50%;
  background: var(--mk-primary); color: #fff; font-size: 11px; font-weight: 800;
  margin-right: 8px; flex-shrink: 0;
}
.data-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px 20px; }
.data-grid.dg-wide { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
.dg-label { font-size: 10px; font-weight: 700; letter-spacing: .6px; text-transform: uppercase; color: var(--mk-text-light); margin-bottom: 3px; }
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
      <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}" class="btn btn-outline-mk">
        <i class="fas fa-pen me-1"></i>Editar
      </a>
      <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}" class="btn btn-outline-mk" target="_blank">
        <i class="fas fa-file-pdf me-1"></i>PDF Llamada
      </a>
      @if($socioeconomico)
        <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $llamada->id_llamada) }}" class="btn btn-outline-mk">
          <i class="fas fa-clipboard-check me-1"></i>Editar Socioec.
        </a>
        <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}" class="btn btn-outline-mk" target="_blank">
          <i class="fas fa-file-invoice me-1"></i>PDF Socioec.
        </a>
      @else
        <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}" class="btn btn-primary-mk">
          <i class="fas fa-clipboard-list me-1"></i>Crear Socioec.
        </a>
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
      <span><i class="fas fa-user me-1" style="opacity:.6;"></i>Atendio: {{ $llamada->quien_atendio }}</span>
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
        <div class="dg-label">Atendio</div>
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
        <div class="dg-label">Ocupacion</div>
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
        <div class="dg-value">{{ $personaSolicitante->lugar ?? '--' }}</div>
      </div>
      <div style="grid-column:span 3;">
        <div class="dg-label">Direccion</div>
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
        <div class="dg-label">Ocupacion</div>
        <div class="dg-value">{{ $personaAspirante->ocupacion ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Tel. contacto</div>
        <div class="dg-value">{{ $personaAspirante->tel_contacto ?? '--' }}</div>
      </div>
      <div style="grid-column:span 3;">
        <div class="dg-label">Direccion</div>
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
    <h5><span class="section-num">4</span>Sustancias y Diagnostico</h5>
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
        <div class="dg-label">Se realizo intervencion</div>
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
        <div class="dg-label">Donde trato</div>
        <div class="dg-value">{{ $llamada->donde_tratamiento }}</div>
      </div>
      @endif
    </div>
    @if($llamada->conclusion_intervencion)
    <div class="mt-3 p-3 rounded" style="background:var(--mk-bg);border-left:3px solid var(--mk-accent);">
      <div class="dg-label mb-1">Conclusion de intervencion</div>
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
        <div class="dg-label">Posibilidades economicas</div>
        <div class="dg-value">{{ $llamada->posibilidades_economicas ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Medico que valoro</div>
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
    <div class="mb-2 p-3 rounded" style="background:var(--mk-bg);border-left:3px solid var(--mk-accent);">
      <div class="dg-label mb-1">Otro acuerdo</div>
      <div style="font-size:13px;color:var(--mk-text);">{{ $llamada->otro_acuerdo }}</div>
    </div>
    @endif
    @if($llamada->conclusion_medica)
    <div class="p-3 rounded" style="background:var(--mk-bg);border-left:3px solid var(--mk-primary);">
      <div class="dg-label mb-1">Conclusion medica</div>
      <div style="font-size:13px;color:var(--mk-text);">{{ $llamada->conclusion_medica }}</div>
    </div>
    @endif
  </div>
</div>

{{-- Estudio Socioeconomico --}}
@if($socioeconomico)
<div class="content-card mb-3 socio-ok-card animate-in animate-delay-3">
  <div class="card-header-custom">
    <h5><i class="fas fa-check-circle me-2"></i>Estudio Socioeconomico registrado</h5>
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
        <div class="dg-label">Diagnostico</div>
        <div class="dg-value">{{ $socioeconomico->diagnostico ?? '--' }}</div>
      </div>
    </div>
  </div>
</div>
@endif

@endsection
