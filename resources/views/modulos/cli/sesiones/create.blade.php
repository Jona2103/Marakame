@extends('layouts.clinical')
@section('title', 'Nueva Sesión Terapéutica')
@section('page-title', 'Sesión de Terapia')

@push('styles')
<style>
  .ctx-bar {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: 12px; margin-bottom: 20px;
  }
  .ctx-patient-name { font-size: 17px; font-weight: 700; color: var(--mk-text); line-height: 1.2; }
  .ctx-patient-id   { font-size: 12px; color: var(--mk-text-secondary); margin-top: 2px; }
  .ctx-meta { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
  .ctx-meta-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--mk-text-secondary); }
  .ctx-meta-item i { color: var(--mk-primary); }
  .ctx-meta-sep { width: 1px; height: 18px; background: #DEE2E6; }

  .editor-title-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
  .editor-title { font-size: 20px; font-weight: 700; color: var(--mk-text); margin: 0; }
  .session-badge { font-size: 11px; font-weight: 700; letter-spacing: .5px; color: var(--mk-text-secondary); }

  /* ── Area pills (tab selector) ── */
  .area-section { margin-bottom: 20px; }
  .area-label { font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--mk-text-secondary); margin-bottom: 10px; display: block; }
  .area-pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .area-pill {
    padding: 8px 20px; border-radius: 8px;
    border: 1.5px solid #DEE2E6; background: transparent;
    font-size: 13px; font-weight: 500; color: var(--mk-text-secondary);
    cursor: pointer; transition: all .15s;
  }
  .area-pill:hover { border-color: var(--mk-primary); color: var(--mk-primary); }
  .area-pill.active { background: var(--mk-primary); border-color: var(--mk-primary); color: #fff; font-weight: 600; }

  /* ── Tipo pills ── */
  .tipo-section { margin-bottom: 20px; }
  .tipo-label { font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--mk-text-secondary); margin-bottom: 10px; display: block; }
  .tipo-pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .tipo-pill {
    padding: 7px 16px; border-radius: 6px;
    border: 1.5px solid #DEE2E6; background: transparent;
    font-size: 12px; font-weight: 500; color: var(--mk-text-secondary);
    cursor: pointer; transition: all .15s;
  }
  .tipo-pill:hover { border-color: var(--mk-primary); color: var(--mk-primary); }
  .tipo-pill.active { background: var(--mk-primary); border-color: var(--mk-primary); color: #fff; font-weight: 600; }

  /* ── Info row ── */
  .info-row { display: flex; gap: 0; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #F0F0F0; }
  .info-col { flex: 1; padding: 0 20px; }
  .info-col:first-child { padding-left: 0; }
  .info-col + .info-col { border-left: 1px solid #E9ECEF; }
  .info-label { font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--mk-text-secondary); margin-bottom: 6px; display: block; }
  .info-input { font-size: 14px; font-weight: 500; color: var(--mk-text); border: none; background: transparent; padding: 0; width: 100%; outline: none; cursor: pointer; }
  .info-input:focus { color: var(--mk-primary); }

  /* ── Text areas ── */
  .field-label { font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--mk-text-secondary); margin-bottom: 8px; display: block; }
  .mk-input {
    width: 100%; border: 1.5px solid #E9ECEF; border-radius: 10px;
    padding: 12px 14px; font-size: 13px; font-family: inherit; color: var(--mk-text);
    outline: none; transition: border-color .2s; background: #fff;
  }
  .mk-input:focus { border-color: var(--mk-primary); }
  .mk-textarea { background: #F9F6F0; min-height: 150px; resize: vertical; line-height: 1.7; }
  .mk-textarea:focus { background: #fff; }

  .editor-footer { display: flex; justify-content: flex-end; align-items: center; gap: 16px; margin-top: 24px; }

  /* ── Prev panel ── */
  .prev-panel { position: sticky; top: 80px; overflow: hidden; }
  .prev-panel-title { font-size: 11px; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; color: var(--mk-text-secondary); display: flex; align-items: center; gap: 6px; padding: 16px; border-bottom: 1px solid #F0F0F0; }
  .prev-panel-title i { color: var(--mk-primary); }
  .prev-item { padding: 14px 16px; border-bottom: 1px solid #F0F0F0; position: relative; }
  .prev-item:last-of-type { border-bottom: none; }
  .prev-item-date { display: inline-block; font-size: 9px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; color: var(--mk-primary); background: rgba(var(--mk-primary-rgb),.08); padding: 2px 8px; border-radius: 8px; margin-bottom: 6px; }
  .prev-item-link { position: absolute; top: 14px; right: 14px; color: var(--mk-text-secondary); font-size: 11px; text-decoration: none; opacity: .6; transition: opacity .2s; }
  .prev-item-link:hover { opacity: 1; color: var(--mk-primary); }
  .prev-item-title { font-size: 13px; font-weight: 600; color: var(--mk-text); margin-bottom: 3px; padding-right: 20px; }
  .prev-item-snippet { font-size: 11px; color: var(--mk-text-secondary); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

  .time-warning { color: #dc3545; font-size: 12px; margin-top: 4px; display: none; }
  .time-warning.visible { display: block; }

  .patient-selector-wrap { max-width: 520px; margin: 60px auto; text-align: center; }
</style>
@endpush

@section('content')

@if(!$expediente)

<div class="patient-selector-wrap animate-in">
  <i class="fas fa-folder-open" style="font-size:40px;color:#DEE2E6;margin-bottom:16px;display:block;"></i>
  <h2 style="font-size:18px;font-weight:700;margin-bottom:6px;">Selecciona un expediente</h2>
  <p style="color:var(--mk-text-secondary);font-size:13px;margin-bottom:24px;">
    Elige el paciente para abrir el editor de sesión.
  </p>
  <form method="GET" action="{{ route('CLI.Sesiones.create') }}" class="d-flex gap-3 justify-content-center">
    <select name="expediente_id" class="form-select" style="max-width:360px;" required>
      <option value="">— Seleccionar paciente —</option>
      @foreach($expedientesEnEspera as $e)
        <option value="{{ $e->UUID }}">{{ $e->nombre_paciente }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary-mk">Continuar</button>
  </form>
</div>

@else

{{-- Context bar --}}
<div class="ctx-bar animate-in">
  <div>
    <div class="ctx-patient-name">{{ $pacienteNombre }}</div>
    <div class="ctx-patient-id">
      EXP: {{ strtoupper(substr($expedienteId, 0, 8)) }}
      @if($tab)
        <span style="margin-left:8px;background:rgba(var(--mk-primary-rgb),.1);color:var(--mk-primary);padding:2px 8px;border-radius:8px;font-size:11px;font-weight:700;">{{ $tab }}</span>
      @endif
    </div>
  </div>
  <div class="ctx-meta">
    <div class="ctx-meta-item">
      <i class="fas fa-calendar-alt"></i>
      <span id="ctxDate">{{ now()->format('d M, Y') }}</span>
    </div>
    <div class="ctx-meta-sep"></div>
    <div class="ctx-meta-item">
      <i class="fas fa-clock"></i>
      <span id="ctxTime">{{ now()->format('H:i') }}</span>
      <span id="ctxEnd" style="color:var(--mk-text-light);margin-left:2px;">— {{ now()->addMinutes(50)->format('H:i') }}</span>
    </div>
    <div class="ctx-meta-sep"></div>
    <div class="ctx-meta-item" style="color:#16a34a;">
      <i class="fas fa-circle-check"></i>
      <span style="font-size:12px;">Horario: 08:00 – 16:00</span>
    </div>
    <div class="ctx-meta-sep"></div>
    <a href="{{ route('CLI.Expedientes.show', $expedienteId) }}" class="ctx-meta-item" style="text-decoration:none;">
      <i class="fas fa-arrow-left"></i>
      <span>Volver al expediente</span>
    </a>
  </div>
</div>

{{-- Title row --}}
<div class="editor-title-row animate-in animate-delay-1">
  <h1 class="editor-title">
    @if($tab) Sesión de {{ $tab }} @else Editor de Sesión Terapéutica @endif
  </h1>
  <span class="session-badge">SESIÓN #{{ $numerSesion }}</span>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3" style="border-radius:10px;font-size:13px;">
  <i class="fas fa-circle-exclamation me-2"></i>
  @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
</div>
@endif

<form method="POST" action="{{ route('CLI.Sesiones.store') }}">
@csrf
<input type="hidden" name="expediente_id" value="{{ $expedienteId }}">
<input type="hidden" name="tab"           id="tabHidden"         value="{{ old('tab', $tab) }}">
<input type="hidden" name="session_type"  id="sessionTypeHidden" value="{{ old('session_type', 'Individual') }}">
<input type="hidden" name="session_date"  id="sessionDateHidden" value="{{ old('session_date', now()->format('Y-m-d\TH:i')) }}">

<div class="row g-4 align-items-start">

  {{-- ── Editor principal ── --}}
  <div class="col-lg-8">
    <div class="content-card animate-in animate-delay-1">
      <div class="card-body p-4">

        {{-- Area Clínica (tab selector) --}}
        @if(!$tab)
        <div class="area-section">
          <span class="area-label">Área Clínica</span>
          <div class="area-pills">
            @php $areas = ['Psicología','Consejería','Familia','Evaluaciones','Seguimiento']; @endphp
            @foreach($areas as $area)
              <button type="button"
                      class="area-pill {{ old('tab', $tab) === $area ? 'active' : '' }}"
                      data-value="{{ $area }}"
                      onclick="pickArea(this)">
                {{ $area }}
              </button>
            @endforeach
          </div>
        </div>
        @endif

        {{-- Info row: paciente / fecha / hora / duración --}}
        <div class="info-row">
          <div class="info-col">
            <span class="info-label">Paciente</span>
            <span class="info-input" style="cursor:default;">{{ $pacienteNombre }}</span>
          </div>
          <div class="info-col">
            <span class="info-label">Fecha</span>
            <input class="info-input"
                   type="date"
                   id="sessionDatePart"
                   min="{{ now()->format('Y-m-d') }}"
                   value="{{ old('session_date') ? \Carbon\Carbon::parse(old('session_date'))->format('Y-m-d') : now()->format('Y-m-d') }}"
                   required>
          </div>
          <div class="info-col">
            <span class="info-label">Hora (08:00–16:00)</span>
            <input class="info-input"
                   type="time"
                   id="sessionTimePart"
                   min="08:00" max="15:59"
                   value="{{ old('session_date') ? \Carbon\Carbon::parse(old('session_date'))->format('H:i') : now()->format('H:i') }}"
                   required>
            <div class="time-warning" id="timeWarning">
              <i class="fas fa-triangle-exclamation me-1"></i>Horario: 08:00 – 16:00
            </div>
          </div>
          <div class="info-col">
            <span class="info-label">Duración (min)</span>
            <input class="info-input"
                   type="number"
                   name="duration_minutes"
                   id="durationInput"
                   value="{{ old('duration_minutes', 50) }}"
                   min="15" max="180"
                   style="width:70px;"
                   required>
          </div>
        </div>

        {{-- Tipo de sesión --}}
        <div class="tipo-section">
          <span class="tipo-label">Tipo de Sesión</span>
          <div class="tipo-pills">
            @php
              $tipos = ['Individual','Grupal','Familiar','Espiritual','Ocupacional','Evaluación','Crisis'];
              $selectedTipo = old('session_type', 'Individual');
            @endphp
            @foreach($tipos as $t)
              <button type="button"
                      class="tipo-pill {{ $selectedTipo === $t ? 'active' : '' }}"
                      data-value="{{ $t }}"
                      onclick="pickTipo(this)">
                {{ $t }}
              </button>
            @endforeach
          </div>
        </div>

        {{-- Objetivo --}}
        <div class="mb-4">
          <span class="field-label">Objetivo de la sesión</span>
          <input type="text"
                 name="objetivo"
                 class="mk-input"
                 placeholder="¿Qué se busca lograr en esta sesión?"
                 value="{{ old('objetivo', $ultimoObjetivo) }}">
        </div>

        {{-- Descripción / Narrativa --}}
        <div class="mb-2">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="field-label mb-0">Descripción de la Sesión</span>
          </div>
          <textarea name="session_notes"
                    class="mk-input mk-textarea"
                    placeholder="Describa el desarrollo de la sesión, intervenciones realizadas, respuesta del paciente…"
                    required>{{ old('session_notes') }}</textarea>
        </div>

      </div>
    </div>

    <div class="editor-footer">
      <a href="{{ route('CLI.Expedientes.show', $expedienteId) }}" class="btn btn-outline-mk">
        Cancelar
      </a>
      <button type="submit" class="btn btn-primary-mk">
        <i class="fas fa-floppy-disk me-2"></i>GUARDAR SESIÓN
      </button>
    </div>
  </div>

  {{-- ── Sesiones previas ── --}}
  <div class="col-lg-4">
    <div class="content-card prev-panel animate-in animate-delay-2">
      <div class="prev-panel-title">
        <i class="fas fa-clock-rotate-left"></i>Sesiones Previas
      </div>

      @forelse($sesionesAnteriores as $prev)
        <div class="prev-item">
          <a href="{{ route('CLI.Sesiones.show', $prev->UUID) }}" target="_blank" class="prev-item-link">
            <i class="fas fa-arrow-up-right-from-square"></i>
          </a>
          <div class="prev-item-date">{{ strtoupper(\Carbon\Carbon::parse($prev->FECHA)->format('d M')) }}</div>
          <div class="prev-item-title">{{ $prev->TIPO_SESION ?? 'Sesión' }}</div>
          @if($prev->OBSERVACIONES)
            <div class="prev-item-snippet">
              <i class="fas fa-bullseye" style="font-size:9px;opacity:.6;"></i>
              {{ $prev->OBSERVACIONES }}
            </div>
          @endif
          @if($prev->DESCRIPCION)
            <div class="prev-item-snippet" style="margin-top:2px;">{{ $prev->DESCRIPCION }}</div>
          @endif
        </div>
      @empty
        <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:12px;">
          <i class="fas fa-file-circle-xmark d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
          Sin sesiones previas
        </div>
      @endforelse
    </div>
  </div>

</div>
</form>

@endif

@endsection

@push('scripts')
<script>
  function pickArea(btn) {
    document.querySelectorAll('.area-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tabHidden').value = btn.dataset.value;
  }

  function pickTipo(btn) {
    document.querySelectorAll('.tipo-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('sessionTypeHidden').value = btn.dataset.value;
  }

  const datePart     = document.getElementById('sessionDatePart');
  const timePart     = document.getElementById('sessionTimePart');
  const dateHidden   = document.getElementById('sessionDateHidden');
  const durationInput = document.getElementById('durationInput');
  const ctxDate      = document.getElementById('ctxDate');
  const ctxTime      = document.getElementById('ctxTime');
  const ctxEnd       = document.getElementById('ctxEnd');
  const timeWarning  = document.getElementById('timeWarning');
  const months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

  function validateTime() {
    if (!timePart) return true;
    const [h] = (timePart.value || '').split(':').map(Number);
    const ok = h >= 8 && h < 16;
    if (timeWarning) timeWarning.classList.toggle('visible', !ok);
    return ok;
  }

  function syncHidden() {
    if (datePart?.value && timePart?.value) {
      dateHidden.value = datePart.value + 'T' + timePart.value;
    }
  }

  function updateCtx() {
    syncHidden();
    validateTime();
    if (!dateHidden?.value) return;
    const dt  = new Date(dateHidden.value);
    const dur = parseInt(durationInput?.value) || 50;
    const end = new Date(dt.getTime() + dur * 60000);
    if (ctxDate) ctxDate.textContent = dt.getDate() + ' ' + months[dt.getMonth()] + ', ' + dt.getFullYear();
    if (ctxTime) ctxTime.textContent = dt.toTimeString().slice(0,5);
    if (ctxEnd)  ctxEnd.textContent  = '— ' + end.toTimeString().slice(0,5);
  }

  datePart?.addEventListener('change', updateCtx);
  timePart?.addEventListener('change', updateCtx);
  durationInput?.addEventListener('input', updateCtx);

  document.querySelector('form')?.addEventListener('submit', function(e) {
    syncHidden();
    if (!validateTime()) {
      e.preventDefault();
      timePart?.focus();
    }
  });

  updateCtx();
</script>
@endpush
