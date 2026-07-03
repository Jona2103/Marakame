@extends('layouts.clinical')
@section('title', 'Inicio')
@section('page-title', 'Portal Terapéutico')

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

/* ── Timeline ── */
.timeline-head { display:flex; align-items:flex-end; justify-content:space-between; padding:16px 22px; border-bottom:1px solid #F0F0F0; flex-wrap:wrap; gap:10px; }
.tl-date-num { font-size:46px; font-weight:800; line-height:1; color:var(--mk-primary-dark); }
.tl-weekday  { font-size:15px; font-weight:700; color:var(--mk-text); text-transform:capitalize; }
.tl-month    { font-size:11px; color:var(--mk-text-secondary); text-transform:uppercase; letter-spacing:1px; font-weight:500; margin-top:2px; }
.tl-meta     { display:flex; gap:8px; margin-top:8px; flex-wrap:wrap; }
.meta-pill   { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:20px; background:var(--mk-bg); color:var(--mk-text-secondary); }
.meta-pill.busy { background:rgba(139,26,43,.08); color:var(--mk-primary); }

.timeline-body { padding:8px 0 20px; overflow-y:auto; position:relative; max-height:520px; }
.tl-row  { display:grid; grid-template-columns:68px 1fr; min-height:72px; }
.tl-hour { padding:10px 10px 0 18px; font-size:11px; color:var(--mk-text-light); font-weight:600; text-align:right; border-right:1px solid #F0F0F0; letter-spacing:.5px; }
.tl-hour span { background:#fff; padding:0 4px; }
.tl-slot { padding:6px 16px 6px 14px; border-bottom:1px dashed #F0F0F0; display:flex; flex-direction:column; gap:5px; }
.tl-row:last-child .tl-slot { border-bottom:0; }

.now-line { position:absolute; left:56px; right:16px; height:0; border-top:2px solid var(--mk-primary); z-index:2; pointer-events:none; }
.now-line::before { content:''; position:absolute; left:-7px; top:-5px; width:10px; height:10px; border-radius:50%; background:var(--mk-primary); box-shadow:0 0 0 3px rgba(139,26,43,.2); }
.now-line::after  { content:'AHORA'; position:absolute; right:0; top:-18px; font-size:9px; font-weight:700; letter-spacing:1.5px; color:var(--mk-primary); background:#fff; padding:1px 6px; border-radius:4px; border:1px solid rgba(139,26,43,.2); }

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

/* ── Notificaciones ── */
.notif-row { display:flex; align-items:flex-start; gap:12px; padding:13px 0; border-bottom:1px solid #F5F5F5; }
.notif-row:last-child { border-bottom:none; }
.notif-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:14px; }
.notif-aprobado  { background:rgba(22,163,74,.12);  color:#16A34A; }
.notif-rechazado { background:rgba(220,38,38,.12);  color:#DC2626; }
.notif-pendiente { background:rgba(234,179,8,.12);  color:#CA8A04; }
.notif-title { font-size:12px; font-weight:700; color:var(--mk-text); margin-bottom:2px; }
.notif-meta  { font-size:11px; color:var(--mk-text-secondary); line-height:1.4; }
.notif-session { font-size:12px; font-weight:600; color:var(--mk-text); margin-top:3px; }
.btn-dismiss { margin-left:auto; background:none; border:none; color:var(--mk-text-secondary); font-size:15px; cursor:pointer; padding:0 3px; line-height:1; flex-shrink:0; }
.btn-dismiss:hover { color:var(--mk-text); }
.notif-fadeout { animation: nFadeOut .3s ease forwards; }
@keyframes nFadeOut { to { opacity:0; max-height:0; padding:0; margin:0; overflow:hidden; } }
.notif-eliminada { background:rgba(220,38,38,.1); color:#DC2626; }

/* ── Delete button on event cards ── */
.btn-del-appt { background:none; border:none; color:#DC2626; opacity:0; cursor:pointer; padding:4px 6px; border-radius:6px; transition:opacity .15s, background .15s; flex-shrink:0; align-self:center; }
.appt:hover .btn-del-appt { opacity:1; }
.btn-del-appt:hover { background:rgba(220,38,38,.1); }
</style>
@endpush

@section('content')

{{-- ── Header ── --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Bienvenido, {{ auth()->user()->name }}</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ config('roles.labels.' . (auth()->user()->personal?->rol_clave ?? ''), 'Terapeuta') }}
        &nbsp;·&nbsp; Departamento Clínico
      </p>
    </div>
    @canWrite
    <a href="{{ route('CLI.TerRequisiciones.create') }}" class="btn btn-outline-mk">
      <i class="fas fa-plus me-2"></i>Nueva Solicitud
    </a>
    @endcanWrite
  </div>
</div>

{{-- ── Agenda + Avisos ── --}}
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
        <div class="d-flex gap-2">
          @canWrite
          <button class="btn btn-sm btn-primary-mk" onclick="abrirNuevaSesion()"
                  style="font-size:11px;padding:5px 12px;">
            <i class="fas fa-plus me-1"></i>Nueva Sesión
          </button>
          @endcanWrite
          <a href="{{ route('CLI.Agenda.index') }}" class="btn btn-outline-mk btn-sm" style="font-size:11px;">
            <i class="fas fa-expand-alt me-1"></i>Ver completa
          </a>
        </div>
      </div>

      <div class="ag-grid">
        {{-- Mini calendario --}}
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

        {{-- Timeline del día --}}
        <div>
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
              </div>
            </div>
          </div>

          <div class="timeline-body" id="tlBody">
            <template x-if="selectedDate === hoy && nowTopPx >= 0">
              <div class="now-line" :style="'top:' + nowTopPx + 'px'"></div>
            </template>

            <template x-if="actividadesDelDia.length === 0">
              <div class="tl-empty">
                <i class="fas fa-moon"></i>
                <h5>Sin actividades</h5>
                <span style="font-size:12px;">No hay actividades programadas para este día.</span>
              </div>
            </template>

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
                              <span class="appt-badge b-rec"   x-show="a.tipo_evento === 'recurrente'">
                                <i class="fas fa-rotate-right me-1" style="font-size:8px;"></i>Semanal
                              </span>
                            </div>
                            <div class="appt-title" x-text="a.titulo"></div>
                          </div>
                          @canWrite
                          <button class="btn-del-appt" @click.stop="intentarEliminar(a.actividadId, a.creadoPor)" title="Eliminar sesión">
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
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── Panel de Avisos ── --}}
  <div class="col-lg-4">
    <div class="content-card animate-in">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-bell me-2" style="color:var(--mk-primary);"></i>
          Avisos
          @php $totalAvisos = $respuestas->count() + $sesionesPendientes->count(); @endphp
          @if($totalAvisos > 0)
            <span style="display:inline-flex;align-items:center;justify-content:center;background:#DC2626;color:#fff;border-radius:50%;width:20px;height:20px;font-size:11px;font-weight:700;margin-left:6px;">
              {{ $totalAvisos }}
            </span>
          @endif
        </h5>
        <button class="btn btn-outline-mk btn-sm" onclick="location.reload()">
          <i class="fas fa-rotate-right"></i>
        </button>
      </div>
      <div class="card-body" style="padding:0 18px;max-height:600px;overflow-y:auto;" id="avisosBody">

        {{-- Notificaciones pendientes (sesión nueva o solicitud de eliminación) --}}
        @foreach($sesionesPendientes as $pend)
        <div class="notif-row">
          <div class="notif-icon notif-pendiente">
            <i class="fas {{ $pend->tipo === 'solicitud_eliminacion' ? 'fa-trash-alt' : 'fa-hourglass-half' }}"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div class="notif-title">
              {{ $pend->tipo === 'solicitud_eliminacion' ? 'Solicitud de eliminación en espera' : 'Sesión en espera de aprobación' }}
            </div>
            <div class="notif-session">"{{ $pend->titulo }}"</div>
            <div class="notif-meta" style="margin-top:3px;">
              <i class="fas fa-clock me-1"></i>Enviada {{ $pend->created_at->diffForHumans() }}
            </div>
          </div>
        </div>
        @endforeach

        {{-- Respuestas del jefe (aprobadas / rechazadas / informativas) --}}
        @foreach($respuestas as $resp)
        @php
          $esAprobado   = $resp->estatus === 'aprobado';
          $esRechazado  = $resp->estatus === 'rechazado';
          $esEliminada  = $resp->tipo === 'sesion_eliminada';
        @endphp
        <div class="notif-row" id="notif-{{ $resp->id }}">
          @if($esEliminada)
            <div class="notif-icon notif-eliminada"><i class="fas fa-trash-alt"></i></div>
          @elseif($esAprobado)
            <div class="notif-icon notif-aprobado"><i class="fas fa-check"></i></div>
          @else
            <div class="notif-icon notif-rechazado"><i class="fas fa-times"></i></div>
          @endif
          <div style="flex:1;min-width:0;">
            <div class="notif-title" style="color:{{ $esEliminada ? '#DC2626' : ($esAprobado ? '#16A34A' : '#DC2626') }};">
              @if($esEliminada) Sesión eliminada
              @elseif($esAprobado) Sesión aprobada
              @else Sesión rechazada
              @endif
            </div>
            <div class="notif-session">"{{ $resp->titulo }}"</div>
            <div class="notif-meta" style="margin-top:3px;">
              @if($esEliminada)
                {{ $resp->descripcion ?? 'El Jefe Clínico eliminó esta sesión del calendario.' }}
              @elseif($resp->atendidoPor)
                Por {{ $resp->atendidoPor->name }}
                @if($resp->atendido_en)
                  · {{ $resp->atendido_en->isoFormat('D MMM [a las] H:mm') }}
                @endif
              @endif
            </div>
          </div>
          <button class="btn-dismiss"
                  onclick="marcarLeida({{ $resp->id }}, '{{ route('CLI.Notificaciones.leer', $resp) }}')"
                  title="Marcar como leída">
            <i class="fas fa-times"></i>
          </button>
        </div>
        @endforeach

        @if($totalAvisos === 0)
        <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
          <i class="fas fa-check-circle d-block mb-2" style="font-size:28px;color:#16A34A;"></i>
          Sin avisos pendientes.
        </div>
        @endif

      </div>
    </div>
  </div>

</div>{{-- /row --}}

{{-- Modal: sesión del jefe (info only) --}}
<div class="modal fade" id="modalDelInfo" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-5">
        <div style="width:60px;height:60px;border-radius:50%;background:rgba(234,179,8,.12);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fas fa-lock" style="font-size:26px;color:#CA8A04;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Sesión del Jefe Clínico</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">Solo el Jefe Clínico puede eliminar esta sesión. Si necesitas que se elimine, comunícalo directamente con él.</p>
        <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Entendido</button>
      </div>
    </div>
  </div>
</div>

{{-- Modal: solicitar eliminación al jefe --}}
<div class="modal fade" id="modalDelReq" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-5" id="delReqBody">
        <div style="width:60px;height:60px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fas fa-trash-alt" style="font-size:26px;color:#DC2626;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Solicitar eliminación</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">El Jefe Clínico debe aprobar la eliminación de esta sesión. ¿Deseas enviar la solicitud?</p>
        <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
          <button class="btn" style="background:#F3F4F6;color:#374151;font-weight:600;border-radius:10px;padding:8px 22px;font-size:13px;" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn" style="background:#DC2626;color:#fff;font-weight:700;border-radius:10px;padding:8px 22px;font-size:13px;" onclick="confirmarSolicitudEliminacion()">
            <i class="fas fa-paper-plane me-1"></i>Enviar solicitud
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal: nueva sesión individual --}}
<div class="modal fade" id="modalSesion" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-header" style="border-bottom:1px solid #F0F0F0;padding:16px 20px;">
        <h6 class="modal-title fw-bold mb-0">Nueva Sesión Individual</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:16px 20px;">
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Paciente *</label>
          <select id="sExpedienteId" class="form-select">
            <option value="">— Seleccionar paciente —</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Título *</label>
          <input type="text" id="sTitulo" class="form-control" placeholder="Ej. Sesión individual con paciente">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Fecha *</label>
          <input type="date" id="sFecha" class="form-control" value="{{ $hoyStr }}" min="{{ $hoyStr }}">
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Hora inicio *</label>
            <input type="time" id="sHoraInicio" class="form-control" min="08:00" max="16:00" value="08:00">
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Hora fin *</label>
            <input type="time" id="sHoraFin" class="form-control" min="08:00" max="16:00" value="09:00">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Descripción</label>
          <textarea id="sDescripcion" class="form-control" rows="2" placeholder="Notas adicionales (opcional)"></textarea>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-outline-mk" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary-mk" id="btnGuardarSesion">
          <i class="fas fa-paper-plane me-2"></i>Enviar al Jefe Clínico
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Modal: Error --}}
<div class="modal fade" id="modalError" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-5">
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
          <i class="fas fa-exclamation-triangle" style="font-size:28px;color:#DC2626;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:10px;">Error</h5>
        <p id="modalErrorMsg" style="color:#6B7280;font-size:13px;margin-bottom:0;"></p>
        <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

@if(auth()->user()->personal?->rol_clave === 'consejero_asignado')
{{-- Modal: Ir a admisiones a recibir paciente --}}
<div class="modal fade" id="modalIrAdmisiones" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);border-top:4px solid var(--mk-primary);">
      <div class="modal-body text-center p-4">
        <div style="width:68px;height:68px;border-radius:50%;background:rgba(139,26,43,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fas fa-walking" style="font-size:30px;color:var(--mk-primary);"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:6px;">¡Ve a Admisiones!</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:10px;">El Jefe Clínico te asigna para recibir a un paciente:</p>
        <div id="admisionNombrePaciente" style="font-size:17px;font-weight:700;color:var(--mk-primary);background:rgba(139,26,43,.06);border-radius:10px;padding:10px 16px;margin-bottom:16px;"></div>
        <p style="color:#374151;font-size:13px;font-weight:600;margin-bottom:0;">Dirígete al Departamento de Admisiones para acompañar al paciente en su ingreso.</p>
        <button class="btn btn-primary-mk mt-4 px-5" id="btnDismissAdmision" onclick="dismissAdmision()">
          <i class="fas fa-check me-2"></i>Entendido, voy ahora
        </button>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
const CSRF          = '{{ csrf_token() }}';
const STORE_URL     = '{{ route('CLI.Calendario.store') }}';
const PACIENTES_URL = '{{ route('CLI.Calendario.pacientes') }}';
const REQ_DEL_TPL   = '{{ route("CLI.Calendario.requestDelete", ["actividad" => "__ID__"]) }}';
const MI_UUID       = '{{ $miUuid }}';

// Load patients for the session modal
(async () => {
  try {
    const res  = await fetch(PACIENTES_URL, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    const sel  = document.getElementById('sExpedienteId');
    sel.innerHTML = '<option value="">— Seleccionar paciente —</option>' +
      data.map(p => `<option value="${p.UUID}" data-nombre="${p.nombre}">${p.nombre}</option>`).join('');
    sel.addEventListener('change', function () {
      if (this.value) {
        const nombre  = this.options[this.selectedIndex].dataset.nombre ?? this.options[this.selectedIndex].text;
        const tituloEl = document.getElementById('sTitulo');
        if (!tituloEl.value || tituloEl.value.startsWith('Sesión con ')) {
          tituloEl.value = 'Sesión con ' + nombre;
        }
      }
    });
  } catch {}
})();
const SLOT_H    = 72;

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

function mostrarError(msg) {
  document.getElementById('modalErrorMsg').textContent = msg;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalError')).show();
}

function abrirNuevaSesion() {
  document.getElementById('sExpedienteId').value = '';
  document.getElementById('sTitulo').value = '';
  document.getElementById('sDescripcion').value = '';
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSesion')).show();
}

document.getElementById('btnGuardarSesion').addEventListener('click', async function () {
  const expedienteId = document.getElementById('sExpedienteId').value;
  const titulo       = document.getElementById('sTitulo').value.trim();
  const fecha        = document.getElementById('sFecha').value;
  const horaInicio   = document.getElementById('sHoraInicio').value;
  const horaFin      = document.getElementById('sHoraFin').value;
  const descripcion  = document.getElementById('sDescripcion').value.trim();
  if (!expedienteId) {
    mostrarError('Debes seleccionar un paciente antes de continuar.');
    return;
  }
  if (!titulo) {
    mostrarError('El título de la sesión es obligatorio.');
    return;
  }
  if (!fecha || !horaInicio || !horaFin) {
    mostrarError('Completa todos los campos requeridos antes de enviar.');
    return;
  }
  const hoy = new Date().toISOString().split('T')[0];
  if (fecha < hoy) {
    mostrarError('No puedes registrar sesiones en fechas pasadas.');
    return;
  }
  const [hi, hm] = horaInicio.split(':').map(Number);
  const [fi, fm] = horaFin.split(':').map(Number);
  const minI = hi * 60 + hm, minF = fi * 60 + fm;
  if (minI < 8 * 60) {
    mostrarError('La hora de inicio no puede ser antes de las 08:00.');
    return;
  }
  if (minF > 16 * 60) {
    mostrarError('La hora de fin no puede pasar de las 16:00.');
    return;
  }
  if (minF <= minI) {
    mostrarError('La hora de fin debe ser posterior a la hora de inicio.');
    return;
  }
  if (minF - minI < 30) {
    mostrarError('La sesión debe durar al menos 30 minutos.');
    return;
  }

  const btn = this;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando...';

  try {
    const res = await fetch(STORE_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ titulo, tipo_evento: 'puntual', tipo_sesion: 'individual', fecha, hora_inicio: horaInicio, hora_fin: horaFin, descripcion, expediente_id: expedienteId }),
    });

    const data = await res.json();
    if (!res.ok) {
      bootstrap.Modal.getInstance(document.getElementById('modalSesion'))?.hide();
      const msg = data.error ?? data.message ?? (data.errors ? Object.values(data.errors).flat().join(' ') : 'Error al guardar. Intenta de nuevo.');
      mostrarError(msg);
      return;
    }

    bootstrap.Modal.getInstance(document.getElementById('modalSesion'))?.hide();

    // Add pending notification to the avisos panel immediately
    const body = document.getElementById('avisosBody');
    const empty = body.querySelector('.text-center');
    if (empty) empty.remove();

    const card = document.createElement('div');
    card.className = 'notif-row';
    card.innerHTML = `
      <div class="notif-icon notif-pendiente"><i class="fas fa-hourglass-half"></i></div>
      <div style="flex:1;min-width:0;">
        <div class="notif-title">Sesión en espera de aprobación</div>
        <div class="notif-session">"${titulo}"</div>
        <div class="notif-meta" style="margin-top:3px;"><i class="fas fa-clock me-1"></i>Enviada hace un momento</div>
      </div>`;
    body.prepend(card);

    document.getElementById('sTitulo').value = '';
    document.getElementById('sDescripcion').value = '';
  } catch {
    bootstrap.Modal.getInstance(document.getElementById('modalSesion'))?.hide();
    mostrarError('Error de conexión. Intenta de nuevo.');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Enviar al Jefe Clínico';
  }
});

// ── Eliminar sesión: flujo diferenciado por creador ──
let _reqDelActId = null;

function intentarEliminar(actividadId, creadoPor) {
  if (creadoPor !== MI_UUID) {
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDelInfo')).show();
  } else {
    _reqDelActId = actividadId;
    document.getElementById('delReqBody').innerHTML = `
      <div style="width:60px;height:60px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fas fa-trash-alt" style="font-size:26px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Solicitar eliminación</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">El Jefe Clínico debe aprobar la eliminación de esta sesión. ¿Deseas enviar la solicitud?</p>
      <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
        <button class="btn" style="background:#F3F4F6;color:#374151;font-weight:600;border-radius:10px;padding:8px 22px;font-size:13px;" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn" style="background:#DC2626;color:#fff;font-weight:700;border-radius:10px;padding:8px 22px;font-size:13px;" onclick="confirmarSolicitudEliminacion()">
          <i class="fas fa-paper-plane me-1"></i>Enviar solicitud
        </button>
      </div>
    `;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDelReq')).show();
  }
}

async function confirmarSolicitudEliminacion() {
  const url = REQ_DEL_TPL.replace('__ID__', _reqDelActId);
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  if (res.ok) {
    const data = await res.json();
    document.getElementById('delReqBody').innerHTML = `
      <div style="width:60px;height:60px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fas fa-check-circle" style="font-size:28px;color:#16A34A;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">${data.yaEnviado ? 'Solicitud ya enviada' : 'Solicitud enviada'}</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">
        ${data.yaEnviado
          ? 'Ya habías solicitado eliminar esta sesión. El Jefe Clínico aún no ha respondido.'
          : 'Tu solicitud fue enviada al Jefe Clínico. Te notificaremos cuando responda.'}
      </p>
      <button class="btn btn-primary-mk mt-4 px-4" data-bs-dismiss="modal">Aceptar</button>
    `;
  } else {
    const data = await res.json().catch(() => ({}));
    document.getElementById('delReqBody').innerHTML = `
      <div style="width:60px;height:60px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fas fa-exclamation-triangle" style="font-size:28px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Error</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${data.error ?? 'No se pudo enviar la solicitud.'}</p>
      <button class="btn btn-primary-mk mt-4 px-4" data-bs-dismiss="modal">Cerrar</button>
    `;
  }
}

async function marcarLeida(id, url) {
  const el = document.getElementById('notif-' + id);
  if (!el) return;
  el.classList.add('notif-fadeout');
  await new Promise(r => setTimeout(r, 300));
  el.remove();
  fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }).catch(() => {});
  const body = document.getElementById('avisosBody');
  if (!body.querySelector('.notif-row')) {
    body.innerHTML = `<div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
      <i class="fas fa-check-circle d-block mb-2" style="font-size:28px;color:#16A34A;"></i>Sin avisos pendientes.</div>`;
  }
}

