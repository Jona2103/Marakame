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
.sol-icon-eliminacion { background:rgba(220,38,38,.1) !important; color:#DC2626 !important; }
.btn-eliminar-danger { background:#DC2626 !important; }
.btn-eliminar-danger:hover { background:#b91c1c !important; }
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
    @canWrite
    <button type="button" class="btn btn-primary-mk" onclick="abrirModalNuevaActividad()">
      <i class="fas fa-plus me-2"></i>Nueva Actividad
    </button>
    @endcanWrite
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
    @php $esElim = ($s->tipo ?? '') === 'solicitud_eliminacion'; @endphp
    <div class="sol-row" id="sol-{{ $s->id }}">
      <div class="sol-icon {{ $esElim ? 'sol-icon-eliminacion' : '' }}">
        <i class="fas {{ $esElim ? 'fa-trash-alt' : 'fa-calendar-plus' }}"></i>
      </div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:13px;font-weight:700;color:var(--mk-text);">
          {{ $esElim ? 'Solicitud de eliminación' : 'Solicitud de sesión individual' }}
        </div>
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
          <button class="btn-aprobar{{ $esElim ? ' btn-eliminar-danger' : '' }}"
                  onclick="accionSol({{ $s->id }}, {{ $s->referenciaId }}, 'approve', '{{ $s->tipo }}')">
            <i class="fas fa-check me-1"></i>{{ $esElim ? 'Aprobar eliminación' : 'Aprobar' }}
          </button>
          <button class="btn-rechazar"
                  onclick="accionSol({{ $s->id }}, {{ $s->referenciaId }}, 'reject', '{{ $s->tipo }}')">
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
        @canWrite
        <button type="button" class="btn btn-primary-mk" id="btnNuevaActDia">
          <i class="fas fa-plus me-2"></i>Agregar Actividad
        </button>
        @endcanWrite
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
            <select id="aTipoSesion" class="form-select" onchange="toggleTipoSesion()">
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

        {{-- Patient selector (individual sessions) --}}
        <div id="campoExpediente" style="display:none;">
          <label class="form-label">Paciente <span style="color:var(--mk-primary)">*</span></label>
          <select id="aExpedienteId" class="form-select">
            <option value="">— Seleccionar paciente —</option>
          </select>
          <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:4px;">
            <i class="fas fa-info-circle me-1"></i>El título se completará automáticamente al elegir paciente.
          </div>
        </div>

        {{-- Therapist multi-select (grupo + jefe only) --}}
        <div id="campoTerapeutas" style="display:none;">
          <label class="form-label">Terapeutas asignados</label>
          <div id="terapeutasList"
               style="max-height:150px;overflow-y:auto;border:1px solid #E5E7EB;border-radius:8px;padding:8px;display:flex;flex-direction:column;gap:4px;">
            <div style="color:#999;font-size:12px;text-align:center;padding:8px;">Cargando terapeutas…</div>
          </div>
          <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:4px;">
            <i class="fas fa-info-circle me-1"></i>Se validará que ninguno tenga conflicto de horario.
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
          <input type="date" id="aFecha" class="form-control" min="{{ date('Y-m-d') }}">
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

{{-- ── Modal: Eliminar sesión (body dinámico, igual a home) ── --}}
<div class="modal fade" id="modalConfirmDel" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-5" id="delModalBody"></div>
    </div>
  </div>
</div>

{{-- ── Modal: Confirmar acción sobre solicitud ── --}}
<div class="modal fade" id="modalConfirmSol" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-header" style="border-bottom:1px solid #F0F0F0;padding:16px 20px;">
        <h6 class="modal-title fw-bold mb-0">
          <i class="fas fa-question-circle me-2" style="color:#D97706;"></i>Confirmar acción
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:20px;">
        <p style="font-size:13px;color:var(--mk-text);margin:0;" id="confirmSolMsg"></p>
        <div class="alert alert-danger py-2 px-3 mt-3 mb-0" style="font-size:12px;border-radius:8px;display:none;" id="confirmSolError"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-outline-mk" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" id="btnConfirmSol"
                style="color:#fff;border:none;border-radius:8px;padding:7px 18px;font-size:13px;font-weight:600;cursor:pointer;"
                onclick="ejecutarSol()">
        </button>
      </div>
    </div>
  </div>
</div>

{{-- ── Modal: Error ── --}}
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

{{-- ── Modal: Éxito al guardar actividad ── --}}
<div class="modal fade" id="modalGuardarOk" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-5" id="guardarOkBody"></div>
    </div>
  </div>
</div>

@if($esJefe)
{{-- ── Modal: Paciente próximo a ingresar (etapa 6) ── --}}
<div class="modal fade" id="modalIngresoPendiente" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-body text-center p-4">
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(217,119,6,.12);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fas fa-user-clock" style="font-size:28px;color:#D97706;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:6px;">Paciente próximo a ingresar</h5>
        <p id="ingresoPendienteNombre" style="font-size:15px;font-weight:600;color:var(--mk-primary);margin-bottom:6px;"></p>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">El aspirante ha agendado su cita de ingreso y está en proceso de documentación.</p>
        <button class="btn btn-primary-mk mt-4 px-5" onclick="dismissIngresoPendiente()">Entendido</button>
      </div>
    </div>
  </div>
</div>

{{-- ── Modal: Consejero requerido en admisiones (etapa 7) ── --}}
<div class="modal fade" id="modalConsejeroRequerido" tabindex="-1" data-bs-backdrop="static">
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
            <div id="consejeroNombrePaciente" style="font-size:16px;font-weight:700;color:var(--mk-text);margin-top:2px;"></div>
            <div style="font-size:12px;color:#6B7280;margin-top:3px;">
              <i class="fas fa-map-marker-alt me-1"></i>Se encuentra en el Departamento de Admisiones
            </div>
          </div>
        </div>
        <label class="form-label fw-semibold mb-1" style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;">Asignar consejero para recibir al paciente *</label>
        <select id="selectConsejero" class="form-select mb-2">
          <option value="">— Seleccionar consejero —</option>
        </select>
        <div id="consejeroError" class="alert alert-danger py-2 px-3" style="font-size:12px;border-radius:8px;display:none;"></div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F0F0F0;padding:12px 20px;">
        <button type="button" class="btn btn-primary-mk" id="btnAsignarConsejero" onclick="ejecutarAsignarConsejero()">
          <i class="fas fa-paper-plane me-2"></i>Asignar y notificar
        </button>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>
<script>
const CSRF            = '{{ csrf_token() }}';
const EVENTOS_URL     = '{{ route('CLI.Calendario.eventos') }}';
const STORE_URL       = '{{ route('CLI.Calendario.store') }}';
const PACIENTES_URL   = '{{ route('CLI.Calendario.pacientes') }}';
const TERAPEUTAS_URL  = '{{ route('CLI.Calendario.terapeutas') }}';
const DIRECTOR_READONLY = {{ auth()->user()->role === 'director' ? 'true' : 'false' }};
const DELETE_TPL      = '{{ route("CLI.Calendario.destroy",       ["actividad" => "__ID__"]) }}';
const APPROVE_TPL     = '{{ route("CLI.Calendario.approve",       ["actividad" => "__ID__"]) }}';
const REJECT_TPL      = '{{ route("CLI.Calendario.reject",        ["actividad" => "__ID__"]) }}';
const APPROVE_DEL_TPL = '{{ route("CLI.Calendario.approveDelete", ["actividad" => "__ID__"]) }}';
const REJECT_DEL_TPL  = '{{ route("CLI.Calendario.rejectDelete",  ["actividad" => "__ID__"]) }}';
const ES_JEFE         = {{ $esJefe ? 'true' : 'false' }};
const ES_TERAPEUTA    = {{ $esTerapeuta ? 'true' : 'false' }};

let _pacientes = [], _terapeutas = [];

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

  // Role-based form setup
  const tipoSesionSel = document.getElementById('aTipoSesion');
  if (ES_TERAPEUTA) {
    tipoSesionSel.value = 'individual';
    tipoSesionSel.disabled = true;
  }
  toggleTipoSesion();

  // Pre-load catalogs
  cargarPacientes();
  if (ES_JEFE) cargarTerapeutas();

  // Auto-fill title when patient is selected
  document.getElementById('aExpedienteId').addEventListener('change', function () {
    if (this.value) {
      const nombre = this.options[this.selectedIndex].dataset.nombre ?? this.options[this.selectedIndex].text;
      const tituloEl = document.getElementById('aTitulo');
      if (!tituloEl.value || tituloEl.value.startsWith('Sesión con ')) {
        tituloEl.value = 'Sesión con ' + nombre;
      }
    }
  });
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
              ${e.extendedProps.paciente_nombre ? `<div style="font-size:11px;color:#2563EB;margin-top:2px;"><i class="fas fa-user me-1"></i>${e.extendedProps.paciente_nombre}</div>` : ''}
              ${e.extendedProps.descripcion ? `<div style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;">${e.extendedProps.descripcion}</div>` : ''}
            </div>
            ${!DIRECTOR_READONLY ? `<button type="button"
                    style="border:1px solid #DC2626;color:#DC2626;background:transparent;border-radius:6px;font-size:11px;padding:2px 8px;flex-shrink:0;cursor:pointer;"
                    onclick="deleteActividad(${e.extendedProps.actividadId}, '${e.extendedProps.tipo_evento}', '${e.title.replace(/'/g, "\\'")}')">
              <i class="fas fa-trash"></i>
            </button>` : ''}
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

function mostrarError(msg) {
  document.getElementById('modalErrorMsg').textContent = msg;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalError')).show();
}

function toggleTipoSesion() {
  const tipo = document.getElementById('aTipoSesion').value;
  document.getElementById('campoExpediente').style.display  = tipo === 'individual' ? '' : 'none';
  document.getElementById('campoTerapeutas').style.display  = (tipo === 'grupo' && ES_JEFE) ? '' : 'none';
}

async function cargarPacientes() {
  try {
    const res = await fetch(PACIENTES_URL, { headers: { Accept: 'application/json' } });
    _pacientes = await res.json();
    const sel = document.getElementById('aExpedienteId');
    sel.innerHTML = '<option value="">— Seleccionar paciente —</option>' +
      _pacientes.map(p => `<option value="${p.UUID}" data-nombre="${p.nombre}">${p.nombre}</option>`).join('');
  } catch {}
}

async function cargarTerapeutas() {
  try {
    const res = await fetch(TERAPEUTAS_URL, { headers: { Accept: 'application/json' } });
    _terapeutas = await res.json();
    const list = document.getElementById('terapeutasList');
    if (!_terapeutas.length) {
      list.innerHTML = '<div style="color:#999;font-size:12px;text-align:center;padding:8px;">Sin terapeutas registrados.</div>';
      return;
    }
    list.innerHTML = _terapeutas.map(t => `
      <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding:4px 6px;border-radius:6px;transition:background .1s;">
        <input type="checkbox" class="ter-check" value="${t.id}"
               style="width:14px;height:14px;cursor:pointer;accent-color:var(--mk-primary);">
        <span style="flex:1;">${t.nombre}${t.apellido ? ' ' + t.apellido : ''}</span>
        <span style="font-size:10px;color:#999;">${t.rol_clave.replace(/_/g,' ')}</span>
      </label>`).join('');
  } catch {}
}

function abrirModalNuevaActividad() {
  document.getElementById('aError').style.display = 'none';
  document.getElementById('aTitulo').value = '';
  document.getElementById('aDescripcion').value = '';
  document.getElementById('aExpedienteId').value = '';
  document.querySelectorAll('.ter-check').forEach(c => c.checked = false);
  const tipoSesionSel = document.getElementById('aTipoSesion');
  if (ES_TERAPEUTA) {
    tipoSesionSel.value = 'individual';
    tipoSesionSel.disabled = true;
  }
  toggleTipoSesion();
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

  if (!titulo) {
    mostrarError('El título de la sesión es obligatorio.'); return;
  }
  if (!horaInicio || !horaFin) {
    mostrarError('Indica la hora de inicio y fin de la sesión.'); return;
  }
  if (tipoEvento === 'puntual' && !fecha) {
    mostrarError('Selecciona una fecha para la sesión.'); return;
  }
  if (tipoEvento === 'puntual' && fecha) {
    const hoy = new Date().toISOString().split('T')[0];
    if (fecha < hoy) {
      mostrarError('No puedes registrar sesiones en fechas pasadas.'); return;
    }
  }
  if (horaInicio && horaFin) {
    const [hi, hm] = horaInicio.split(':').map(Number);
    const [fi, fm] = horaFin.split(':').map(Number);
    const minI = hi * 60 + hm, minF = fi * 60 + fm;
    if (minI < 8 * 60) {
      mostrarError('La hora de inicio no puede ser antes de las 08:00.'); return;
    }
    if (minF > 16 * 60) {
      mostrarError('La hora de fin no puede pasar de las 16:00.'); return;
    }
    if (minF <= minI) {
      mostrarError('La hora de fin debe ser posterior a la hora de inicio.'); return;
    }
    if (minF - minI < 30) {
      mostrarError('La sesión debe durar al menos 30 minutos.'); return;
    }
  }

  const btn = this;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';

  const expedienteId  = document.getElementById('aExpedienteId').value;
  const terapeutasIds = Array.from(document.querySelectorAll('.ter-check:checked')).map(c => parseInt(c.value));

  // Therapist must pick a patient
  if (ES_TERAPEUTA && tipoSesion === 'individual' && !expedienteId) {
    errEl.textContent = 'Debes seleccionar un paciente.'; errEl.style.display = 'block'; return;
  }

  const payload = { titulo, tipo_evento: tipoEvento, tipo_sesion: tipoSesion,
    hora_inicio: horaInicio, hora_fin: horaFin, descripcion, color };
  if (tipoEvento === 'recurrente') payload.dia_semana = parseInt(diaSemana);
  else payload.fecha = fecha;
  if (tipoSesion === 'individual' && expedienteId) payload.expediente_id = expedienteId;
  if (tipoSesion === 'grupo' && terapeutasIds.length) payload.terapeutas_ids = terapeutasIds;

  try {
    const res = await fetch(STORE_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify(payload),
    });
    const data = await res.json();
    if (!res.ok) {
      const msg = data.error ?? (data.errors ? Object.values(data.errors).flat().join(' ') : 'Error al guardar.');
      bootstrap.Modal.getInstance(document.getElementById('modalActividad'))?.hide();
      mostrarError(msg);
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById('modalActividad'))?.hide();
    if (data.pendiente) {
      document.getElementById('guardarOkBody').innerHTML = `
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(217,119,6,.12);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
          <i class="fas fa-hourglass-half" style="font-size:28px;color:#D97706;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Solicitud enviada</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">Tu sesión fue enviada al Jefe Clínico. Aparecerá en el calendario una vez aprobada.</p>
        <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Aceptar</button>`;
    } else {
      document.getElementById('guardarOkBody').innerHTML = `
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
          <i class="fas fa-check-circle" style="font-size:32px;color:#16A34A;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Actividad registrada</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">La actividad fue agregada correctamente al calendario clínico.</p>
        <button class="btn btn-primary-mk mt-4 px-5" onclick="cerrarGuardarOk()">Aceptar</button>`;
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalGuardarOk')).show();
  } catch {
    bootstrap.Modal.getInstance(document.getElementById('modalActividad'))?.hide();
    mostrarError('Error de conexión. Intenta de nuevo.');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Guardar actividad';
  }
});

// ── Delete ──
let _pendingDeleteId = null;

function deleteActividad(actividadId, tipoEvento, titulo) {
  _pendingDeleteId = actividadId;
  const msg = tipoEvento === 'recurrente'
    ? `¿Eliminar "<strong>${titulo}</strong>"? Se eliminará de todos los días en que aparece.`
    : `¿Eliminar "<strong>${titulo}</strong>"?`;
  document.getElementById('delModalBody').innerHTML = `
    <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
      <i class="fas fa-trash-alt" style="font-size:28px;color:#DC2626;"></i>
    </div>
    <h5 style="font-weight:700;color:#111827;margin-bottom:10px;">Eliminar sesión</h5>
    <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${msg}</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;">
      <button class="btn btn-outline-mk" data-bs-dismiss="modal">Cancelar</button>
      <button style="background:#DC2626;color:#fff;border:none;border-radius:8px;padding:8px 22px;font-size:13px;font-weight:700;cursor:pointer;" onclick="ejecutarDelete()">
        <i class="fas fa-trash me-1"></i>Eliminar
      </button>
    </div>`;
  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalConfirmDel')).show();
}

async function ejecutarDelete() {
  const body = document.getElementById('delModalBody');
  body.innerHTML = `<div class="py-3"><i class="fas fa-spinner fa-spin" style="font-size:32px;color:var(--mk-primary);"></i></div>`;

  const url = DELETE_TPL.replace('__ID__', _pendingDeleteId);
  const res = await fetch(url, {
    method: 'DELETE',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });

  if (res.ok) {
    body.innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-check-circle" style="font-size:32px;color:#16A34A;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Sesión eliminada</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">La sesión fue eliminada y el equipo clínico fue notificado.</p>
      <button class="btn btn-primary-mk mt-4 px-5" onclick="cerrarModalDel()">Aceptar</button>`;
  } else {
    const data = await res.json().catch(() => ({}));
    body.innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
        <i class="fas fa-exclamation-triangle" style="font-size:32px;color:#DC2626;"></i>
      </div>
      <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Error</h5>
      <p style="color:#6B7280;font-size:13px;margin-bottom:0;">${data.error ?? 'No se pudo eliminar. Intenta de nuevo.'}</p>
      <button class="btn btn-outline-mk mt-4 px-5" data-bs-dismiss="modal">Cerrar</button>`;
  }
}

function cerrarModalDel() {
  bootstrap.Modal.getInstance(document.getElementById('modalConfirmDel'))?.hide();
  bootstrap.Modal.getInstance(document.getElementById('modalDia'))?.hide();
  _calendar.refetchEvents();
}

// ── Aprobar/Rechazar solicitud ──
let _pendingSolId = null, _pendingSolActividadId = null, _pendingSolAccion = null, _pendingSolTipo = null;

function accionSol(solId, actividadId, accion, tipo) {
  _pendingSolId = solId;
  _pendingSolActividadId = actividadId;
  _pendingSolAccion = accion;
  _pendingSolTipo = tipo;

  const esAprobacion  = accion === 'approve';
  const esEliminacion = tipo === 'solicitud_eliminacion';

  let msg;
  if (esEliminacion && esAprobacion)
    msg = '¿Confirmas aprobar la <strong>eliminación</strong> de esta sesión? La acción no se puede deshacer.';
  else if (esEliminacion)
    msg = '¿Confirmas <strong>rechazar</strong> la solicitud de eliminación?';
  else if (esAprobacion)
    msg = '¿Confirmas <strong>aprobar</strong> esta solicitud de sesión individual?';
  else
    msg = '¿Confirmas <strong>rechazar</strong> esta solicitud de sesión individual?';

  document.getElementById('confirmSolMsg').innerHTML = msg;
  document.getElementById('confirmSolError').style.display = 'none';

  const btnConfirm = document.getElementById('btnConfirmSol');
  if (esEliminacion && esAprobacion) {
    btnConfirm.style.background = '#DC2626';
    btnConfirm.innerHTML = '<i class="fas fa-trash me-1"></i>Aprobar eliminación';
  } else if (esAprobacion) {
    btnConfirm.style.background = '#16A34A';
    btnConfirm.innerHTML = '<i class="fas fa-check me-1"></i>Aprobar';
  } else {
    btnConfirm.style.background = '#DC2626';
    btnConfirm.innerHTML = '<i class="fas fa-times me-1"></i>Rechazar';
  }

  bootstrap.Modal.getOrCreateInstance(document.getElementById('modalConfirmSol')).show();
}

async function ejecutarSol() {
  const errEl = document.getElementById('confirmSolError');
  errEl.style.display = 'none';
  const btn = document.getElementById('btnConfirmSol');
  btn.disabled = true;
  const origHtml = btn.innerHTML;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Procesando...';

  let url;
  if (_pendingSolTipo === 'solicitud_eliminacion') {
    url = (_pendingSolAccion === 'approve' ? APPROVE_DEL_TPL : REJECT_DEL_TPL).replace('__ID__', _pendingSolActividadId);
  } else {
    url = (_pendingSolAccion === 'approve' ? APPROVE_TPL : REJECT_TPL).replace('__ID__', _pendingSolActividadId);
  }

  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
  });
  btn.disabled = false;
  btn.innerHTML = origHtml;

  if (res.ok) {
    bootstrap.Modal.getInstance(document.getElementById('modalConfirmSol'))?.hide();
    const row = document.getElementById('sol-' + _pendingSolId);
    if (row) { row.style.opacity = '0'; row.style.transition = 'opacity .3s'; setTimeout(() => row.remove(), 300); }
    if (_pendingSolAccion === 'approve') _calendar.refetchEvents();
  } else {
    const data = await res.json().catch(() => ({}));
    bootstrap.Modal.getInstance(document.getElementById('modalConfirmSol'))?.hide();
    mostrarError(data.error ?? 'Error al procesar la solicitud.');
  }
}

