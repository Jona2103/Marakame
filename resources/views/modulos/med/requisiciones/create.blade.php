@extends('layouts.clinical')
@section('title', 'Nueva Requisición')
@section('page-title', 'Nueva Requisición')

@push('styles')
<style>
/* ── Tabla de artículos ── */
.art-table th {
    font-size: 11px;
    font-weight: 600;
    color: var(--mk-text-secondary);
    padding: 10px 12px;
    background: #F8F9FA;
    border-bottom: 2px solid #E9ECEF;
    letter-spacing: 0.2px;
    white-space: nowrap;
}
.art-table td { padding: 8px 8px; vertical-align: middle; }
.art-table tr { border-bottom: 1px solid #F0F0F0; }
.art-table tr:last-child { border-bottom: none; }
.art-table tbody tr:hover { background: rgba(139,26,43,.02); }

/* ── Botón eliminar fila ── */
.btn-remove-row {
    width: 28px; height: 28px; border-radius: 6px; border: none;
    background: rgba(239,68,68,.1); color: #DC2626;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: background .15s;
    flex-shrink: 0;
}
.btn-remove-row:hover  { background: rgba(239,68,68,.2); }
.btn-remove-row:disabled { opacity: .35; cursor: not-allowed; }

/* ── Combobox dropdown ── */
#comboDropdown {
    display: none;
    position: fixed;
    z-index: 200;
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    max-height: 240px;
    overflow-y: auto;
    min-width: 240px;
}
#comboDropdown.open { display: block; }
.combo-cat-header {
    padding: 5px 12px 3px;
    font-size: 10px;
    font-weight: 700;
    color: var(--mk-text-secondary);
    letter-spacing: 0.3px;
    background: #F8FAFC;
    border-bottom: 1px solid #F1F5F9;
    position: sticky;
    top: 0;
}
.combo-opt {
    padding: 8px 12px;
    font-size: 13px;
    cursor: pointer;
    color: var(--mk-text);
    transition: background .1s;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.combo-opt:hover,
.combo-opt.active { background: rgba(139,26,43,.05); }
.combo-opt-clave {
    font-size: 11px;
    color: var(--mk-text-secondary);
    margin-right: 6px;
}
.combo-empty {
    padding: 10px 12px;
    font-size: 12px;
    color: var(--mk-text-secondary);
    font-style: italic;
}
.combo-opt-price {
    float: right;
    font-size: 11px;
    color: var(--mk-text-secondary);
    font-variant-numeric: tabular-nums;
    font-style: normal;
}
.combo-new-item {
    padding: 8px 12px;
    font-size: 12px;
    color: var(--mk-primary);
    cursor: pointer;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    gap: 6px;
}
.combo-new-item:hover { background: rgba(var(--mk-primary-rgb), .05); }
.combo-badge {
    font-size: 11px;
    color: var(--mk-primary);
    flex-shrink: 0;
    line-height: 1;
}
@keyframes rowFadeIn {
    from { opacity: 0; transform: translateY(-3px); }
    to   { opacity: 1; transform: none; }
}
.art-row-new { animation: rowFadeIn 200ms ease-out forwards; }

/* ── Solicitante display ── */
.solicitante-pill {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 14px;
    background: #F8F9FA;
    border: 1px solid #E9ECEF;
    border-radius: var(--mk-radius);
}
</style>
@endpush

@section('content')

{{-- Datos del catálogo embebidos como JSON para el combobox --}}
@php
$catalogoJson = $suministros->map(function($s) {
    return [
        'id'                => $s->id,
        'nombre'            => $s->nombre ?? '',
        'clave'             => $s->clave  ?? '',
        'categoria'         => $s->categoria ?? '',
        'unidad'            => $s->unidad ?? '',
        'descripcion'       => $s->descripcion ?? '',
        'precio_referencia' => $s->precio_referencia !== null ? (float) $s->precio_referencia : null,
    ];
})->values()->toJson();
@endphp
<script type="application/json" id="suministroData">{!! $catalogoJson !!}</script>

{{-- Dropdown del combobox — fuera de la tabla para no ser afectado por overflow:hidden --}}
<div id="comboDropdown" role="listbox" aria-label="Sugerencias del catálogo" aria-live="polite"></div>

@php
    $ahora     = now();
    $enVentana = $ahora->dayOfWeek === 2 && $ahora->hour >= 9 && $ahora->hour < 15;
    $hoy       = $ahora->format('Y-m-d');
@endphp

{{-- Banner crítico: sin jefe asignado --}}
@if(! $esJefeMedico && ! $jefeMedico)
<div class="gate-warning mb-3" role="alert" aria-live="polite">
  <i class="fas fa-exclamation-triangle"></i>
  <strong>Sin jefe de departamento asignado.</strong>
  Puedes guardar tu solicitud como borrador; podrás enviarla en cuanto Dirección asigne un jefe médico.
</div>
@endif

{{-- Ventana de recepción / catálogo vacío --}}
@php $infoMsgs = []; @endphp
@if(! $enVentana) @php $infoMsgs[] = 'Recursos Materiales recibe requisiciones los <strong>martes de 9:00 a 15:00</strong>. La solicitud quedará registrada y se procesará en la próxima ventana.' @endphp @endif
@if($suministros->isEmpty()) @php $infoMsgs[] = 'El catálogo médico no tiene suministros registrados. Ingresa los artículos manualmente.' @endphp @endif
@foreach($infoMsgs as $msg)
<div class="gate-warning mb-3" role="alert" aria-live="polite">
  <i class="fas fa-clock"></i> {!! $msg !!}
</div>
@endforeach

<form method="POST" action="{{ route('MED.Requisiciones.store') }}" id="reqForm" novalidate>
@csrf

<div class="row g-3">
  <div class="col-lg-8">

    {{-- Datos de la solicitud --}}
    <div class="content-card animate-in mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-user-md me-2 text-muted"></i>Datos de la Solicitud</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" style="font-size:12px;font-weight:600;color:var(--mk-text-secondary);">Solicitante</label>
            <div class="solicitante-pill">
              <div style="width:32px;height:32px;border-radius:50%;background:rgba(var(--mk-primary-rgb),.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-user" style="font-size:13px;color:var(--mk-primary);"></i>
              </div>
              <div>
                <div style="font-size:13px;font-weight:600;color:var(--mk-text);">{{ auth()->user()->name }}</div>
                @if(auth()->user()->personal?->puesto)
                <div style="font-size:11px;color:var(--mk-text-secondary);">{{ auth()->user()->personal->puesto }}</div>
                @endif
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label" style="font-size:12px;font-weight:600;color:var(--mk-text-secondary);">Fecha de Solicitud</label>
            <div style="padding:10px 14px;background:#F8F9FA;border:1px solid #E9ECEF;border-radius:var(--mk-radius);font-size:13px;color:var(--mk-text-secondary);">
              {{ $ahora->format('d/m/Y') }}
            </div>
          </div>

          <div class="col-md-4">
            <label for="fecha_necesaria" class="form-label" style="font-size:12px;font-weight:600;color:var(--mk-text-secondary);">
              Fecha Necesaria <span class="text-danger" aria-hidden="true">*</span>
              <span title="Cuándo se necesita en sitio. Recursos Materiales prioriza por esta fecha."
                    style="cursor:help;color:var(--mk-text-secondary);margin-left:3px;">
                <i class="fas fa-question-circle" style="font-size:11px;"></i>
              </span>
            </label>
            <input type="date" id="fecha_necesaria" name="fecha_necesaria"
                   class="form-control @error('fecha_necesaria') is-invalid @enderror"
                   min="{{ $hoy }}"
                   value="{{ old('fecha_necesaria') }}"
                   required aria-required="true">
            @error('fecha_necesaria')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    {{-- Justificación clínica --}}
    <div class="content-card animate-in animate-delay-1 mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-align-left me-2 text-muted"></i>Justificación <span style="font-size:11px;font-weight:400;color:var(--mk-text-secondary);">(opcional)</span></h5>
      </div>
      <div class="card-body">
        <textarea id="justificacion" name="justificacion" rows="4"
                  class="form-control @error('justificacion') is-invalid @enderror"
                  aria-describedby="just_hint"
                  maxlength="2000"
                  placeholder="Describe el motivo de la solicitud, uso clínico previsto y urgencia.">{{ old('justificacion') }}</textarea>
        @error('justificacion')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div id="just_hint" style="font-size:11px;color:var(--mk-text-secondary);margin-top:6px;">
          Describe el motivo de la solicitud, uso previsto y urgencia.
        </div>
      </div>
    </div>

    {{-- Artículos --}}
    <div class="content-card animate-in animate-delay-2 mb-3">
      <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5>
        <div class="d-flex align-items-center gap-3">
          <span id="totalEstimado"
                style="display:none;font-size:13px;font-weight:700;color:var(--mk-primary);font-variant-numeric:tabular-nums;"></span>
          <button type="button" onclick="addRow()" class="btn btn-sm btn-outline-mk">
            <i class="fas fa-plus me-1"></i>Agregar artículo
          </button>
        </div>
      </div>

      @error('articulos')
      <div class="px-4 pt-3">
        <div class="gate-warning" role="alert">
          <i class="fas fa-exclamation-triangle"></i> {{ $message }}
        </div>
      </div>
      @enderror

      <div class="card-body p-0">
        <div class="table-responsive" style="max-height:40vh;overflow-y:auto;">
          <table class="art-table w-100" id="artTable">
            <thead>
              <tr>
                <th scope="col" style="width:36px;text-align:center;">#</th>
                <th scope="col" style="width:70px;">Cantidad</th>
                <th scope="col">Artículo</th>
                <th scope="col" style="width:100px;">Unidad</th>
                <th scope="col" style="width:110px;">Precio aprox.</th>
                <th scope="col" style="width:90px;" class="text-end">Subtotal</th>
                <th scope="col" style="width:160px;">Observaciones</th>
                <th scope="col" style="width:36px;"></th>
              </tr>
            </thead>
            <tbody id="artBody">
              <tr class="art-row" data-idx="0">
                <td style="text-align:center;color:var(--mk-text-secondary);font-size:12px;font-weight:600;padding-left:16px;">1</td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm qty-input"
                         min="1" max="500" value="{{ old('articulos.0.cantidad', 1) }}"
                         required inputmode="numeric"
                         style="text-align:right;">
                </td>
                <td>
                  <div style="display:flex;align-items:center;gap:4px;">
                    <input type="hidden"
                           name="articulos[0][suministro_id]"
                           class="combo-hidden"
                           value="{{ old('articulos.0.suministro_id') }}">
                    <input type="text"
                           name="articulos[0][nombre_producto]"
                           class="form-control form-control-sm combo-input"
                           placeholder="Nombre del artículo o buscar en catálogo"
                           value="{{ old('articulos.0.nombre_producto') }}"
                           maxlength="200"
                           required autocomplete="off"
                           role="combobox"
                           aria-autocomplete="list"
                           aria-controls="comboDropdown"
                           aria-expanded="false"
                           style="flex:1;">
                    <span class="combo-badge" style="display:none;" title="Vinculado al catálogo">
                      <i class="fas fa-check-circle"></i>
                    </span>
                  </div>
                </td>
                <td>
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm unit-input"
                         placeholder="Pieza, Frasco..."
                         value="{{ old('articulos.0.unidad') }}"
                         maxlength="50"
                         required>
                </td>
                <td>
                  <input type="number" name="articulos[0][precio_unitario]"
                         class="form-control form-control-sm price-input"
                         min="0" max="9999999.99" step="0.01"
                         placeholder="—"
                         inputmode="decimal"
                         value="{{ old('articulos.0.precio_unitario') }}"
                         style="text-align:right;">
                </td>
                <td class="text-end subtotal-cell"
                    style="font-size:13px;color:var(--mk-text-secondary);font-variant-numeric:tabular-nums;padding-right:8px;">
                    —
                </td>
                <td>
                  <input type="text" name="articulos[0][descripcion]"
                         class="form-control form-control-sm desc-input"
                         placeholder="Observaciones opcionales"
                         value="{{ old('articulos.0.descripcion') }}"
                         maxlength="255">
                </td>
                <td style="padding-right:12px;">
                  <button type="button" class="btn-remove-row" onclick="removeRow(this)" disabled
                          aria-label="Eliminar fila">
                    <i class="fas fa-times" style="font-size:10px;"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>{{-- /col-lg-8 --}}

  <div class="col-lg-4">

    {{-- Flujo de aprobación --}}
    <div class="content-card animate-in animate-delay-1 mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-tasks me-2 text-muted"></i>Flujo de Aprobación</h5>
      </div>
      <div class="card-body">
        @if($esJefeMedico)
          <div class="workflow-stepper">
            <div class="step step-active">
              <div class="step-icon">1</div>
              <div class="step-label">Solicitante</div>
              <div class="step-meta">En elaboración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">2</div>
              <div class="step-label">Rec. Materiales</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">3</div>
              <div class="step-label">Administración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">4</div>
              <div class="step-label">Dirección</div>
            </div>
          </div>
          <p style="font-size:12px;color:var(--mk-text-secondary);margin-top:16px;margin-bottom:0;">
            Como jefe del departamento, tu solicitud pasa directamente a Recursos Materiales.
          </p>
        @elseif($jefeMedico)
          <div class="workflow-stepper">
            <div class="step step-active">
              <div class="step-icon">1</div>
              <div class="step-label">Solicitante</div>
              <div class="step-meta">En elaboración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">2</div>
              <div class="step-label">Jefe Médico</div>
              <div class="step-meta">{{ $jefeMedico->nombre }}</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">3</div>
              <div class="step-label">Rec. Materiales</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">4</div>
              <div class="step-label">Administración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">5</div>
              <div class="step-label">Dirección</div>
            </div>
          </div>
          <p style="font-size:12px;color:var(--mk-text-secondary);margin-top:16px;margin-bottom:0;">
            Al enviar, la solicitud irá a revisión de
            <strong>{{ $jefeMedico->nombre }} {{ $jefeMedico->apellido }}</strong>.
          </p>
        @else
          <div class="workflow-stepper">
            <div class="step step-active">
              <div class="step-icon">1</div>
              <div class="step-label">Solicitante</div>
              <div class="step-meta">En elaboración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">2</div>
              <div class="step-label">Jefe Médico</div>
              <div class="step-meta" style="color:#DC2626;">Sin asignar</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">3</div>
              <div class="step-label">Rec. Materiales</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">4</div>
              <div class="step-label">Administración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">5</div>
              <div class="step-label">Dirección</div>
            </div>
          </div>
          <p style="font-size:12px;color:var(--mk-text-secondary);margin-top:16px;margin-bottom:0;">
            Guarda como borrador; podrás enviar cuando Dirección asigne un jefe.
          </p>
        @endif
      </div>
    </div>

    {{-- Total estimado --}}
    <div class="content-card animate-in animate-delay-2 mb-3" id="totalCard" style="display:none;">
      <div class="card-body" style="padding:16px 20px;">
        <div style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:6px;">Total estimado</div>
        <div id="totalCardValue" style="font-size:22px;font-weight:700;color:var(--mk-primary);font-variant-numeric:tabular-nums;letter-spacing:-0.5px;"></div>
        <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:4px;">Precio de referencia. Sujeto a cotización.</div>
      </div>
    </div>

    {{-- Acciones --}}
    <div class="d-grid gap-2">
      @if(! $esJefeMedico && ! $jefeMedico)
        <button type="submit" name="accion" value="borrador" class="btn btn-primary-mk">
          <i class="fas fa-save me-2"></i>Guardar Borrador
        </button>
      @else
        <button type="submit" name="accion" value="enviar"
                class="btn btn-primary-mk"
                id="btnEnviar"
                aria-describedby="cta-context">
          <i class="fas fa-paper-plane me-2" id="btnIcon"></i>
          <span id="btnText">
            @if($esJefeMedico) Enviar a Recursos Materiales
            @else Enviar al Jefe del Departamento
            @endif
          </span>
        </button>
        <button type="submit" name="accion" value="borrador"
                class="btn btn-outline-mk">
          <i class="fas fa-save me-1"></i>Guardar Borrador
        </button>
      @endif
      <a href="{{ route('MED.Requisiciones.index') }}" class="btn btn-ghost-mk">
        Cancelar
      </a>
    </div>

  </div>{{-- /col-lg-4 --}}
</div>

</form>

{{-- Modal: Registrar nuevo suministro en catálogo --}}
<div class="modal fade" id="quickStoreModal" tabindex="-1"
     aria-labelledby="quickStoreModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
      <div class="modal-header" style="border-bottom:1px solid #F1F5F9;padding:20px 24px 16px;">
        <h5 class="modal-title" id="quickStoreModalLabel"
            style="font-size:15px;font-weight:700;color:var(--mk-text);">
          <i class="fas fa-plus-circle me-2" style="color:var(--mk-primary);"></i>Agregar artículo al catálogo
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="padding:20px 24px;">
        <div id="qsError" class="alert alert-danger py-2 px-3 mb-3"
             style="display:none;font-size:12px;border-radius:8px;"></div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" style="font-size:12px;font-weight:600;">
              Clave <span class="text-danger">*</span>
            </label>
            <input type="text" id="qsClave" class="form-control form-control-sm"
                   maxlength="30" placeholder="MED-001">
          </div>
          <div class="col-md-6">
            <label class="form-label" style="font-size:12px;font-weight:600;">
              Categoría <span class="text-danger">*</span>
            </label>
            <select id="qsCategoria" class="form-select form-select-sm">
              <option value="">Selecciona...</option>
              @foreach(\App\Models\Suministro::CATEGORIAS as $cat)
              <option value="{{ $cat }}">{{ $cat }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12">
            <label class="form-label" style="font-size:12px;font-weight:600;">
              Nombre <span class="text-danger">*</span>
            </label>
            <input type="text" id="qsNombre" class="form-control form-control-sm"
                   maxlength="255" placeholder="Paracetamol 500mg tabletas">
          </div>
          <div class="col-md-6">
            <label class="form-label" style="font-size:12px;font-weight:600;">
              Unidad <span class="text-danger">*</span>
            </label>
            <input type="text" id="qsUnidad" class="form-control form-control-sm"
                   maxlength="50" placeholder="Pieza, Frasco, Caja...">
          </div>
          <div class="col-md-6">
            <label class="form-label" style="font-size:12px;font-weight:600;">Precio de referencia</label>
            <div class="input-group input-group-sm">
              <span class="input-group-text">$</span>
              <input type="number" id="qsPrecio" class="form-control"
                     min="0" step="0.01" placeholder="0.00">
            </div>
          </div>
          <div class="col-12">
            <label class="form-label" style="font-size:12px;font-weight:600;">Descripción</label>
            <textarea id="qsDescripcion" class="form-control form-control-sm" rows="2"
                      maxlength="1000" placeholder="Descripción del artículo (opcional)"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #F1F5F9;padding:16px 24px;">
        <button type="button" class="btn btn-ghost-mk" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary-mk" id="qsSubmitBtn" onclick="submitQuickStore()">
          <i class="fas fa-plus me-1"></i>Agregar al catálogo
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// ── Catálogo ──────────────────────────────────────────────────────────────
let CATALOG = [];
try {
    CATALOG = JSON.parse(document.getElementById('suministroData').textContent);
} catch (e) {
    console.warn('MK: catálogo de suministros no disponible.', e);
}

// ── Helpers ───────────────────────────────────────────────────────────────
function escapeHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}

function highlightMatch(text, query) {
    const t = text || '';
    if (!query) return escapeHtml(t);
    const idx = t.toLowerCase().indexOf(query.toLowerCase());
    if (idx === -1) return escapeHtml(t);
    return escapeHtml(t.slice(0, idx))
        + '<strong>' + escapeHtml(t.slice(idx, idx + query.length)) + '</strong>'
        + escapeHtml(t.slice(idx + query.length));
}

// ── Combobox ──────────────────────────────────────────────────────────────
const dropdown   = document.getElementById('comboDropdown');
let activeInput  = null;
let activeHidden = null;
let activeUnit   = null;
let focusedIdx   = -1;
let debTimer     = null;

function positionDropdown() {
    if (!activeInput) return;
    const r = activeInput.getBoundingClientRect();
    dropdown.style.left  = r.left + 'px';
    dropdown.style.width = Math.max(r.width, 280) + 'px';
    const spaceBelow = window.innerHeight - r.bottom;
    if (spaceBelow < 260 && r.top > 260) {
        dropdown.style.top    = '';
        dropdown.style.bottom = (window.innerHeight - r.top + 4) + 'px';
    } else {
        dropdown.style.bottom = '';
        dropdown.style.top    = (r.bottom + 4) + 'px';
    }
}

function filterCatalog(query) {
    const q = query.trim().toLowerCase();
    if (!q) return CATALOG.slice(0, 40);
    return CATALOG.filter(s => {
        const nombre = (s.nombre || '').toLowerCase();
        const clave  = (s.clave  || '').toLowerCase();
        return nombre.includes(q) || clave.includes(q);
    }).slice(0, 50);
}

function renderDropdown(query) {
    const items = filterCatalog(query);
    focusedIdx  = -1;
    const q     = query.trim().toLowerCase();

    if (!items.length) {
        dropdown.innerHTML = `
            <div class="combo-empty">Sin coincidencias en el catálogo.</div>
            <div class="combo-new-item" id="comboNewItem">
                <i class="fas fa-plus-circle"></i>Registrar nuevo artículo
            </div>`;
        const newItemBtn = dropdown.querySelector('#comboNewItem');
        if (newItemBtn) {
            newItemBtn.addEventListener('mousedown', e => {
                e.preventDefault();
                const nombreIni = activeInput?.value || '';
                openQuickStoreModal(nombreIni);
                closeDropdown();
            });
        }
    } else {
        const bycat = {};
        items.forEach(s => {
            const cat = s.categoria || 'General';
            if (!bycat[cat]) bycat[cat] = [];
            bycat[cat].push(s);
        });
        let html = '';
        for (const [cat, catItems] of Object.entries(bycat)) {
            html += `<div class="combo-cat-header">${escapeHtml(cat)}</div>`;
            catItems.forEach(s => {
                const pricePart = s.precio_referencia != null
                    ? `<span class="combo-opt-price">~$${Number(s.precio_referencia).toLocaleString('es-MX',{minimumFractionDigits:2,maximumFractionDigits:2})}</span>`
                    : '';
                html += `<div class="combo-opt" role="option" aria-selected="false"
                              data-id="${s.id}"
                              data-nombre="${s.nombre.replace(/"/g,'&quot;')}"
                              data-unidad="${(s.unidad||'').replace(/"/g,'&quot;')}">
                    <span class="combo-opt-clave">${escapeHtml(s.clave)}</span>${highlightMatch(s.nombre, q)}${pricePart}
                </div>`;
            });
        }
        dropdown.innerHTML = html;
        dropdown.querySelectorAll('.combo-opt').forEach(opt => {
            opt.addEventListener('mousedown', e => { e.preventDefault(); selectOption(opt); });
        });
    }

    dropdown.classList.add('open');
    if (activeInput) activeInput.setAttribute('aria-expanded', 'true');
}

function selectOption(opt) {
    if (!activeInput) return;
    const s   = CATALOG.find(x => x.id == opt.dataset.id);
    const row = activeInput.closest('tr.art-row');

    activeInput.value = opt.dataset.nombre;
    if (activeHidden) activeHidden.value = opt.dataset.id;
    if (activeUnit && opt.dataset.unidad) activeUnit.value = opt.dataset.unidad;

    if (s && row) {
        const descInput  = row.querySelector('.desc-input');
        const priceInput = row.querySelector('.price-input');
        const badge      = row.querySelector('.combo-badge');
        if (descInput  && s.descripcion)           descInput.value  = s.descripcion;
        if (priceInput && s.precio_referencia != null) {
            priceInput.value = s.precio_referencia;
            calcSubtotal(row);
        }
        if (badge) badge.style.display = '';
    }

    closeDropdown();

    // Focus quantity after auto-fill (spec 8.12.3)
    row?.querySelector('.qty-input')?.focus();
}

function openDropdown(input) {
    activeInput  = input;
    const row    = input.closest('tr.art-row');
    activeHidden = row.querySelector('.combo-hidden');
    activeUnit   = row.querySelector('.unit-input');
    positionDropdown();
    renderDropdown(input.value);
}

function closeDropdown() {
    dropdown.classList.remove('open');
    dropdown.innerHTML = '';
    if (activeInput) activeInput.setAttribute('aria-expanded', 'false');
    activeInput = activeHidden = activeUnit = null;
    focusedIdx  = -1;
}

function moveFocus(dir) {
    const opts = dropdown.querySelectorAll('.combo-opt');
    if (!opts.length) return;
    opts.forEach(o => { o.classList.remove('active'); o.setAttribute('aria-selected','false'); });
    focusedIdx = Math.max(0, Math.min(opts.length - 1, focusedIdx + dir));
    opts[focusedIdx].classList.add('active');
    opts[focusedIdx].setAttribute('aria-selected','true');
    opts[focusedIdx].scrollIntoView({ block: 'nearest' });
}

document.addEventListener('mousedown', e => {
    if (!dropdown.contains(e.target) && e.target !== activeInput) closeDropdown();
});
window.addEventListener('scroll', () => { if (dropdown.classList.contains('open')) positionDropdown(); }, { passive: true });
window.addEventListener('resize', () => { if (dropdown.classList.contains('open')) positionDropdown(); }, { passive: true });

function wireCombo(input) {
    input.addEventListener('focus', () => { closeDropdown(); openDropdown(input); });

    input.addEventListener('input', () => {
        const row   = input.closest('tr.art-row');
        const hid   = row?.querySelector('.combo-hidden');
        const badge = row?.querySelector('.combo-badge');
        if (hid)   hid.value = '';
        if (badge) badge.style.display = 'none';

        // Re-sincronizar contexto por si se perdió entre focus y escritura
        if (activeInput !== input) {
            activeInput  = input;
            activeHidden = hid;
            activeUnit   = row?.querySelector('.unit-input');
        }

        clearTimeout(debTimer);
        debTimer = setTimeout(() => {
            positionDropdown();
            renderDropdown(input.value);
        }, 150);
    });

    input.addEventListener('keydown', e => {
        if (!dropdown.classList.contains('open')) return;
        if      (e.key === 'ArrowDown')  { e.preventDefault(); moveFocus(1); }
        else if (e.key === 'ArrowUp')    { e.preventDefault(); moveFocus(-1); }
        else if (e.key === 'Enter') {
            const active = dropdown.querySelector('.combo-opt.active');
            if (active) { e.preventDefault(); selectOption(active); }
        }
        else if (e.key === 'Escape' || e.key === 'Tab') closeDropdown();
    });
}

// ── Precio / subtotal / total estimado ───────────────────────────────────
function calcSubtotal(row) {
    const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input')?.value) || 0;
    const cell  = row.querySelector('.subtotal-cell');
    if (!cell) return;
    if (price > 0 && qty > 0) {
        cell.textContent      = '$' + (qty * price).toLocaleString('es-MX',{minimumFractionDigits:2,maximumFractionDigits:2});
        cell.style.color      = 'var(--mk-text)';
        cell.style.fontWeight = '600';
    } else {
        cell.textContent      = '—';
        cell.style.color      = 'var(--mk-text-secondary)';
        cell.style.fontWeight = '';
    }
    calcTotal();
}

function calcTotal() {
    let total  = 0;
    let hasAny = false;
    document.querySelectorAll('#artBody .art-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input')?.value) || 0;
        if (price > 0 && qty > 0) { total += qty * price; hasAny = true; }
    });
    const fmt = total.toLocaleString('es-MX',{minimumFractionDigits:2,maximumFractionDigits:2});

    const el = document.getElementById('totalEstimado');
    if (el) { el.textContent = hasAny ? 'Total aprox.: $' + fmt : ''; el.style.display = hasAny ? '' : 'none'; }
    const card    = document.getElementById('totalCard');
    const cardVal = document.getElementById('totalCardValue');
    if (card)    card.style.display  = hasAny ? '' : 'none';
    if (cardVal) cardVal.textContent = hasAny ? '$' + fmt : '';
}

