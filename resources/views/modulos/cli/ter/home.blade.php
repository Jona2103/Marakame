@extends('layouts.clinical')
@section('title', 'Inicio')
@section('page-title', 'Portal Terapéutico')

@push('styles')
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css'>
<style>
.resp-card {
  display:flex; align-items:flex-start; gap:14px;
  padding:14px 16px; border-radius:12px; margin-bottom:10px;
  animation: fadeInDown .35s ease;
}
.resp-aprobado { background:rgba(22,163,74,.08); border:1.5px solid rgba(22,163,74,.25); }
.resp-rechazado { background:rgba(239,68,68,.08); border:1.5px solid rgba(239,68,68,.25); }
.resp-icon { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:15px; }
.resp-icon-aprobado { background:rgba(22,163,74,.15); color:#16A34A; }
.resp-icon-rechazado { background:rgba(239,68,68,.15); color:#DC2626; }
.resp-title { font-size:13px; font-weight:700; }
.resp-meta { font-size:11px; color:var(--mk-text-secondary); margin-top:2px; }
.resp-close { margin-left:auto; background:none; border:none; color:var(--mk-text-secondary); font-size:16px; cursor:pointer; padding:0 4px; line-height:1; flex-shrink:0; }
.resp-close:hover { color:var(--mk-text); }
@keyframes fadeInDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
.resp-fadeout { animation: fadeOut .3s ease forwards; }
@keyframes fadeOut { to { opacity:0; transform:translateY(-8px); height:0; margin:0; padding:0; overflow:hidden; } }
</style>
<style>
.fc .fc-toolbar-title { font-size:15px; font-weight:700; color:var(--mk-text); }
.fc .fc-button-primary {
  background:var(--mk-primary); border-color:var(--mk-primary);
  font-size:12px; padding:5px 12px; border-radius:8px;
}
.fc .fc-button-primary:hover,
.fc .fc-button-primary:not(:disabled):active,
.fc .fc-button-primary:focus { background:#7a1624 !important; border-color:#7a1624 !important; box-shadow:none !important; }
.fc .fc-button-primary:not(:disabled).fc-button-active { background:#7a1624; border-color:#7a1624; }
.fc .fc-daygrid-day.fc-day-today { background:rgba(139,26,43,.06); }
.fc .fc-daygrid-day-number { font-size:12px; font-weight:600; color:var(--mk-text); }
.fc .fc-col-header-cell-cushion { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary); text-decoration:none; }
.fc .fc-event { border:none; font-size:11px; font-weight:600; padding:1px 5px; border-radius:4px; cursor:pointer; }
.fc .fc-daygrid-day { cursor:pointer; }
.fc .fc-daygrid-day:hover { background:rgba(139,26,43,.04); }
.fc-day-event-dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Bienvenido, {{ auth()->user()->name }}</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ auth()->user()->personal?->rol_clave ? config('roles.labels.' . auth()->user()->personal->rol_clave, 'Terapeuta') : 'Terapeuta' }}
        &nbsp;·&nbsp; Departamento Clínico
      </p>
    </div>
    <a href="{{ route('CLI.TerRequisiciones.create') }}" class="btn btn-outline-mk">
      <i class="fas fa-plus me-2"></i>Nueva Solicitud
    </a>
  </div>
</div>

{{-- Respuestas del jefe clínico a solicitudes de sesión --}}
@if($respuestas->isNotEmpty())
<div id="respuestasContainer">
  @foreach($respuestas as $resp)
  @php $esAprobado = $resp->estatus === 'aprobado'; @endphp
  <div class="resp-card {{ $esAprobado ? 'resp-aprobado' : 'resp-rechazado' }}" id="resp-{{ $resp->id }}">
    <div class="resp-icon {{ $esAprobado ? 'resp-icon-aprobado' : 'resp-icon-rechazado' }}">
      <i class="fas {{ $esAprobado ? 'fa-check' : 'fa-times' }}"></i>
    </div>
    <div style="flex:1;min-width:0;">
      <div class="resp-title">
        Tu sesión <em>"{{ $resp->titulo }}"</em> fue
        <strong style="color:{{ $esAprobado ? '#16A34A' : '#DC2626' }};">
          {{ $esAprobado ? 'aprobada' : 'rechazada' }}
        </strong>
      </div>
      <div class="resp-meta">
        @if($resp->atendidoPor)
          Por {{ $resp->atendidoPor->name }}
          @if($resp->atendido_en)
            · {{ $resp->atendido_en->isoFormat('D MMM YYYY [a las] H:mm') }}
          @endif
        @endif
        @if($resp->descripcion)
          &nbsp;·&nbsp;{{ $resp->descripcion }}
        @endif
      </div>
    </div>
    <button class="resp-close"
            onclick="cerrarRespuesta({{ $resp->id }}, '{{ route('CLI.Notificaciones.leer', $resp) }}')"
            title="Marcar como leída">
      <i class="fas fa-times"></i>
    </button>
  </div>
  @endforeach
</div>
@endif

<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-calendar-alt me-2" style="color:var(--mk-primary);"></i>
      Calendario de Actividades
    </h5>
    <span style="font-size:12px;color:var(--mk-text-secondary);">{{ now()->isoFormat('MMMM YYYY') }}</span>
  </div>
  <div class="card-body">
    <div id="calendario"></div>
  </div>
</div>

{{-- Modal: detalle del día --}}
<div class="modal fade" id="modalDia" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-header" style="border-bottom:1px solid #F0F0F0;padding:16px 20px;">
        <div>
          <h6 class="modal-title fw-bold mb-0" id="modalDiaTitle">Actividades del día</h6>
          <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;" id="modalDiaSubtitle"></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalDiaBody" style="padding:16px 20px;min-height:80px;"></div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-outline-mk" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary-mk" id="btnAgregarSesion">
          <i class="fas fa-plus me-2"></i>Agregar Sesión Individual
        </button>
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
          <label class="form-label fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Título *</label>
          <input type="text" id="sTitulo" class="form-control"
                 placeholder="Ej. Sesión individual con paciente">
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
          <textarea id="sDescripcion" class="form-control" rows="2"
                    placeholder="Notas adicionales (opcional)"></textarea>
        </div>
        <div id="sError" class="alert alert-danger py-2 px-3 mb-0"
             style="font-size:12px;border-radius:8px;display:none;"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-outline-mk" id="btnVolverDia">Volver</button>
        <button type="button" class="btn btn-primary-mk" id="btnGuardarSesion">
          <i class="fas fa-save me-2"></i>Guardar
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>
<script>
const CSRF = '{{ csrf_token() }}';
const EVENTOS_URL = '{{ route('CLI.Calendario.eventos') }}';
const STORE_URL   = '{{ route('CLI.Calendario.store') }}';

async function cerrarRespuesta(id, url) {
  const el = document.getElementById('resp-' + id);
  if (!el) return;
  el.classList.add('resp-fadeout');
  await new Promise(r => setTimeout(r, 300));
  el.remove();
  const container = document.getElementById('respuestasContainer');
  if (container && !container.querySelector('.resp-card')) container.remove();
  fetch(url, {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
  }).catch(() => {});
}

let _calendar;
let _selectedDate = null;

document.addEventListener('DOMContentLoaded', function () {
  _calendar = new FullCalendar.Calendar(document.getElementById('calendario'), {
    locale: 'es',
    initialView: 'dayGridMonth',
    height: 'auto',
    firstDay: 1,
    headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
    buttonText: { today: 'Hoy' },
    events: function (info, success, fail) {
      fetch(EVENTOS_URL + '?start=' + info.startStr + '&end=' + info.endStr, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(r => r.json()).then(success).catch(fail);
    },
    dateClick: function (info) { openDayModal(info.dateStr); },
    eventClick: function (info) {
      info.jsEvent.preventDefault();
      openDayModal(info.event.startStr.split('T')[0]);
    },
  });
  _calendar.render();
});

function openDayModal(dateStr) {
  _selectedDate = dateStr;

  const d = new Date(dateStr + 'T12:00:00');
  const title = d.toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
  document.getElementById('modalDiaTitle').textContent = title.charAt(0).toUpperCase() + title.slice(1);
  document.getElementById('modalDiaSubtitle').textContent = d.toLocaleDateString('es-MX', { year: 'numeric' });

  const body = document.getElementById('modalDiaBody');
  body.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin" style="color:var(--mk-primary);font-size:18px;"></i></div>';

  const nextStr = nextDay(dateStr);
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDia')).show();

  fetch(EVENTOS_URL + '?start=' + dateStr + '&end=' + nextStr, {
    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  })
    .then(r => r.json())
    .then(events => {
      if (!events.length) {
        body.innerHTML = `
          <div class="text-center py-4" style="color:var(--mk-text-secondary);font-size:13px;">
            <i class="fas fa-calendar-day d-block mb-2" style="font-size:24px;color:#DEE2E6;"></i>
            Sin actividades programadas para este día.
          </div>`;
        return;
      }
      body.innerHTML = events
        .sort((a, b) => a.start.localeCompare(b.start))
        .map(e => `
        <div class="d-flex align-items-start gap-3 py-2" style="border-bottom:1px solid #F8F8F8;">
          <div style="width:10px;height:10px;border-radius:50%;background:${e.color};margin-top:4px;flex-shrink:0;"></div>
          <div style="flex:1;">
            <div style="font-size:13px;font-weight:600;">${e.title}</div>
            <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:1px;">
              ${timeStr(e.start)} – ${timeStr(e.end)}
              &nbsp;·&nbsp;
              <span style="text-transform:capitalize;">${e.extendedProps.tipo_sesion}</span>
            </div>
            ${e.extendedProps.descripcion ? `<div style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;">${e.extendedProps.descripcion}</div>` : ''}
          </div>
        </div>`).join('');
    })
    .catch(() => {
      body.innerHTML = '<div class="text-center py-3" style="font-size:13px;color:#DC2626;">Error al cargar actividades.</div>';
    });
}

document.getElementById('btnAgregarSesion').addEventListener('click', function () {
  bootstrap.Modal.getInstance(document.getElementById('modalDia'))?.hide();
  document.getElementById('sError').style.display = 'none';
  document.getElementById('sTitulo').value = '';
  document.getElementById('sDescripcion').value = '';
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSesion')).show();
});

document.getElementById('btnVolverDia').addEventListener('click', function () {
  bootstrap.Modal.getInstance(document.getElementById('modalSesion'))?.hide();
  if (_selectedDate) openDayModal(_selectedDate);
});

document.getElementById('btnGuardarSesion').addEventListener('click', async function () {
  const titulo      = document.getElementById('sTitulo').value.trim();
  const horaInicio  = document.getElementById('sHoraInicio').value;
  const horaFin     = document.getElementById('sHoraFin').value;
  const descripcion = document.getElementById('sDescripcion').value.trim();
  const errEl       = document.getElementById('sError');
  errEl.style.display = 'none';

  if (!titulo || !horaInicio || !horaFin) {
    errEl.textContent = 'Completa los campos requeridos.';
    errEl.style.display = 'block';
    return;
  }

  const btn = this;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';

  try {
    const res = await fetch(STORE_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF,
      },
      body: JSON.stringify({
        titulo,
        tipo_evento: 'puntual',
        tipo_sesion: 'individual',
        fecha: _selectedDate,
        hora_inicio: horaInicio,
        hora_fin: horaFin,
        descripcion,
      }),
    });

    const data = await res.json();
    if (!res.ok) {
      errEl.textContent = data.error ?? 'Error al guardar.';
      errEl.style.display = 'block';
      return;
    }

    bootstrap.Modal.getInstance(document.getElementById('modalSesion'))?.hide();
    if (data.pendiente) {
      // Show pending confirmation banner
      const banner = document.createElement('div');
      banner.className = 'alert alert-warning d-flex align-items-center gap-2 animate-in';
      banner.style.cssText = 'font-size:13px;border-radius:10px;margin-bottom:16px;';
      banner.innerHTML = '<i class="fas fa-hourglass-half flex-shrink-0"></i><span><strong>Sesión enviada al Jefe Clínico.</strong> Aparecerá en el calendario una vez que sea aprobada.</span>';
      document.querySelector('#calendario').closest('.content-card').before(banner);
      setTimeout(() => banner.remove(), 6000);
    } else {
      _calendar.refetchEvents();
    }
  } catch {
    errEl.textContent = 'Error de conexión.';
    errEl.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-save me-2"></i>Guardar';
  }
});

function timeStr(iso) {
  const t = (iso || '').split('T')[1] || '';
  return t.substring(0, 5);
}

function nextDay(dateStr) {
  const d = new Date(dateStr + 'T12:00:00');
  d.setDate(d.getDate() + 1);
  return d.toISOString().split('T')[0];
}
</script>
@endpush