@extends('layouts.clinical')
@section('title', 'Editor de Sesión Terapéutica')
@section('page-title', 'Sesión de Terapia')

@push('styles')
<style>
  /* ── Context Bar ── */
  .ctx-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
  }
  .ctx-patient-name {
    font-size: 17px;
    font-weight: 700;
    color: var(--mk-text);
    line-height: 1.2;
  }
  .ctx-patient-id {
    font-size: 12px;
    color: var(--mk-text-secondary);
    margin-top: 2px;
  }
  .ctx-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
  }
  .ctx-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--mk-text-secondary);
  }
  .ctx-meta-item i {
    color: var(--mk-primary);
  }
  .ctx-meta-sep {
    width: 1px;
    height: 18px;
    background: #DEE2E6;
  }

  /* ── Editor Title Row ── */
  .editor-title-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
  }
  .editor-title {
    font-size: 22px;
    font-weight: 700;
    color: var(--mk-text);
    margin: 0;
  }
  .session-badge {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: var(--mk-text-secondary);
    background: transparent;
    padding: 0;
  }

  /* ── Info Row ── */
  .info-row {
    display: flex;
    gap: 0;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #F0F0F0;
  }
  .info-col {
    flex: 1;
    padding: 0 24px;
  }
  .info-col:first-child {
    padding-left: 0;
  }
  .info-col + .info-col {
    border-left: 1px solid #E9ECEF;
  }
  .info-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--mk-text-secondary);
    margin-bottom: 6px;
    display: block;
  }
  .info-value {
    font-size: 14px;
    font-weight: 500;
    color: var(--mk-text);
  }
  .info-input {
    font-size: 14px;
    font-weight: 500;
    color: var(--mk-text);
    border: none;
    background: transparent;
    padding: 0;
    width: 100%;
    outline: none;
    cursor: pointer;
  }
  .info-input:focus {
    color: var(--mk-primary);
  }

  /* ── Tipo de Terapia ── */
  .tipo-section {
    margin-bottom: 20px;
  }
  .tipo-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--mk-text-secondary);
    margin-bottom: 10px;
    display: block;
  }
  .tipo-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .tipo-pill {
    padding: 7px 18px;
    border-radius: 6px;
    border: 1.5px solid #DEE2E6;
    background: transparent;
    font-size: 13px;
    font-weight: 500;
    color: var(--mk-text-secondary);
    cursor: pointer;
    transition: var(--mk-transition);
  }
  .tipo-pill:hover {
    border-color: var(--mk-primary);
    color: var(--mk-primary);
  }
  .tipo-pill.active {
    background: var(--mk-primary);
    border-color: var(--mk-primary);
    color: #fff;
    font-weight: 600;
  }

  /* ── Narrativa ── */
  .narrativa-section {
    margin-bottom: 20px;
  }
  .narrativa-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }
  .narrativa-toolbar {
    display: flex;
    gap: 4px;
  }
  .narrativa-toolbar button {
    width: 28px;
    height: 28px;
    border: 1px solid #DEE2E6;
    background: transparent;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 700;
    color: var(--mk-text-secondary);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--mk-transition);
  }
  .narrativa-toolbar button:hover {
    border-color: var(--mk-primary);
    color: var(--mk-primary);
  }
  .narrativa-textarea {
    width: 100%;
    min-height: 160px;
    border: 1.5px solid #E9ECEF;
    border-radius: var(--mk-radius);
    background: #F9F6F0;
    padding: 16px;
    font-size: 13px;
    font-family: inherit;
    color: var(--mk-text);
    line-height: 1.7;
    resize: vertical;
    outline: none;
    transition: border-color 0.2s;
  }
  .narrativa-textarea:focus {
    border-color: var(--mk-primary);
    background: #fff;
  }

  /* ── Observaciones ── */
  .obs-section {
    margin-bottom: 8px;
  }
  .obs-input {
    width: 100%;
    border: 1.5px solid #E9ECEF;
    border-radius: var(--mk-radius);
    padding: 12px 16px;
    font-size: 13px;
    font-family: inherit;
    color: var(--mk-text);
    outline: none;
    transition: border-color 0.2s;
    background: #fff;
  }
  .obs-input:focus {
    border-color: var(--mk-primary);
  }

  /* ── Footer botones ── */
  .editor-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 16px;
    margin-top: 24px;
    padding-top: 0;
  }
  .btn-vista-previa {
    background: transparent;
    border: none;
    font-size: 13px;
    font-weight: 600;
    color: var(--mk-text-secondary);
    letter-spacing: 0.3px;
    cursor: pointer;
    padding: 10px 16px;
    border-radius: var(--mk-radius);
    transition: var(--mk-transition);
  }
  .btn-vista-previa:hover {
    color: var(--mk-primary);
    background: var(--mk-bg);
  }

  /* ── Sesiones Previas Panel ── */
  .prev-panel {
    position: sticky;
    top: 80px;
    overflow: hidden;
  }
  .prev-panel-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    color: var(--mk-text-secondary);
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 16px;
    border-bottom: 1px solid #F0F0F0;
  }
  .prev-panel-title i {
    color: var(--mk-primary);
  }
  .prev-item {
    padding: 14px 16px;
    border-bottom: 1px solid #F0F0F0;
    position: relative;
  }
  .prev-item:last-of-type {
    border-bottom: none;
  }
  .prev-item-date {
    display: inline-block;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--mk-primary);
    background: rgba(var(--mk-primary-rgb), 0.08);
    padding: 2px 8px;
    border-radius: 8px;
    margin-bottom: 6px;
  }
  .prev-item-link {
    position: absolute;
    top: 14px;
    right: 14px;
    color: var(--mk-text-secondary);
    font-size: 11px;
    text-decoration: none;
    opacity: 0.6;
    transition: opacity 0.2s;
  }
  .prev-item-link:hover {
    opacity: 1;
    color: var(--mk-primary);
  }
  .prev-item-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--mk-text);
    margin-bottom: 3px;
    padding-right: 20px;
  }
  .prev-item-snippet {
    font-size: 11px;
    color: var(--mk-text-secondary);
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .recordatorio-box {
    padding: 14px 16px;
    background: rgba(var(--mk-primary-rgb), 0.04);
    border-top: 1px solid rgba(var(--mk-primary-rgb), 0.08);
  }
  .recordatorio-header {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--mk-primary);
    margin-bottom: 6px;
  }
  .recordatorio-text {
    font-size: 12px;
    color: var(--mk-text-secondary);
    line-height: 1.5;
    margin: 0;
  }

  /* ── Selector paciente ── */
  .patient-selector-wrap {
    max-width: 520px;
    margin: 60px auto;
    text-align: center;
  }