// ── Filas ─────────────────────────────────────────────────────────────────
let rowCount = 1;

function makeRowHTML(idx, num) {
    return `<tr class="art-row" data-idx="${idx}">
      <td style="text-align:center;color:var(--mk-text-secondary);font-size:12px;font-weight:600;padding-left:16px;">${num}</td>
      <td><input type="number" name="articulos[${idx}][cantidad]" class="form-control form-control-sm qty-input" min="1" max="500" value="1" required inputmode="numeric" style="text-align:right;"></td>
      <td>
        <div style="display:flex;align-items:center;gap:4px;">
          <input type="hidden" name="articulos[${idx}][suministro_id]" class="combo-hidden">
          <input type="text" name="articulos[${idx}][nombre_producto]" class="form-control form-control-sm combo-input" placeholder="Nombre del artículo o buscar en catálogo" maxlength="200" required autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="comboDropdown" aria-expanded="false" style="flex:1;">
          <span class="combo-badge" style="display:none;" title="Vinculado al catálogo"><i class="fas fa-check-circle"></i></span>
        </div>
      </td>
      <td><input type="text" name="articulos[${idx}][unidad]" class="form-control form-control-sm unit-input" placeholder="Pieza, Frasco..." maxlength="50" required></td>
      <td><input type="number" name="articulos[${idx}][precio_unitario]" class="form-control form-control-sm price-input" min="0" max="9999999.99" step="0.01" placeholder="—" inputmode="decimal" style="text-align:right;"></td>
      <td class="text-end subtotal-cell" style="font-size:13px;color:var(--mk-text-secondary);font-variant-numeric:tabular-nums;padding-right:8px;">—</td>
      <td><input type="text" name="articulos[${idx}][descripcion]" class="form-control form-control-sm desc-input" placeholder="Observaciones opcionales" maxlength="255"></td>
      <td style="padding-right:12px;"><button type="button" class="btn-remove-row" onclick="removeRow(this)" aria-label="Eliminar fila"><i class="fas fa-times" style="font-size:10px;"></i></button></td>
    </tr>`;
}