@if(auth()->user()->personal?->rol_clave === 'consejero_asignado')
// ── Polling: notificación de ir a admisiones para consejero ──
const NOTIF_CONSEJERO_URL = '{{ route('CLI.NotificacionesIngreso.pendientesConsejero') }}';
const MARCAR_LEIDA_INGRESO_TPL = '{{ route('CLI.NotificacionesIngreso.marcarLeida', ['id' => '__ID__']) }}';

let _avisoAdmisionId = null;

async function pollNotificacionesConsejero() {
  try {
    const res   = await fetch(NOTIF_CONSEJERO_URL, { headers: { Accept: 'application/json' } });
    const lista = await res.json();
    if (!lista.length) return;

    const aviso = lista[0];
    if (aviso.id === _avisoAdmisionId) return; // ya mostrado

    _avisoAdmisionId = aviso.id;
    document.getElementById('admisionNombrePaciente').textContent = aviso.nombre_paciente;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalIrAdmisiones')).show();
  } catch {}
}

async function dismissAdmision() {
  bootstrap.Modal.getInstance(document.getElementById('modalIrAdmisiones'))?.hide();
  if (_avisoAdmisionId) {
    const url = MARCAR_LEIDA_INGRESO_TPL.replace('__ID__', _avisoAdmisionId);
    await fetch(url, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': CSRF } }).catch(() => {});
    _avisoAdmisionId = null;
  }
}

document.addEventListener('DOMContentLoaded', function () {
  pollNotificacionesConsejero();
  setInterval(pollNotificacionesConsejero, 30000);
});
@endif
</script>
@endpush