function cerrarGuardarOk() {
  bootstrap.Modal.getInstance(document.getElementById('modalGuardarOk'))?.hide();
  _calendar.refetchEvents();
}

function timeStr(iso) { return ((iso || '').split('T')[1] || '').substring(0, 5); }
function nextDay(ds) { const d = new Date(ds + 'T12:00:00'); d.setDate(d.getDate() + 1); return d.toISOString().split('T')[0]; }

@if($esJefe)
// ── Polling: Notificaciones de ingreso de pacientes ──
const NOTIF_JEFE_URL        = '{{ route('CLI.NotificacionesIngreso.pendientesJefe') }}';
const CONSEJEROS_URL        = '{{ route('CLI.NotificacionesIngreso.consejeros') }}';
const ASIGNAR_CONSEJERO_TPL = '{{ route('CLI.NotificacionesIngreso.asignarConsejero', ['id' => '__ID__']) }}';
const MARCAR_LEIDA_TPL      = '{{ route('CLI.NotificacionesIngreso.marcarLeida', ['id' => '__ID__']) }}';

let _avisoIngresoQueue = [];
let _avisoConsejeroId  = null;
let _consejerosCargados = false;

async function cargarConsejeros() {
  if (_consejerosCargados) return;
  try {
    const res  = await fetch(CONSEJEROS_URL, { headers: { Accept: 'application/json' } });
    const data = await res.json();
    const sel  = document.getElementById('selectConsejero');
    data.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id_usuario;
      opt.textContent = (c.nombre + (c.apellido ? ' ' + c.apellido : '')).trim();
      sel.appendChild(opt);
    });
    _consejerosCargados = true;
  } catch {}
}