function updateNumbers() {
    document.querySelectorAll('#artBody .art-row').forEach((r, i) => {
        r.querySelector('td:first-child').textContent = i + 1;
    });
}

function updateRemoveButtons() {
    const btns = document.querySelectorAll('#artBody .btn-remove-row');
    btns.forEach(b => b.disabled = btns.length === 1);
}

function wireRow(row) {
    wireCombo(row.querySelector('.combo-input'));
    row.querySelector('.qty-input').addEventListener('input', () => calcSubtotal(row));
    const priceInput = row.querySelector('.price-input');
    if (priceInput) priceInput.addEventListener('input', () => calcSubtotal(row));
    row.querySelector('.desc-input').addEventListener('keydown', e => {
        if (e.key === 'Tab' && !e.shiftKey) {
            const rows = document.querySelectorAll('#artBody .art-row');
            if (row === rows[rows.length - 1]) { e.preventDefault(); addRow(); }
        }
    });
}

function addRow() {
    const idx   = rowCount++;
    const num   = document.querySelectorAll('#artBody .art-row').length + 1;
    const tbody = document.getElementById('artBody');
    tbody.insertAdjacentHTML('beforeend', makeRowHTML(idx, num));
    const newRow = tbody.lastElementChild;
    newRow.classList.add('art-row-new');
    wireRow(newRow);
    updateNumbers();
    updateRemoveButtons();
    newRow.querySelector('.combo-input').focus();
}

