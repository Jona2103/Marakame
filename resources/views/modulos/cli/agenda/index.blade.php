@extends('layouts.clinical')
@section('title', 'Agendar Actividades')
@section('page-title', 'Agenda Clínica')

@push('styles')
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css'>
<style>
/* ── FullCalendar overrides ── */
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

/* ── KPI accents ── */
.kpi-card.kp-pending { border-left:3px solid #D97706; }
.kpi-card.kp-blue    { border-left:3px solid #2563EB; }

/* ── Solicitudes section ── */
.sol-section { margin-top: 20px; }
.sol-row { display:flex; align-items:flex-start; gap:14px; padding:14px 0; border-bottom:1px solid #F5F5F5; }
.sol-row:last-child { border-bottom:none; }
.sol-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:15px; background:rgba(37,99,235,.1); color:#2563EB; }
.sol-actions { display:flex; gap:6px; margin-top:8px; }
.btn-aprobar { background:#16A34A; color:#fff; border:none; border-radius:7px; padding:5px 14px; font-size:12px; font-weight:600; cursor:pointer; }
.btn-aprobar:hover { background:#138040; }
.btn-rechazar { background:transparent; color:#DC2626; border:1.5px solid #DC2626; border-radius:7px; padding:4px 14px; font-size:12px; font-weight:600; cursor:pointer; }
.btn-rechazar:hover { background:rgba(220,38,38,.08); }
</style>
@endpush

@section('content')

{{-- ── KPI Cards ── --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in" style="border-left:3px solid var(--mk-primary);">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-calendar-check"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-text-secondary);">HOY</span>
      </div>
      <div class="kpi-value">{{ $kpis['eventos_hoy'] }}</div>
      <div class="kpi-label">Actividades · {{ \Carbon\Carbon::today()->isoFormat('D MMM') }}</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1" style="border-left:3px solid #3E8E5E;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(62,142,94,.12);color:#3E8E5E;"><i class="fas fa-calendar-alt"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:#3E8E5E;">MES</span>
      </div>
      <div class="kpi-value">{{ $kpis['total_mes'] }}</div>
      <div class="kpi-label">Total del mes</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card kp-pending animate-in animate-delay-2">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(217,119,6,.12);color:#D97706;"><i class="fas fa-clock"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:#D97706;">PENDIENTES</span>
      </div>
      <div class="kpi-value">{{ $kpis['pendientes'] }}</div>
      <div class="kpi-label">Solicitudes por revisar</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card kp-blue animate-in animate-delay-3">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(37,99,235,.12);color:#2563EB;"><i class="fas fa-rotate-right"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:#2563EB;">RECURRENTES</span>
      </div>
      <div class="kpi-value" id="kpiRecurrentes">—</div>
      <div class="kpi-label">Actividades semanales</div>
    </div>
  </div>
</div>

{{-- ── Page Header ── --}}
<div class="page-header">
  <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-primary-mk" onclick="abrirModalNuevaActividad()">
      <i class="fas fa-plus me-2"></i>Nueva Actividad
    </button>
  </div>
</div>

{{-- ── Calendario FullCalendar ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-calendar-alt me-2" style="color:var(--mk-primary);"></i>
      Cronograma Clínico
    </h5>
    <span style="font-size:12px;color:var(--mk-text-secondary);">{{ now()->isoFormat('MMMM YYYY') }}</span>
  </div>
  <div class="card-body">
    <div id="calendarioAgenda"></div>
  </div>
</div>

{{-- ── Solicitudes Pendientes ── --}}
@if($kpis['pendientes'] > 0)
<div class="content-card animate-in" id="solCard">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-bell me-2" style="color:#D97706;"></i>
      Solicitudes Pendientes
      <span style="display:inline-flex;align-items:center;justify-content:center;background:#D97706;color:#fff;border-radius:50%;width:20px;height:20px;font-size:11px;font-weight:700;margin-left:6px;">{{ $kpis['pendientes'] }}</span>
    </h5>
    <span style="font-size:12px;color:var(--mk-text-secondary);">Sesiones individuales esperando aprobación</span>
  </div>
  <div class="card-body" style="padding:0 20px;" id="solBody">
    @foreach(json_decode($pendientesJson) as $s)
    <div class="sol-row" id="sol-{{ $s->id }}">
      <div class="sol-icon"><i class="fas fa-calendar-plus"></i></div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:13px;font-weight:700;color:var(--mk-text);">Solicitud de sesión individual</div>
        <div style="font-size:12px;color:var(--mk-text-secondary);margin-top:2px;">
          <strong>{{ $s->solicitante }}</strong> &nbsp;·&nbsp; {{ $s->hace }}
        </div>
        <div style="font-size:12px;font-weight:600;color:var(--mk-text);margin-top:4px;">"{{ $s->titulo }}"</div>
        @if($s->descripcion)
          <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">{{ $s->descripcion }}</div>
        @endif
        @if($s->actFecha)
          <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:4px;">
            <i class="fas fa-clock me-1"></i>{{ $s->actFecha }}
            @if($s->actHoraIni) · {{ $s->actHoraIni }} – {{ $s->actHoraFin }} @endif
          </div>
        @endif
        <div class="sol-actions">
          @if($s->referenciaId)
          <button class="btn-aprobar" onclick="accionSol({{ $s->id }}, {{ $s->referenciaId }}, 'approve')">
            <i class="fas fa-check me-1"></i>Aprobar
          </button>
          <button class="btn-rechazar" onclick="accionSol({{ $s->id }}, {{ $s->referenciaId }}, 'reject')">
            <i class="fas fa-times me-1"></i>Rechazar
          </button>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endif

{{-- ── Modal: detalle del día ── --}}
<div class="modal fade" id="modalDia" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:500px;">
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
        <button type="button" class="btn btn-primary-mk" id="btnNuevaActDia">
          <i class="fas fa-plus me-2"></i>Agregar Actividad
        </button>
      </div>
    </div>
  </div>
</div>

{{-- ── Modal: Nueva Actividad ── --}}
<div class="modal fade" id="modalActividad" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div style="background:linear-gradient(135deg,var(--mk-primary-dark),var(--mk-primary));padding:18px 20px;color:#fff;">
        <div class="d-flex align-items-center justify-content-between">
          <h6 style="font-weight:700;font-size:17px;margin:0;"><i class="fas fa-calendar-plus me-2"></i>Nueva Actividad</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <p style="font-size:12px;opacity:.8;margin:4px 0 0;" id="modalActSubtitle">Horario permitido: 08:00 – 16:00</p>
      </div>
      <div class="modal-body mk-form" style="padding:20px;display:flex;flex-direction:column;gap:16px;">

        <div>
          <label class="form-label">Título <span style="color:var(--mk-primary)">*</span></label>
          <input type="text" id="aTitulo" class="form-control" placeholder="Ej. Terapia grupal matutina">
        </div>

        <div class="row g-3">
          <div class="col-6">
            <label class="form-label">Tipo de sesión <span style="color:var(--mk-primary)">*</span></label>
            <select id="aTipoSesion" class="form-select">
              <option value="grupo">Grupal</option>
              <option value="individual">Individual</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Frecuencia <span style="color:var(--mk-primary)">*</span></label>
            <select id="aTipoEvento" class="form-select" onchange="toggleCampos()">
              <option value="recurrente">Semanal (recurrente)</option>
              <option value="puntual">Fecha específica</option>
            </select>
          </div>
        </div>

        <div id="campoRecurrente">
          <label class="form-label">Día de la semana <span style="color:var(--mk-primary)">*</span></label>
          <select id="aDiaSemana" class="form-select">
            <option value="1">Lunes</option><option value="2">Martes</option>
            <option value="3">Miércoles</option><option value="4">Jueves</option>
            <option value="5">Viernes</option><option value="6">Sábado</option>
            <option value="7">Domingo</option>
          </select>
        </div>

        <div id="campoPuntual" style="display:none;">
          <label class="form-label">Fecha <span style="color:var(--mk-primary)">*</span></label>
          <input type="date" id="aFecha" class="form-control">
        </div>

        <div class="row g-3">
          <div class="col-6">
            <label class="form-label">Hora inicio <span style="color:var(--mk-primary)">*</span></label>
            <input type="time" id="aHoraInicio" class="form-control" value="08:00" min="08:00" max="16:00">
          </div>
          <div class="col-6">
            <label class="form-label">Hora fin <span style="color:var(--mk-primary)">*</span></label>
            <input type="time" id="aHoraFin" class="form-control" value="09:00" min="08:00" max="16:00">
          </div>
        </div>

        <div>
          <label class="form-label">Descripción</label>
          <textarea id="aDescripcion" class="form-control" rows="2" placeholder="Notas adicionales (opcional)"></textarea>
        </div>

        <div>
          <label class="form-label">Color</label>
          <div class="d-flex gap-2 flex-wrap" id="colorPicker">
            @foreach(['#8B1A2B','#2563EB','#16A34A','#D97706','#9333EA','#0891B2','#be185d'] as $col)
            <button type="button" class="color-btn"
                    data-color="{{ $col }}"
                    style="width:28px;height:28px;border-radius:50%;background:{{ $col }};border:2px solid transparent;cursor:pointer;transition:border .15s;"
                    onclick="selectColor(this)"></button>
            @endforeach
          </div>
          <input type="hidden" id="aColor" value="#8B1A2B">
        </div>

        <div id="aError" class="alert alert-danger py-2 px-3 mb-0" style="font-size:12px;border-radius:8px;display:none;"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-outline-mk" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary-mk" id="btnGuardar">
          <i class="fas fa-check me-1"></i>Guardar actividad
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
const CSRF        = '{{ csrf_token() }}';
const EVENTOS_URL = '{{ route('CLI.Calendario.eventos') }}';
const STORE_URL   = '{{ route('CLI.Calendario.store') }}';
const DELETE_BASE = '{{ url('CLI/Calendario') }}';

let _calendar;
let _selectedDate = null;

document.addEventListener('DOMContentLoaded', function () {
  _calendar = new FullCalendar.Calendar(document.getElementById('calendarioAgenda'), {
    locale: 'es',
    initialView: 'dayGridMonth',
    height: 'auto',
    firstDay: 1,
    headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
    buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana' },
    events: function (info, success, fail) {
      fetch(EVENTOS_URL + '?start=' + info.startStr + '&end=' + info.endStr, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(r => r.json()).then(evts => {
        // Update recurrentes KPI
        const recurrentes = new Set();
        evts.forEach(e => { if (e.extendedProps?.tipo_evento === 'recurrente') recurrentes.add(e.extendedProps.actividadId); });
        document.getElementById('kpiRecurrentes').textContent = recurrentes.size;
        success(evts);
      }).catch(fail);
    },
    dateClick: function (info) { openDayModal(info.dateStr); },
    eventClick: function (info) {
      info.jsEvent.preventDefault();
      openDayModal(info.event.startStr.split('T')[0]);
    },
  });
  _calendar.render();

  // Set first color selected
  document.querySelector('#colorPicker .color-btn[data-color="#8B1A2B"]').style.borderColor = '#333';
});

// ── Day modal ──
function openDayModal(dateStr) {
  _selectedDate = dateStr;
  const d = new Date(dateStr + 'T12:00:00');
  const title = d.toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
  document.getElementById('modalDiaTitle').textContent = title.charAt(0).toUpperCase() + title.slice(1);
  document.getElementById('modalDiaSubtitle').textContent = d.toLocaleDateString('es-MX', { year: 'numeric' });

  const body = document.getElementById('modalDiaBody');
  body.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin" style="color:var(--mk-primary);font-size:18px;"></i></div>';
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDia')).show();

  const nextStr = nextDay(dateStr);
  fetch(EVENTOS_URL + '?start=' + dateStr + '&end=' + nextStr, {
    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  })
    .then(r => r.json())
    .then(events => {
      if (!events.length) {
        body.innerHTML = `<div class="text-center py-4" style="color:var(--mk-text-secondary);font-size:13px;">
          <i class="fas fa-calendar-day d-block mb-2" style="font-size:24px;color:#DEE2E6;"></i>
          Sin actividades para este día. Haz clic en "Agregar" para crear una.</div>`;
        return;
      }
      body.innerHTML = events
        .sort((a, b) => a.start.localeCompare(b.start))
        .map(e => `
          <div class="d-flex align-items-start gap-3 py-2 event-item" style="border-bottom:1px solid #F8F8F8;">
            <div style="width:10px;height:10px;border-radius:50%;background:${e.color};margin-top:4px;flex-shrink:0;"></div>
            <div style="flex:1;">
              <div style="font-size:13px;font-weight:600;">${e.title}
                ${e.extendedProps.tipo_evento === 'recurrente' ? '<span style="font-size:10px;background:rgba(139,26,43,.1);color:#8B1A2B;padding:1px 6px;border-radius:4px;margin-left:4px;font-weight:700;">Semanal</span>' : ''}
              </div>
              <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:1px;">
                ${timeStr(e.start)} – ${timeStr(e.end)} · <span style="text-transform:capitalize;">${e.extendedProps.tipo_sesion}</span>
              </div>
              ${e.extendedProps.descripcion ? `<div style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;">${e.extendedProps.descripcion}</div>` : ''}
            </div>
            <button type="button"
                    style="border:1px solid #DC2626;color:#DC2626;background:transparent;border-radius:6px;font-size:11px;padding:2px 8px;flex-shrink:0;cursor:pointer;"
                    onclick="deleteActividad(${e.extendedProps.actividadId}, '${e.extendedProps.tipo_evento}', '${e.title.replace(/'/g, "\\'")}')">
              <i class="fas fa-trash"></i>
            </button>
          </div>`).join('');
    })
    .catch(() => {
      body.innerHTML = '<div class="text-center py-3" style="font-size:13px;color:#DC2626;">Error al cargar actividades.</div>';
    });
}

// ── "Agregar" desde day modal ──
document.getElementById('btnNuevaActDia').addEventListener('click', function () {
  bootstrap.Modal.getInstance(document.getElementById('modalDia'))?.hide();
  if (_selectedDate) {
    document.getElementById('aFecha').value = _selectedDate;
    document.getElementById('aTipoEvento').value = 'puntual';
    toggleCampos();
  }
  abrirModalNuevaActividad();
});

function abrirModalNuevaActividad() {
  document.getElementById('aError').style.display = 'none';
  document.getElementById('aTitulo').value = '';
  document.getElementById('aDescripcion').value = '';
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalActividad')).show();
}

// ── Toggle recurrente/puntual ──
function toggleCampos() {
  const t = document.getElementById('aTipoEvento').value;
  document.getElementById('campoRecurrente').style.display = t === 'recurrente' ? '' : 'none';
  document.getElementById('campoPuntual').style.display    = t === 'puntual' ? '' : 'none';
}

// ── Color picker ──
function selectColor(btn) {
  document.querySelectorAll('#colorPicker .color-btn').forEach(b => b.style.borderColor = 'transparent');
  btn.style.borderColor = '#333';
  document.getElementById('aColor').value = btn.dataset.color;
}

// ── Guardar actividad ──
document.getElementById('btnGuardar').addEventListener('click', async function () {
  const titulo      = document.getElementById('aTitulo').value.trim();
  const tipoSesion  = document.getElementById('aTipoSesion').value;
  const tipoEvento  = document.getElementById('aTipoEvento').value;
  const diaSemana   = document.getElementById('aDiaSemana').value;
  const fecha       = document.getElementById('aFecha').value;
  const horaInicio  = document.getElementById('aHoraInicio').value;
  const horaFin     = document.getElementById('aHoraFin').value;
  const descripcion = document.getElementById('aDescripcion').value.trim();
  const color       = document.getElementById('aColor').value;
  const errEl       = document.getElementById('aError');
  errEl.style.display = 'none';

  if (!titulo || !horaInicio || !horaFin) {
    errEl.textContent = 'Completa los campos requeridos.'; errEl.style.display = 'block'; return;
  }
  if (tipoEvento === 'puntual' && !fecha) {
    errEl.textContent = 'Selecciona una fecha.'; errEl.style.display = 'block'; return;
  }

  const btn = this;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';

  const payload = { titulo, tipo_evento: tipoEvento, tipo_sesion: tipoSesion,
    hora_inicio: horaInicio, hora_fin: horaFin, descripcion, color };
  if (tipoEvento === 'recurrente') payload.dia_semana = parseInt(diaSemana);
  else payload.fecha = fecha;

  try {
    const res = await fetch(STORE_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify(payload),
    });
    const data = await res.json();
    if (!res.ok) {
      errEl.textContent = data.error ?? (data.errors ? Object.values(data.errors).flat().join(' ') : 'Error al guardar.');
      errEl.style.display = 'block'; return;
    }
    bootstrap.Modal.getInstance(document.getElementById('modalActividad'))?.hide();
    if (data.pendiente) {
      const banner = document.createElement('div');
      banner.className = 'alert alert-warning d-flex align-items-center gap-2 animate-in';
      banner.style.cssText = 'font-size:13px;border-radius:10px;margin-bottom:16px;';
      banner.innerHTML = '<i class="fas fa-hourglass-half flex-shrink-0"></i><span><strong>Sesión enviada al Jefe Clínico.</strong> Aparecerá en el calendario una vez aprobada.</span>';
      document.getElementById('calendarioAgenda').closest('.content-card').before(banner);
      setTimeout(() => banner.remove(), 6000);
    } else {
      _calendar.refetchEvents();
    }
  } catch {
    errEl.textContent = 'Error de conexión.'; errEl.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Guardar actividad';
  }
});

// ── Delete ──
async function deleteActividad(actividadId, tipoEvento, titulo) {
  const msg = tipoEvento === 'recurrente'
    ? `¿Eliminar "${titulo}"? Se eliminará de todos los días en que aparece.`
    : `¿Eliminar "${titulo}"?`;
  if (!confirm(msg)) return;

  const res = await fetch(DELETE_BASE + '/' + actividadId, {
    method: 'DELETE',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  if (res.ok) {
    bootstrap.Modal.getInstance(document.getElementById('modalDia'))?.hide();
    _calendar.refetchEvents();
  } else {
    const data = await res.json().catch(() => ({}));
    alert(data.error ?? 'Error al eliminar.');
  }
}

// ── Aprobar/Rechazar solicitud ──
async function accionSol(solId, actividadId, accion) {
  if (!confirm(`¿Deseas ${accion === 'approve' ? 'aprobar' : 'rechazar'} esta solicitud?`)) return;
  const res = await fetch(DELETE_BASE + '/' + actividadId + '/' + accion, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  if (res.ok) {
    const row = document.getElementById('sol-' + solId);
    if (row) { row.style.opacity = '0'; row.style.transition = 'opacity .3s'; setTimeout(() => { row.remove(); }, 300); }
    if (accion === 'approve') _calendar.refetchEvents();
  } else {
    const data = await res.json().catch(() => ({}));
    alert(data.error ?? 'Error.');
  }
}

function timeStr(iso) { return ((iso || '').split('T')[1] || '').substring(0, 5); }
function nextDay(ds) { const d = new Date(ds + 'T12:00:00'); d.setDate(d.getDate() + 1); return d.toISOString().split('T')[0]; }
</script>
@endpush