</style>
@endpush

@section('content')

@if(!$expediente)

{{-- ── Sin expediente: elegir primero ── --}}
<div class="patient-selector-wrap animate-in">
  <i class="fas fa-folder-open" style="font-size:40px;color:#DEE2E6;margin-bottom:16px;display:block;"></i>
  <h2 style="font-size:18px;font-weight:700;margin-bottom:6px;">Selecciona un expediente</h2>
  <p style="color:var(--mk-text-secondary);font-size:13px;margin-bottom:24px;">
    Elige el paciente en espera para abrir el editor de sesión.
  </p>
  <form method="GET" action="{{ route('CLI.Sesiones.create') }}" class="d-flex gap-3 justify-content-center">
    <select name="expediente_id" class="form-select" style="max-width:360px;" required>
      <option value="">— Paciente en espera —</option>
      @foreach($expedientesEnEspera as $e)
        <option value="{{ $e->UUID }}">{{ $e->nombre_paciente }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary-mk">Continuar</button>
  </form>
</div>

@else

{{-- ── Context bar ── --}}
<div class="ctx-bar animate-in">
  <div>
    <div class="ctx-patient-name">{{ $pacienteNombre }}</div>
    <div class="ctx-patient-id">EXP: {{ strtoupper(substr($expedienteId, 0, 8)) }}</div>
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
  </div>
</div>

{{-- ── Título + badge ── --}}
<div class="editor-title-row animate-in animate-delay-1">
  <h1 class="editor-title">Editor de Sesión Terapéutica</h1>
  <span class="session-badge">SESIÓN #{{ $numerSesion }}</span>
</div>

<form method="POST" action="{{ route('CLI.Sesiones.store') }}">
@csrf
<input type="hidden" name="expediente_id"  value="{{ $expedienteId }}">
<input type="hidden" name="session_type"  id="sessionTypeHidden" value="{{ old('session_type', 'individual') }}">
<input type="hidden" name="session_date"  id="sessionDateHidden" value="{{ old('session_date', now()->format('Y-m-d\TH:i')) }}">

<div class="row g-4 align-items-start">

  {{-- ── Editor principal (izquierda) ── --}}
  <div class="col-lg-8">
    <div class="content-card animate-in animate-delay-1">
      <div class="card-body p-4">

        {{-- Info Row --}}
        <div class="info-row">
          <div class="info-col">
            <span class="info-label">Paciente</span>
            <span class="info-value">{{ $pacienteNombre }}</span>
          </div>
          <div class="info-col">
            <span class="info-label">Fecha</span>
            <input class="info-input"
                   type="date"
                   id="sessionDatePart"
                   value="{{ old('session_date') ? \Carbon\Carbon::parse(old('session_date'))->format('Y-m-d') : now()->format('Y-m-d') }}"
                   required>
          </div>
          <div class="info-col">
            <span class="info-label">Hora</span>
            <input class="info-input"
                   type="time"
                   id="sessionTimePart"
                   value="{{ old('session_date') ? \Carbon\Carbon::parse(old('session_date'))->format('H:i') : now()->format('H:i') }}"
                   required>
          </div>
          <div class="info-col">
            <span class="info-label">Área</span>
            <select class="info-input" name="session_area" style="cursor:pointer;">
              @php $selArea = old('session_area', '') @endphp
              <option value="" {{ $selArea === '' ? 'selected' : '' }}>— Seleccionar —</option>
              <option value="Consultorio 1"      {{ $selArea === 'Consultorio 1'      ? 'selected' : '' }}>Consultorio 1</option>
              <option value="Consultorio 2"      {{ $selArea === 'Consultorio 2'      ? 'selected' : '' }}>Consultorio 2</option>
              <option value="Consultorio 3"      {{ $selArea === 'Consultorio 3'      ? 'selected' : '' }}>Consultorio 3</option>
              <option value="Sala de Grupos"     {{ $selArea === 'Sala de Grupos'     ? 'selected' : '' }}>Sala de Grupos</option>
              <option value="Sala Familiar"      {{ $selArea === 'Sala Familiar'      ? 'selected' : '' }}>Sala Familiar</option>
              <option value="Área de Enfermería" {{ $selArea === 'Área de Enfermería' ? 'selected' : '' }}>Área de Enfermería</option>
              <option value="Sala de Actividades"{{ $selArea === 'Sala de Actividades'? 'selected' : '' }}>Sala de Actividades</option>
              <option value="Exterior"           {{ $selArea === 'Exterior'           ? 'selected' : '' }}>Exterior</option>
            </select>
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

        {{-- Tipo de terapia --}}
        <div class="tipo-section">
          <span class="tipo-label">Tipo de Terapia</span>
          <div class="tipo-pills">
            @php
              $tipos = [
                'individual'   => 'Individual',
                'group'        => 'Grupal',
                'family'       => 'Familiar',
                'occupational' => 'Ocupacional',
                'crisis'       => 'Crisis',
              ];
              $selectedTipo = old('session_type', 'individual');
            @endphp
            @foreach($tipos as $val => $label)
              <button type="button"
                      class="tipo-pill {{ $selectedTipo === $val ? 'active' : '' }}"
                      data-value="{{ $val }}"
                      onclick="pickTipo(this)">
                {{ $label }}
              </button>
            @endforeach
          </div>
        </div>

        {{-- Narrativa --}}
        <div class="narrativa-section">
          <div class="narrativa-header">
            <span class="info-label mb-0">Narrativa de la Sesión</span>
            <div class="narrativa-toolbar">
              <button type="button"><b>B</b></button>
              <button type="button"><i>I</i></button>
              <button type="button"><i class="fas fa-list-ul" style="font-size:10px;"></i></button>
            </div>
          </div>
          <textarea name="session_notes"
                    class="narrativa-textarea"
                    placeholder="Escriba los detalles de la sesión aquí..."
                    required>{{ old('session_notes') }}</textarea>
        </div>

        {{-- Observaciones --}}
        <div class="obs-section">
          <span class="info-label mb-2 d-block">Observaciones / Recomendaciones</span>
          <input type="text"
                 name="homework"
                 class="obs-input"
                 placeholder="Tarea para casa o notas rápidas..."
                 value="{{ old('homework') }}">
        </div>

      </div>
    </div>

    {{-- Footer botones (fuera de la card) --}}
    <div class="editor-footer">
      <button type="button" class="btn-vista-previa" onclick="window.print()">
        VISTA PREVIA
      </button>
      <button type="submit" class="btn btn-primary-mk">
        GUARDAR NOTA
      </button>
    </div>
  </div>

  {{-- ── Sesiones previas (derecha) ── --}}
  <div class="col-lg-4">
    <div class="content-card prev-panel animate-in animate-delay-2">

      <div class="prev-panel-title">
        <i class="fas fa-clock-rotate-left"></i> Sesiones Previas
      </div>

      @forelse($sesionesAnteriores as $prev)
        <div class="prev-item">
          <a href="{{ route('CLI.Sesiones.show', $prev->UUID) }}" target="_blank" class="prev-item-link">
            <i class="fas fa-arrow-up-right-from-square"></i>
          </a>
          <div class="prev-item-date">{{ strtoupper(\Carbon\Carbon::parse($prev->FECHA)->format('d M')) }}</div>
          <div class="prev-item-title">{{ $prev->TIPO_SESION ?? 'Sesión' }}</div>
          @if($prev->DESCRIPCION)
            <div class="prev-item-snippet">{{ $prev->DESCRIPCION }}</div>
          @endif
        </div>
      @empty
        <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:12px;">
          <i class="fas fa-file-circle-xmark d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
          Sin sesiones previas
        </div>
      @endforelse

      @if($ultimoRecordatorio)
        <div class="recordatorio-box">
          <div class="recordatorio-header">
            <i class="fas fa-map-pin"></i> Recordatorio
          </div>
          <p class="recordatorio-text">{{ $ultimoRecordatorio }}</p>
        </div>
      @endif

    </div>
  </div>

</div>
</form>

@endif
@endsection

@push('scripts')
<script>
  function pickTipo(btn) {
    document.querySelectorAll('.tipo-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('sessionTypeHidden').value = btn.dataset.value;
  }

  const datePart     = document.getElementById('sessionDatePart');
  const timePart     = document.getElementById('sessionTimePart');
  const dateHidden   = document.getElementById('sessionDateHidden');
  const durationInput= document.getElementById('durationInput');
  const ctxDate      = document.getElementById('ctxDate');
  const ctxTime      = document.getElementById('ctxTime');
  const ctxEnd       = document.getElementById('ctxEnd');
  const months       = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

  function syncHidden() {
    if (datePart?.value && timePart?.value) {
      dateHidden.value = datePart.value + 'T' + timePart.value;
    }
  }

  function updateCtx() {
    syncHidden();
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

  // Combine date+time on form submit
  document.querySelector('form')?.addEventListener('submit', syncHidden);
</script>
@endpush