async function pollNotificacionesIngreso() {
  try {
    const res   = await fetch(NOTIF_JEFE_URL, { headers: { Accept: 'application/json' } });
    const lista = await res.json();

    // Separar por tipo
    const proximamente  = lista.filter(a => a.tipo === 'paciente_proximamente');
    const requeridos    = lista.filter(a => a.tipo === 'consejero_requerido');

    // Mostrar primero "consejero_requerido" (bloqueante)
    if (requeridos.length && !bootstrap.Modal.getInstance(document.getElementById('modalConsejeroRequerido'))?.isShown) {
      const aviso = requeridos[0];
      _avisoConsejeroId = aviso.id;
      document.getElementById('consejeroNombrePaciente').textContent = aviso.nombre_paciente;
      document.getElementById('consejeroError').style.display = 'none';
      document.getElementById('selectConsejero').value = '';
      await cargarConsejeros();
      bootstrap.Modal.getOrCreateInstance(document.getElementById('modalConsejeroRequerido')).show();
      return; // no mostrar el de proximamente mientras el modal requerido está abierto
    }

    // Mostrar "paciente_proximamente" (informativo)
    if (proximamente.length) {
      const aviso = proximamente[0];
      _avisoIngresoQueue = proximamente;
      document.getElementById('ingresoPendienteNombre').textContent = aviso.nombre_paciente;
      bootstrap.Modal.getOrCreateInstance(document.getElementById('modalIngresoPendiente')).show();
    }
  } catch {}
}

