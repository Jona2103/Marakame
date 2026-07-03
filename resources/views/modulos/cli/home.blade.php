@extends('layouts.clinical')
@section('title', 'Home Área Clínica')
@section('page-title', 'Clinical Portal')

@push('styles')
<style>
/* ── Mini calendario ── */
.mini-cal-head  { display:flex; align-items:center; justify-content:space-between; padding:6px 2px 12px; }
.mini-cal-title { font-size:14px; font-weight:700; color:var(--mk-text); }
.mini-cal-title small { display:block; font-size:10px; color:var(--mk-text-secondary); font-weight:500; text-transform:uppercase; letter-spacing:1.2px; margin-top:2px; }
.mini-nav { display:flex; gap:5px; }
.nav-btn  { width:28px; height:28px; border-radius:8px; border:1px solid #DEE2E6; background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; color:var(--mk-text-secondary); transition:all .15s; }
.nav-btn:hover { background:var(--mk-primary); color:#fff; border-color:var(--mk-primary); }

.mini-cal-dows { display:grid; grid-template-columns:repeat(7,1fr); gap:4px; padding:4px 0 8px; }
.mini-cal-dow  { font-size:10px; font-weight:700; letter-spacing:.5px; text-align:center; color:var(--mk-text-secondary); text-transform:uppercase; }

.mini-cal-days { display:grid; grid-template-columns:repeat(7,1fr); gap:4px; }
.mini-cal-day  { height:38px; border-radius:9px; display:flex; flex-direction:column; align-items:center; justify-content:center; font-size:13px; font-weight:500; color:var(--mk-text); cursor:pointer; border:1px solid transparent; transition:all .15s; }
.mini-cal-day:hover  { background:var(--mk-bg); border-color:#DEE2E6; }
.mini-cal-day.other  { opacity:.35; pointer-events:none; }
.mini-cal-day.today  { border-color:var(--mk-accent); background:rgba(196,168,130,.12); font-weight:700; }
.mini-cal-day.selected { background:var(--mk-primary); color:#fff; font-weight:700; border-color:var(--mk-primary); box-shadow:0 4px 12px rgba(139,26,43,.3); }
.dot-row { display:flex; gap:2px; margin-top:3px; min-height:4px; }
.dot-row .dot { width:4px; height:4px; border-radius:50%; background:var(--mk-primary); }
.mini-cal-day.selected .dot { background:rgba(255,255,255,.8) !important; }

/* ── Agenda grid ── */
.ag-grid { display:grid; grid-template-columns:300px 1fr; border-top:1px solid #F0F0F0; }
.ag-left { padding:18px 20px; border-right:1px solid #F0F0F0; }

/* ── Timeline header ── */
.timeline-head { display:flex; align-items:flex-end; justify-content:space-between; padding:16px 22px; border-bottom:1px solid #F0F0F0; flex-wrap:wrap; gap:10px; }
.tl-date-num { font-size:46px; font-weight:800; line-height:1; color:var(--mk-primary-dark); }
.tl-weekday  { font-size:15px; font-weight:700; color:var(--mk-text); text-transform:capitalize; }
.tl-month    { font-size:11px; color:var(--mk-text-secondary); text-transform:uppercase; letter-spacing:1px; font-weight:500; margin-top:2px; }
.tl-meta     { display:flex; gap:8px; margin-top:8px; flex-wrap:wrap; }
.meta-pill   { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:20px; background:var(--mk-bg); color:var(--mk-text-secondary); }
.meta-pill.busy { background:rgba(139,26,43,.08); color:var(--mk-primary); }

/* ── Timeline body ── */
.timeline-body { padding:8px 0 20px; overflow-y:auto; position:relative; max-height:520px; }
.tl-row  { display:grid; grid-template-columns:68px 1fr; min-height:72px; }
.tl-hour { padding:10px 10px 0 18px; font-size:11px; color:var(--mk-text-light); font-weight:600; text-align:right; border-right:1px solid #F0F0F0; letter-spacing:.5px; }
.tl-hour span { background:#fff; padding:0 4px; }
.tl-slot { padding:6px 16px 6px 14px; border-bottom:1px dashed #F0F0F0; display:flex; flex-direction:column; gap:5px; }
.tl-row:last-child .tl-slot { border-bottom:0; }

/* ── AHORA line ── */
.now-line { position:absolute; left:56px; right:16px; height:0; border-top:2px solid var(--mk-primary); z-index:2; pointer-events:none; }
.now-line::before { content:''; position:absolute; left:-7px; top:-5px; width:10px; height:10px; border-radius:50%; background:var(--mk-primary); box-shadow:0 0 0 3px rgba(139,26,43,.2); }
.now-line::after  { content:'AHORA'; position:absolute; right:0; top:-18px; font-size:9px; font-weight:700; letter-spacing:1.5px; color:var(--mk-primary); background:#fff; padding:1px 6px; border-radius:4px; border:1px solid rgba(139,26,43,.2); }

/* ── Activity card ── */
.appt { display:flex; gap:11px; padding:10px 12px; border-radius:var(--mk-radius); border-left:3px solid var(--mk-primary); background:linear-gradient(90deg,rgba(139,26,43,.06) 0%,rgba(139,26,43,.02) 100%); cursor:default; transition:all .15s; }
.appt:hover { background:linear-gradient(90deg,rgba(139,26,43,.1) 0%,rgba(139,26,43,.04) 100%); transform:translateX(2px); box-shadow:var(--mk-shadow); }
.appt-avatar { width:38px; height:38px; border-radius:50%; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:13px; color:#fff; box-shadow:0 2px 6px rgba(0,0,0,.15); border:2px solid #fff; }
.appt-main  { flex:1; min-width:0; }
.appt-top   { display:flex; align-items:center; gap:7px; margin-bottom:3px; flex-wrap:wrap; }
.appt-time  { font-size:11px; font-weight:700; color:var(--mk-primary-dark); letter-spacing:.3px; }
.appt-dur   { font-size:10px; color:var(--mk-text-secondary); font-weight:500; }
.appt-title { font-size:13px; font-weight:600; color:var(--mk-text); line-height:1.2; }
.appt-badge { display:inline-flex; align-items:center; font-size:9px; font-weight:700; padding:2px 8px; border-radius:10px; text-transform:uppercase; letter-spacing:.6px; }
.b-grupo { background:rgba(139,26,43,.1); color:var(--mk-primary); }
.b-ind   { background:rgba(37,99,235,.12); color:#2563EB; }
.b-rec   { background:rgba(16,185,129,.1); color:#059669; }

.tl-empty   { padding:60px 20px; text-align:center; color:var(--mk-text-secondary); }
.tl-empty i { font-size:40px; color:var(--mk-accent); margin-bottom:14px; display:block; opacity:.5; }
.tl-empty h5 { font-size:15px; font-weight:700; color:var(--mk-text); margin-bottom:4px; }

/* ── Avisos ── */
.aviso-row     { display:flex; align-items:flex-start; gap:13px; padding:14px 0; border-bottom:1px solid #F5F5F5; }
.aviso-row:last-child { border-bottom:none; }
.aviso-icon    { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:15px; }
.aviso-icon-sesion    { background:rgba(37,99,235,.1);  color:#2563EB; }
.aviso-icon-consejero { background:rgba(22,163,74,.1);  color:#16A34A; }
.aviso-actions { display:flex; gap:6px; margin-top:9px; flex-wrap:wrap; }
.btn-aprobar  { background:#16A34A; color:#fff; border:none; border-radius:8px; padding:5px 14px; font-size:11px; font-weight:700; cursor:pointer; transition:background .15s; }
.btn-aprobar:hover  { background:#138040; }
.btn-rechazar { background:transparent; color:#DC2626; border:1.5px solid #DC2626; border-radius:8px; padding:4px 14px; font-size:11px; font-weight:700; cursor:pointer; transition:background .15s; }
.btn-rechazar:hover { background:rgba(220,38,38,.08); }
.aviso-badge  { display:inline-flex; align-items:center; justify-content:center; background:#DC2626; color:#fff; border-radius:50%; width:20px; height:20px; font-size:11px; font-weight:700; flex-shrink:0; }
.aviso-icon-eliminacion { background:rgba(220,38,38,.1); color:#DC2626; }

/* ── Delete button on event cards ── */
.btn-del-appt { background:none; border:none; color:#DC2626; opacity:0; cursor:pointer; padding:4px 6px; border-radius:6px; transition:opacity .15s, background .15s; flex-shrink:0; align-self:center; }
.appt:hover .btn-del-appt { opacity:1; }
.btn-del-appt:hover { background:rgba(220,38,38,.1); }

/* ── KPI ── */
.kpi-selectable { cursor:pointer; border-top:none !important; transition:background .25s, transform .2s, box-shadow .2s !important; }
.kpi-selectable.selected { transform:translateY(-4px) !important; box-shadow:0 10px 28px rgba(0,0,0,.14) !important; }
</style>
@endpush

@section('content')

{{-- ── Header ── --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Home Área Clínica</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Resumen operativo del área clínica
      </p>
    </div>
    <button class="btn btn-primary-mk" onclick="location.reload()">
      <i class="fas fa-rotate-right me-2"></i>Actualizar
    </button>
  </div>
</div>

{{-- ── KPI Cards ── --}}
<div class="row g-3 mb-4">
  <div class="col-sm-4">
    <div class="kpi-card animate-in kpi-selectable" data-accent="#8B1A2B" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-users"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-text-secondary);">HOY</span>
      </div>
      <div class="kpi-value">{{ $pacientesHoy ?? 0 }}</div>
      <div class="kpi-label">Pacientes Hoy</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="kpi-card animate-in animate-delay-1 kpi-selectable" data-accent="#8B1A2B" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-stethoscope"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;background:var(--mk-primary);color:#fff;padding:2px 8px;border-radius:10px;">ACTIVO</span>
      </div>
      <div class="kpi-value">{{ str_pad($enConsulta ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">En Consulta</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="kpi-card animate-in animate-delay-2 kpi-selectable" data-accent="#198754" style="border-left:3px solid #198754;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success"><i class="fas fa-user-tie"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-success);">STAFF</span>
      </div>
      <div class="kpi-value">{{ str_pad($totalTerapeutas ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Terapeutas</div>
    </div>
  </div>
</div>

{{-- ── Agenda (izq) + Avisos (der) ── --}}
<div class="row g-4 align-items-start">

  {{-- ── Agenda ── --}}
  <div class="col-lg-8">
    <div x-data="agendaHomeApp({{ $eventosHomeJson }}, '{{ $hoyStr }}', {{ $anioHome }}, {{ $mesHome - 1 }}, '{{ route('CLI.Agenda.index') }}')"
         x-init="init()"
         class="content-card animate-in">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-calendar-check me-2" style="color:var(--mk-primary);"></i>
          Agenda Clínica
          <span style="display:inline-flex;align-items:center;justify-content:center;background:var(--mk-primary);color:#fff;border-radius:50%;width:20px;height:20px;font-size:11px;font-weight:700;margin-left:6px;" x-text="actividadesDelDia.length"></span>
        </h5>
        <a href="{{ route('CLI.Agenda.index') }}" class="btn btn-outline-mk btn-sm" style="font-size:11px;">
          <i class="fas fa-expand-alt me-1"></i>Ver completa
        </a>
      </div>

      <div class="ag-grid">
        {{-- Mini calendario ── --}}
        <div class="ag-left">
          <div class="mini-cal-head">
            <div class="mini-cal-title">
              <span x-text="MONTHS[curMonth]"></span>&nbsp;<span x-text="curYear"></span>
              <small>Vista mensual</small>
            </div>
            <div class="mini-nav">
              <button class="nav-btn" @click="navMes(-1)" type="button"><i class="fas fa-chevron-left" style="font-size:9px;"></i></button>
              <button class="nav-btn" @click="navMes(1)"  type="button"><i class="fas fa-chevron-right" style="font-size:9px;"></i></button>
            </div>
          </div>
          <div class="mini-cal-dows">
            <template x-for="d in DOWS"><div class="mini-cal-dow" x-text="d"></div></template>
          </div>
          <div class="mini-cal-days">
            <template x-for="cell in calCells()">
              <div class="mini-cal-day"
                :class="{ 'other': cell.other, 'today': cell.dateStr === hoy, 'selected': cell.dateStr === selectedDate }"
                @click="if(!cell.other) selectedDate = cell.dateStr">
                <span x-text="cell.d"></span>
                <div class="dot-row">
                  <template x-if="cell.hasEvt"><div class="dot"></div></template>
                </div>
              </div>
            </template>
          </div>
        </div>

        {{-- Timeline del día ── --}}
        <div>
          {{-- Head --}}
          <div class="timeline-head">
            <div>
              <div class="d-flex align-items-end gap-3">
                <div class="tl-date-num" x-text="parseInt(selectedDate.split('-')[2])"></div>
                <div>
                  <div class="tl-weekday" x-text="WEEKDAYS[new Date(selectedDate + 'T12:00:00').getDay()]"></div>
                  <div class="tl-month"   x-text="MONTHS[parseInt(selectedDate.split('-')[1]) - 1] + ' ' + selectedDate.split('-')[0]"></div>
                </div>
              </div>
              <div class="tl-meta mt-2">
                <span class="meta-pill busy">
                  <i class="fas fa-calendar-alt" style="font-size:9px;"></i>
                  <span x-text="actividadesDelDia.length + ' actividades'"></span>
                </span>
                <template x-if="actividadesDelDia.filter(a=>a.tipo_sesion==='grupo').length > 0">
                  <span class="meta-pill">
                    <i class="fas fa-users" style="font-size:9px;"></i>
                    <span x-text="actividadesDelDia.filter(a=>a.tipo_sesion==='grupo').length + ' grupales'"></span>
                  </span>
                </template>
                <template x-if="actividadesDelDia.filter(a=>a.tipo_evento==='recurrente').length > 0">
                  <span class="meta-pill">
                    <i class="fas fa-rotate-right" style="font-size:9px;"></i>
                    <span x-text="actividadesDelDia.filter(a=>a.tipo_evento==='recurrente').length + ' semanales'"></span>
                  </span>
                </template>
              </div>
            </div>
          </div>

          {{-- Body con horas ── --}}
          <div class="timeline-body" id="tlBody">

            {{-- Línea AHORA --}}
            <template x-if="selectedDate === hoy && nowTopPx >= 0">
              <div class="now-line" :style="'top:' + nowTopPx + 'px'"></div>
            </template>

            {{-- Sin actividades --}}
            <template x-if="actividadesDelDia.length === 0">
              <div class="tl-empty">
                <i class="fas fa-moon"></i>
                <h5>Sin actividades</h5>
                <span style="font-size:12px;">No hay actividades programadas para este día.</span>
              </div>
            </template>

            {{-- Filas por hora --}}
            <template x-if="actividadesDelDia.length > 0">
              <div>
                <template x-for="h in HOURS">
                  <div class="tl-row">
                    <div class="tl-hour"><span x-text="h + ':00'"></span></div>
                    <div class="tl-slot">
                      <template x-for="a in actividadesEnSlot(h)">
                        <div class="appt" :style="'border-left-color:' + a.color">
                          <div class="appt-avatar" :style="'background:' + a.color">
                            <i class="fas" :class="a.tipo_sesion === 'grupo' ? 'fa-users' : 'fa-user'"></i>
                          </div>
                          <div class="appt-main">
                            <div class="appt-top">
                              <span class="appt-time" x-text="a.hora_inicio + ' — ' + a.hora_fin"></span>
                              <span class="appt-dur"  x-text="'· ' + durStr(a)"></span>
                              <span class="appt-badge b-grupo" x-show="a.tipo_sesion === 'grupo'">Grupal</span>
                              <span class="appt-badge b-ind"   x-show="a.tipo_sesion === 'individual'">Individual</span>
                              <span class="appt-badge b-rec"   x-show="a.tipo_evento === 'recurrente'"><i class="fas fa-rotate-right me-1" style="font-size:8px;"></i>Semanal</span>
                            </div>
                            <div class="appt-title" x-text="a.titulo"></div>
                          </div>
                          @canWrite
                          <button class="btn-del-appt" @click.stop="eliminarSesion(a.actividadId)" title="Eliminar sesión">
                            <i class="fas fa-trash-alt" style="font-size:12px;"></i>
                          </button>
                          @endcanWrite
                        </div>
                      </template>
                    </div>
                  </div>
                </template>
              </div>
            </template>

          </div>{{-- /timeline-body --}}
        </div>
      </div>{{-- /ag-grid --}}
    </div>
  </div>

  {{-- ── Avisos (derecha) ── --}}
  <div class="col-lg-4">
    <div class="content-card animate-in" id="avisosCard">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-bell me-2" style="color:var(--mk-primary);"></i>
          Avisos Pendientes
          @if(($avisos ?? collect())->count())
            <span class="aviso-badge ms-2" id="avisoBadge">{{ $avisos->count() }}</span>
          @endif
        </h5>
        <button class="btn btn-outline-mk btn-sm" onclick="location.reload()">
          <i class="fas fa-rotate-right"></i>
        </button>
      </div>
      <div class="card-body" id="avisosBody" style="padding:0 18px;max-height:560px;overflow-y:auto;">

        @forelse($avisos ?? [] as $aviso)
        @php
          [$iconClass, $iconFa] = match($aviso->tipo) {
            'sesion_individual'     => ['aviso-icon-sesion',      'fa-calendar-plus'],
            'solicitud_eliminacion' => ['aviso-icon-eliminacion',  'fa-trash-alt'],
            default                 => ['aviso-icon-consejero',    'fa-user-plus'],
          };
        @endphp
        <div class="aviso-row" id="aviso-{{ $aviso->id }}">
          <div class="aviso-icon {{ $iconClass }}">
            <i class="fas {{ $iconFa }}"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:12px;font-weight:700;color:var(--mk-text);">
              @if($aviso->tipo === 'sesion_individual') Sesión individual
              @elseif($aviso->tipo === 'solicitud_eliminacion') Solicitud de eliminación
              @else Consejero asignado
              @endif
            </div>
            <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
              <strong>{{ $aviso->solicitadoPor?->name ?? 'Terapeuta' }}</strong>
              · {{ $aviso->created_at->diffForHumans() }}
            </div>
            <div style="font-size:12px;font-weight:600;color:var(--mk-text);margin-top:3px;">"{{ $aviso->titulo }}"</div>
            @if($aviso->descripcion)
              <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">{{ $aviso->descripcion }}</div>
            @endif
            @if(in_array($aviso->tipo, ['sesion_individual', 'solicitud_eliminacion']) && $aviso->referencia_id)
              @php $act = \App\Models\ActividadCalendario::find((int) $aviso->referencia_id); @endphp
              @if($act)
                <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;">
                  <i class="fas fa-clock me-1"></i>
                  @if($act->fecha) {{ $act->fecha->isoFormat('ddd D MMM') }} @endif
                  · {{ substr($act->hora_inicio, 0, 5) }} – {{ substr($act->hora_fin, 0, 5) }}
                </div>
              @endif
            @endif
            @canWrite
            <div class="aviso-actions">
              @if($aviso->tipo === 'sesion_individual' && $aviso->referencia_id)
              <button class="btn-aprobar" onclick="accionAviso({{ $aviso->id }}, {{ $aviso->referencia_id }}, 'approve')">
                <i class="fas fa-check me-1"></i>Aprobar
              </button>
              <button class="btn-rechazar" onclick="accionAviso({{ $aviso->id }}, {{ $aviso->referencia_id }}, 'reject')">
                <i class="fas fa-times me-1"></i>Rechazar
              </button>
              @elseif($aviso->tipo === 'solicitud_eliminacion' && $aviso->referencia_id)
              <button class="btn-aprobar" style="background:#DC2626;" onclick="accionEliminacion({{ $aviso->id }}, {{ $aviso->referencia_id }}, 'approve')">
                <i class="fas fa-trash me-1"></i>Aprobar eliminación
              </button>
              <button class="btn-rechazar" onclick="accionEliminacion({{ $aviso->id }}, {{ $aviso->referencia_id }}, 'reject')">
                <i class="fas fa-times me-1"></i>Rechazar
              </button>
              @endif
            </div>
            @endcanWrite
          </div>
        </div>
        @empty
        <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;" id="avisosEmpty">
          <i class="fas fa-check-circle d-block mb-2" style="font-size:28px;color:#16A34A;"></i>
          Sin avisos pendientes.
        </div>
        @endforelse

      </div>
    </div>
  </div>

</div>{{-- /row --}}

{{-- ── Modal: Confirmar + Resultado aviso ── --}}
<div class="modal fade" id="avisoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:18px;border:none;box-shadow:0 24px 64px rgba(0,0,0,.18);">
      <div class="modal-body text-center p-5" id="avisoModalBody"></div>
    </div>
  </div>
</div>

{{-- ── Modal: Eliminar sesión del calendario ── --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:18px;border:none;box-shadow:0 24px 64px rgba(0,0,0,.18);">
      <div class="modal-body text-center p-5" id="deleteModalBody"></div>
    </div>
  </div>
</div>

{{-- ── Modal: Paciente próximo a ingresar (etapa 6) ── --}}
<div class="modal fade" id="modalHomeIngresoPendiente" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-4">
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(217,119,6,.12);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fas fa-user-clock" style="font-size:28px;color:#D97706;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:6px;">Paciente próximo a ingresar</h5>
        <p id="homeIngresoPendienteNombre" style="font-size:15px;font-weight:600;color:var(--mk-primary);margin-bottom:6px;"></p>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">El aspirante ha agendado su cita de ingreso y está en proceso de documentación.</p>
        <button class="btn btn-primary-mk mt-4 px-5" onclick="homeDismissIngresoPendiente()">Entendido</button>
      </div>
    </div>
  </div>
</div>

{{-- ── Modal: Consejero requerido en admisiones (etapa 7) ── --}}
<div class="modal fade" id="modalHomeConsejeroRequerido" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-header" style="border-bottom:1px solid #F0F0F0;padding:16px 20px;">
        <h6 class="modal-title fw-bold mb-0">
          <i class="fas fa-hospital-user me-2" style="color:var(--mk-primary);"></i>
          Nuevo ingreso — Asignar consejero
        </h6>
      </div>
      <div class="modal-body" style="padding:20px 24px;">
        <div style="display:flex;align-items:flex-start;gap:14px;background:rgba(139,26,43,.05);border-radius:10px;padding:14px;margin-bottom:20px;">
          <div style="width:42px;height:42px;border-radius:50%;background:var(--mk-primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas fa-user" style="color:#fff;font-size:17px;"></i>
          </div>
          <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;font-weight:700;color:var(--mk-text-secondary);">Paciente completó firma de documentos</div>
            <div id="homeConsejeroNombrePaciente" style="font-size:16px;font-weight:700;color:var(--mk-text);margin-top:2px;"></div>
            <div style="font-size:12px;color:#6B7280;margin-top:3px;">
              <i class="fas fa-map-marker-alt me-1"></i>Se encuentra en el Departamento de Admisiones
            </div>
          </div>
        </div>
        <label class="form-label fw-semibold mb-1" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Asignar consejero para recibir al paciente *</label>
        <select id="homeSelectConsejero" class="form-select mb-2">
          <option value="">— Seleccionar consejero —</option>
        </select>
        <div id="homeConsejeroError" class="alert alert-danger py-2 px-3" style="font-size:12px;border-radius:8px;display:none;"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        @canWrite
        <button type="button" class="btn btn-primary-mk" id="homeBtnAsignarConsejero" onclick="homeEjecutarAsignarConsejero()">
          <i class="fas fa-paper-plane me-2"></i>Asignar y notificar
        </button>
        @endcanWrite
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
const CSRF             = '{{ csrf_token() }}';
const APPROVE_TPL      = '{{ route("CLI.Calendario.approve",       ["actividad" => "__ID__"]) }}';
const REJECT_TPL       = '{{ route("CLI.Calendario.reject",        ["actividad" => "__ID__"]) }}';
const DELETE_TPL       = '{{ route("CLI.Calendario.destroy",       ["actividad" => "__ID__"]) }}';
const APPROVE_DEL_TPL  = '{{ route("CLI.Calendario.approveDelete", ["actividad" => "__ID__"]) }}';
const REJECT_DEL_TPL   = '{{ route("CLI.Calendario.rejectDelete",  ["actividad" => "__ID__"]) }}';
const SLOT_H       = 72;

function agendaHomeApp(eventos, hoy, anio, mes, agendaUrl) {
  return {
    eventos, hoy, agendaUrl,
    selectedDate: hoy,
    curYear: anio, curMonth: mes,
    nowTopPx: -1,
    HOURS: [8,9,10,11,12,13,14,15,16],
    MONTHS:   ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
    WEEKDAYS: ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'],
    DOWS: ['D','L','M','M','J','V','S'],

    init() {
      this._calcNowTop();
      setInterval(() => this._calcNowTop(), 60000);
    },

    get actividadesDelDia() {
      return this.eventos
        .filter(e => e.fecha === this.selectedDate)
        .sort((a,b) => a.hora_inicio.localeCompare(b.hora_inicio));
    },

    actividadesEnSlot(h) {
      return this.actividadesDelDia.filter(a => parseInt(a.hora_inicio.split(':')[0]) === h);
    },

    durStr(a) {
      const [hI, mI] = a.hora_inicio.split(':').map(Number);
      const [hF, mF] = a.hora_fin.split(':').map(Number);
      const mins = (hF * 60 + mF) - (hI * 60 + mI);
      if (mins <= 0) return '';
      const h = Math.floor(mins / 60), m = mins % 60;
      return h > 0 ? (m > 0 ? `${h}h ${m}min` : `${h}h`) : `${m}min`;
    },

    _calcNowTop() {
      const now = new Date(), h = now.getHours(), m = now.getMinutes();
      if (h < 8 || h > 16) { this.nowTopPx = -1; return; }
      this.nowTopPx = (h - 8) * SLOT_H + (m / 60) * SLOT_H;
    },

    navMes(delta) {
      let m = this.curMonth + delta, y = this.curYear;
      if (m < 0) { m = 11; y--; } if (m > 11) { m = 0; y++; }
      window.location.href = this.agendaUrl + '?anio=' + y + '&mes=' + (m + 1);
    },

    calCells() {
      const first       = new Date(this.curYear, this.curMonth, 1);
      const startDow    = first.getDay();
      const daysInMonth = new Date(this.curYear, this.curMonth + 1, 0).getDate();
      const daysPrev    = new Date(this.curYear, this.curMonth, 0).getDate();
      const cells = [];
      for (let i = startDow - 1; i >= 0; i--) {
        const y  = this.curMonth === 0 ? this.curYear - 1 : this.curYear;
        const mo = this.curMonth === 0 ? 11 : this.curMonth - 1;
        cells.push({ d: daysPrev - i, other: true, dateStr: this._p4(y)+'-'+this._p2(mo+1)+'-'+this._p2(daysPrev-i), hasEvt: false });
      }
      for (let d = 1; d <= daysInMonth; d++) {
        const ds = this._p4(this.curYear)+'-'+this._p2(this.curMonth+1)+'-'+this._p2(d);
        cells.push({ d, other: false, dateStr: ds, hasEvt: this.eventos.some(e => e.fecha === ds) });
      }
      let e2 = 1;
      while (cells.length < 42) {
        const y  = this.curMonth === 11 ? this.curYear + 1 : this.curYear;
        const mo = this.curMonth === 11 ? 0 : this.curMonth + 1;
        cells.push({ d: e2, other: true, dateStr: this._p4(y)+'-'+this._p2(mo+1)+'-'+this._p2(e2), hasEvt: false });
        e2++;
      }
      return cells;
    },
    _p2(n) { return String(n).padStart(2,'0'); },
    _p4(n) { return String(n).padStart(4,'0'); },
  };
}

// ── Aprobar / Rechazar aviso ──
let _avisoId = null, _actId = null, _accion = null;

function accionAviso(avisoId, actividadId, accion) {
  _avisoId = avisoId; _actId = actividadId; _accion = accion;
  const esAprobar   = accion === 'approve';
  const iconColor   = esAprobar ? '#2563EB' : '#DC2626';
  const iconClass   = esAprobar ? 'fa-calendar-check' : 'fa-calendar-xmark';
  const iconBg      = esAprobar ? 'rgba(37,99,235,.1)' : 'rgba(220,38,38,.1)';
  const accionLabel = esAprobar ? 'Aprobar sesión' : 'Rechazar sesión';
  const desc        = esAprobar
    ? 'La sesión individual será aprobada y aparecerá en la agenda.'
    : 'La sesión individual será rechazada y el terapeuta será notificado.';

  document.getElementById('avisoModalBody').innerHTML = `
    <div style="width:64px;height:64px;border-radius:50%;background:${iconBg};display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
      <i class="fas ${iconClass}" style="font-size:30px;color:${iconColor};"></i>
    </div>
    <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">${accionLabel}</h5>
    <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${desc}</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
      <button class="btn" style="background:#F3F4F6;color:#374151;font-weight:600;border-radius:10px;padding:8px 22px;font-size:13px;" data-bs-dismiss="modal">Cancelar</button>
      <button class="btn" style="background:${iconColor};color:#fff;font-weight:700;border-radius:10px;padding:8px 22px;font-size:13px;" onclick="confirmarAviso()">
        <i class="fas fa-check me-1"></i>Confirmar
      </button>
    </div>
  `;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('avisoModal')).show();
}

async function confirmarAviso() {
  const tpl = _accion === 'approve' ? APPROVE_TPL : REJECT_TPL;
  const url  = tpl.replace('__ID__', _actId);
  const res  = await fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });

  if (res.ok) {
    const esAprobar = _accion === 'approve';
    document.getElementById('avisoModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:${esAprobar ? 'rgba(22,163,74,.1)' : 'rgba(220,38,38,.1)'};display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas ${esAprobar ? 'fa-check-circle' : 'fa-times-circle'}" style="font-size:32px;color:${esAprobar ? '#16A34A' : '#DC2626'};"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">${esAprobar ? 'Sesión aprobada' : 'Sesión rechazada'}</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">
        ${esAprobar ? 'La sesión fue aprobada y ya aparece en la agenda clínica.' : 'La solicitud fue rechazada correctamente.'}
      </p>
      <button class="btn btn-primary-mk mt-4 px-5" onclick="cerrarYLimpiar()">Aceptar</button>
    `;
  } else {
    const data = await res.json().catch(() => ({}));
    document.getElementById('avisoModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-exclamation-triangle" style="font-size:32px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Ocurrió un error</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${data.error ?? 'No se pudo procesar la acción. Intenta de nuevo.'}</p>
      <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Cerrar</button>
    `;
  }
}

function cerrarYLimpiar(avisoId) {
  const id = avisoId ?? _avisoId;
  bootstrap.Modal.getInstance(document.getElementById('avisoModal')).hide();
  const row = document.getElementById('aviso-' + id);
  if (row) {
    row.style.transition = 'opacity .35s, max-height .35s';
    row.style.opacity = '0';
    setTimeout(() => {
      row.remove();
      const body  = document.getElementById('avisosBody');
      const badge = document.getElementById('avisoBadge');
      if (!body.querySelectorAll('.aviso-row').length) {
        body.innerHTML = `<div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
          <i class="fas fa-check-circle d-block mb-2" style="font-size:28px;color:#16A34A;"></i>Sin avisos pendientes.</div>`;
      }
      if (badge) {
        const n = parseInt(badge.textContent) - 1;
        n <= 0 ? badge.remove() : (badge.textContent = n);
      }
    }, 350);
  }
}

// ── Eliminar sesión directamente (jefe) ──
let _delActId = null;

function eliminarSesion(actividadId) {
  _delActId = actividadId;
  document.getElementById('deleteModalBody').innerHTML = `
    <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
      <i class="fas fa-trash-alt" style="font-size:28px;color:#DC2626;"></i>
    </div>
    <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Eliminar sesión</h5>
    <p style="color:#6B7280;font-size:13px;margin-bottom:0;">Esta acción eliminará la sesión del calendario clínico y notificará al equipo terapéutico.</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
      <button class="btn" style="background:#F3F4F6;color:#374151;font-weight:600;border-radius:10px;padding:8px 22px;font-size:13px;" data-bs-dismiss="modal">Cancelar</button>
      <button class="btn" style="background:#DC2626;color:#fff;font-weight:700;border-radius:10px;padding:8px 22px;font-size:13px;" onclick="confirmarEliminar()">
        <i class="fas fa-trash-alt me-1"></i>Eliminar
      </button>
    </div>
  `;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
}

async function confirmarEliminar() {
  const url = DELETE_TPL.replace('__ID__', _delActId);
  const res = await fetch(url, {
    method: 'DELETE',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  if (res.ok) {
    document.getElementById('deleteModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-check-circle" style="font-size:32px;color:#16A34A;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Sesión eliminada</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">La sesión fue eliminada y el equipo clínico fue notificado.</p>
      <button class="btn btn-primary-mk mt-4 px-5" onclick="cerrarDelete()">Aceptar</button>
    `;
  } else {
    const data = await res.json().catch(() => ({}));
    document.getElementById('deleteModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-exclamation-triangle" style="font-size:32px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Error</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${data.error ?? 'No se pudo eliminar. Intenta de nuevo.'}</p>
      <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Cerrar</button>
    `;
  }
}

function cerrarDelete() {
  bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
  location.reload();
}

// ── Aprobar / Rechazar solicitud de eliminación ──
let _elimAvisoId = null, _elimActId = null, _elimAccion = null;

function accionEliminacion(avisoId, actividadId, accion) {
  _elimAvisoId = avisoId; _elimActId = actividadId; _elimAccion = accion;
  const esAprobar  = accion === 'approve';
  const color      = esAprobar ? '#DC2626' : '#6B7280';
  const icon       = esAprobar ? 'fa-trash-alt' : 'fa-ban';
  const bg         = esAprobar ? 'rgba(220,38,38,.1)' : 'rgba(107,114,128,.1)';
  const label      = esAprobar ? 'Aprobar eliminación' : 'Rechazar solicitud';
  const desc       = esAprobar
    ? 'La sesión será eliminada del calendario y el equipo clínico será notificado.'
    : 'La solicitud de eliminación será rechazada y el terapeuta será notificado.';

  document.getElementById('avisoModalBody').innerHTML = `
    <div style="width:64px;height:64px;border-radius:50%;background:${bg};display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
      <i class="fas ${icon}" style="font-size:30px;color:${color};"></i>
    </div>
    <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">${label}</h5>
    <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${desc}</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
      <button class="btn" style="background:#F3F4F6;color:#374151;font-weight:600;border-radius:10px;padding:8px 22px;font-size:13px;" data-bs-dismiss="modal">Cancelar</button>
      <button class="btn" style="background:${color};color:#fff;font-weight:700;border-radius:10px;padding:8px 22px;font-size:13px;" onclick="confirmarEliminacion()">
        <i class="fas fa-check me-1"></i>Confirmar
      </button>
    </div>
  `;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('avisoModal')).show();
}

async function confirmarEliminacion() {
  const tpl = _elimAccion === 'approve' ? APPROVE_DEL_TPL : REJECT_DEL_TPL;
  const url = tpl.replace('__ID__', _elimActId);
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  if (res.ok) {
    const esAprobar = _elimAccion === 'approve';
    document.getElementById('avisoModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:${esAprobar ? 'rgba(22,163,74,.1)' : 'rgba(107,114,128,.1)'};display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas ${esAprobar ? 'fa-check-circle' : 'fa-ban'}" style="font-size:32px;color:${esAprobar ? '#16A34A' : '#6B7280'};"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">${esAprobar ? 'Sesión eliminada' : 'Solicitud rechazada'}</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">
        ${esAprobar ? 'La sesión fue eliminada y el equipo clínico fue notificado.' : 'La solicitud de eliminación fue rechazada.'}
      </p>
      <button class="btn btn-primary-mk mt-4 px-5" onclick="cerrarYLimpiar(${_elimAvisoId})">Aceptar</button>
    `;
  } else {
    const data = await res.json().catch(() => ({}));
    document.getElementById('avisoModalBody').innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-exclamation-triangle" style="font-size:32px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Ocurrió un error</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${data.error ?? 'No se pudo procesar la acción.'}</p>
      <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Cerrar</button>
    `;
  }
}

// ── KPI highlight ──
function hexToRgba(hex, a) {
  const r=parseInt(hex.slice(1,3),16), g=parseInt(hex.slice(3,5),16), b=parseInt(hex.slice(5,7),16);
  return `rgba(${r},${g},${b},${a})`;
}
document.querySelectorAll('.kpi-selectable').forEach(card => {
  card.addEventListener('click', function () {
    document.querySelectorAll('.kpi-selectable').forEach(c => {
      c.classList.remove('selected'); c.style.background = '';
      c.querySelector('.kpi-value') && (c.querySelector('.kpi-value').style.color = '');
    });
    const accent = this.dataset.accent;
    this.classList.add('selected');
    this.style.background = hexToRgba(accent, 0.10);
    if (this.querySelector('.kpi-value')) this.querySelector('.kpi-value').style.color = accent;
  });
});

// ── Polling: Notificaciones de ingreso de pacientes (home) ──
const HOME_NOTIF_JEFE_URL        = '{{ route('CLI.NotificacionesIngreso.pendientesJefe') }}';
const HOME_CONSEJEROS_URL        = '{{ route('CLI.NotificacionesIngreso.consejeros') }}';
const HOME_ASIGNAR_CONSEJERO_TPL = '{{ route('CLI.NotificacionesIngreso.asignarConsejero', ['id' => '__ID__']) }}';
const HOME_MARCAR_LEIDA_TPL      = '{{ route('CLI.NotificacionesIngreso.marcarLeida', ['id' => '__ID__']) }}';

let _homeAvisoIngresoId   = null;
let _homeAvisoConsejeroId = null;
let _homeConsejerosCargados = false;

async function homeCargarConsejeros() {
  if (_homeConsejerosCargados) return;
  try {
    const res  = await fetch(HOME_CONSEJEROS_URL, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    const sel  = document.getElementById('homeSelectConsejero');
    data.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id_usuario;
      opt.textContent = (c.nombre + (c.apellido ? ' ' + c.apellido : '')).trim();
      sel.appendChild(opt);
    });
    _homeConsejerosCargados = true;
  } catch {}
}

async function homePollNotificacionesIngreso() {
  try {
    const res   = await fetch(HOME_NOTIF_JEFE_URL, { headers: { Accept: 'application/json' } });
    const lista = await res.json();

    const proximamente = lista.filter(a => a.tipo === 'paciente_proximamente');
    const requeridos   = lista.filter(a => a.tipo === 'consejero_requerido');

    // 1° — Aviso informativo (etapa 6: paciente próximo a llegar)
    // Debe atenderse antes de que aparezca el modal bloqueante.
    if (proximamente.length) {
      const aviso = proximamente[0];
      if (aviso.id !== _homeAvisoIngresoId) {
        _homeAvisoIngresoId = aviso.id;
        document.getElementById('homeIngresoPendienteNombre').textContent = aviso.nombre_paciente;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalHomeIngresoPendiente')).show();
      }
      return; // No mostrar modal bloqueante hasta que este sea atendido
    }

    // 2° — Modal bloqueante (etapa 7: asignar consejero)
    // Solo aparece cuando ya no hay avisos de proximamente pendientes.
    if (requeridos.length) {
      const aviso = requeridos[0];
      const modalEl = document.getElementById('modalHomeConsejeroRequerido');
      if (!bootstrap.Modal.getInstance(modalEl)?._isShown) {
        _homeAvisoConsejeroId = aviso.id;
        document.getElementById('homeConsejeroNombrePaciente').textContent = aviso.nombre_paciente;
        document.getElementById('homeConsejeroError').style.display = 'none';
        document.getElementById('homeSelectConsejero').value = '';
        await homeCargarConsejeros();
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    }
  } catch {}
}

async function homeDismissIngresoPendiente() {
  bootstrap.Modal.getInstance(document.getElementById('modalHomeIngresoPendiente'))?.hide();
  if (_homeAvisoIngresoId) {
    const url = HOME_MARCAR_LEIDA_TPL.replace('__ID__', _homeAvisoIngresoId);
    await fetch(url, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': CSRF } }).catch(() => {});
    _homeAvisoIngresoId = null;
  }
}

async function homeEjecutarAsignarConsejero() {
  const consejeroId = document.getElementById('homeSelectConsejero').value;
  const errEl       = document.getElementById('homeConsejeroError');
  errEl.style.display = 'none';

  if (!consejeroId) {
    errEl.textContent = 'Debes seleccionar un consejero.';
    errEl.style.display = 'block';
    return;
  }

  const btn = document.getElementById('homeBtnAsignarConsejero');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Asignando...';

  const url = HOME_ASIGNAR_CONSEJERO_TPL.replace('__ID__', _homeAvisoConsejeroId);
  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ consejero_usuario_id: consejeroId }),
    });
    if (res.ok) {
      bootstrap.Modal.getInstance(document.getElementById('modalHomeConsejeroRequerido'))?.hide();
      _homeAvisoConsejeroId = null;
    } else {
      const data = await res.json().catch(() => ({}));
      errEl.textContent = data.error ?? 'Error al asignar. Intenta de nuevo.';
      errEl.style.display = 'block';
    }
  } catch {
    errEl.textContent = 'Error de conexión. Intenta de nuevo.';
    errEl.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Asignar y notificar';
  }
}

// Iniciar polling inmediatamente y cada 30 segundos
homePollNotificacionesIngreso();
setInterval(homePollNotificacionesIngreso, 30000);
</script>
@endpush