function removeRow(btn) {
    btn.closest('tr').remove();
    updateNumbers();
    updateRemoveButtons();
    calcTotal();
}

// ── Anti-doble-submit ─────────────────────────────────────────────────────
document.getElementById('reqForm').addEventListener('submit', function(e) {
    const accion = e.submitter?.value ?? 'enviar';
    if (accion === 'enviar') {
        const fnec = document.getElementById('fecha_necesaria').value;
        if (!fnec) { e.preventDefault(); document.getElementById('fecha_necesaria').focus(); return; }
    }
    this.querySelectorAll('button[type="submit"]').forEach(b => { b.disabled = true; });
    if (accion === 'enviar') {
        const btnText = document.getElementById('btnText');
        const btnIcon = document.getElementById('btnIcon');
        if (btnText) btnText.textContent = 'Enviando…';
        if (btnIcon) btnIcon.className   = 'fas fa-spinner fa-spin me-2';
    }
});

// ── Quick-store modal ─────────────────────────────────────────────────────
let activeRowForQuickStore = null;

function openQuickStoreModal(nombreIni) {
    activeRowForQuickStore = document.querySelector('#artBody .art-row:focus-within')
        || document.querySelector('#artBody .art-row:last-child');
    document.getElementById('qsNombre').value      = nombreIni || '';
    document.getElementById('qsClave').value       = '';
    document.getElementById('qsCategoria').value   = '';
    document.getElementById('qsUnidad').value      = '';
    document.getElementById('qsPrecio').value      = '';
    document.getElementById('qsDescripcion').value = '';
    document.getElementById('qsError').style.display = 'none';
    const btn = document.getElementById('qsSubmitBtn');
    btn.disabled  = false;
    btn.innerHTML = '<i class="fas fa-plus me-1"></i>Agregar al catálogo';
    new bootstrap.Modal(document.getElementById('quickStoreModal')).show();
}