async function dismissIngresoPendiente() {
  bootstrap.Modal.getInstance(document.getElementById('modalIngresoPendiente'))?.hide();
  if (_avisoIngresoQueue.length) {
    const url = MARCAR_LEIDA_TPL.replace('__ID__', _avisoIngresoQueue[0].id);
    await fetch(url, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': CSRF } });
    _avisoIngresoQueue = [];
  }
}

async function ejecutarAsignarConsejero() {
  const consejeroId = document.getElementById('selectConsejero').value;
  const errEl       = document.getElementById('consejeroError');
  errEl.style.display = 'none';

  if (!consejeroId) {
    errEl.textContent = 'Debes seleccionar un consejero.';
    errEl.style.display = 'block';
    return;
  }

  const btn = document.getElementById('btnAsignarConsejero');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Asignando...';

  const url = ASIGNAR_CONSEJERO_TPL.replace('__ID__', _avisoConsejeroId);
  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ consejero_usuario_id: consejeroId }),
    });
    if (res.ok) {
      bootstrap.Modal.getInstance(document.getElementById('modalConsejeroRequerido'))?.hide();
      _avisoConsejeroId = null;
      // Mostrar confirmación
      document.getElementById('guardarOkBody').innerHTML = `
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
          <i class="fas fa-check-circle" style="font-size:32px;color:#16A34A;"></i>
        </div>
        <h5 style="font-weight:700;color:#111827;margin-bottom:8px;">Consejero notificado</h5>
        <p style="color:#6B7280;font-size:13px;margin-bottom:0;">El consejero fue asignado y recibirá una notificación para ir a admisiones.</p>
        <button class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Aceptar</button>`;
      bootstrap.Modal.getOrCreateInstance(document.getElementById('modalGuardarOk')).show();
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

// Iniciar polling cada 30 segundos
document.addEventListener('DOMContentLoaded', function () {
  pollNotificacionesIngreso();
  setInterval(pollNotificacionesIngreso, 30000);
});
@endif
</script>
@endpush