async function submitQuickStore() {
    const btn = document.getElementById('qsSubmitBtn');
    const err = document.getElementById('qsError');
    err.style.display = 'none';
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Guardando…';

    const payload = {
        _token:             document.querySelector('meta[name="csrf-token"]').content,
        clave:              document.getElementById('qsClave').value.trim(),
        nombre:             document.getElementById('qsNombre').value.trim(),
        descripcion:        document.getElementById('qsDescripcion').value.trim() || null,
        categoria:          document.getElementById('qsCategoria').value,
        unidad:             document.getElementById('qsUnidad').value.trim(),
        precio_referencia:  document.getElementById('qsPrecio').value || null,
    };

    try {
        const res  = await fetch('{{ route("MED.Suministros.quickStore") }}', {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
                'X-CSRF-TOKEN': payload._token,
            },
            body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok) {
            const msgs = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : (data.message || 'Error al guardar.');
            err.textContent   = msgs;
            err.style.display = '';
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-plus me-1"></i>Agregar al catálogo';
            return;
        }

        // Agregar al catálogo en memoria
        CATALOG.push(data.suministro);

        // Auto-seleccionar en la fila activa
        if (activeRowForQuickStore) {
            const s = data.suministro;
            activeRowForQuickStore.querySelector('.combo-input').value  = s.nombre;
            activeRowForQuickStore.querySelector('.combo-hidden').value = s.id;
            const unitInput  = activeRowForQuickStore.querySelector('.unit-input');
            const descInput  = activeRowForQuickStore.querySelector('.desc-input');
            const priceInput = activeRowForQuickStore.querySelector('.price-input');
            const badge      = activeRowForQuickStore.querySelector('.combo-badge');
            if (unitInput  && s.unidad)      unitInput.value  = s.unidad;
            if (descInput  && s.descripcion) descInput.value  = s.descripcion;
            if (priceInput && s.precio_referencia != null) {
                priceInput.value = s.precio_referencia;
                calcSubtotal(activeRowForQuickStore);
            }
            if (badge) badge.style.display = '';
            activeRowForQuickStore.querySelector('.qty-input')?.focus();
        }

        bootstrap.Modal.getInstance(document.getElementById('quickStoreModal'))?.hide();
        showToast('Artículo registrado en el catálogo.');
    } catch (e) {
        err.textContent   = 'Error de conexión. Intenta de nuevo.';
        err.style.display = '';
        btn.disabled  = false;
        btn.innerHTML = '<i class="fas fa-plus me-1"></i>Agregar al catálogo';
    }
}

function showToast(msg) {
    const t = document.createElement('div');
    t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;background:#16A34A;color:#fff;padding:10px 18px;border-radius:8px;font-size:13px;font-weight:600;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:opacity .3s;';
    t.textContent   = msg;
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 300); }, 3000);
}

// ── Init ──────────────────────────────────────────────────────────────────
wireRow(document.querySelector('#artBody .art-row'));
updateRemoveButtons();
document.getElementById('fecha_necesaria').focus();
</script>
@endpush
