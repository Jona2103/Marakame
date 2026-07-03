@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
.reject-form { display:none; }
.reject-form.open { display:block; }
.row-rejected { opacity:.45; text-decoration:line-through; }
.qty-adjust {
    width:70px; text-align:right; padding:4px 8px;
    border:1.5px solid #E2E8F0; border-radius:6px; font-size:13px;
    font-variant-numeric:tabular-nums; transition: border-color .15s;
}
.qty-adjust:focus { border-color:var(--mk-primary); outline:none; box-shadow:0 0 0 2px rgba(var(--mk-primary-rgb),.15); }
.chk-reject { width:16px; height:16px; accent-color:#DC2626; cursor:pointer; }
</style>
@endpush

@section('content')

@php
use Carbon\Carbon;
$hoy = Carbon::now()->startOfDay();
$fnec = $requisicion->fecha_necesaria;
$fnecVencida = $fnec && $fnec->lt($hoy) && ! in_array($requisicion->estatus, ['aprobada','rechazada']);

$pasos = [
    [
        'label'  => 'Solicitud creada',
        'meta'   => 'Área ' . $areaReq['nombre'] . ' · ' . Carbon::parse($requisicion->fecha_solicitud)->isoFormat('D MMM YYYY')
                  . ' · ' . ($requisicion->creadoPor?->name ?: 'Sin nombre'),
        'estado' => 'ok',
        'icon'   => 'fa-paper-plane',
    ],
    [
        'label'  => $areaReq['jefe_label'],
        'meta'   => $requisicion->aprobacion_jefe_area
            ? 'Aprobado el ' . ($requisicion->jefe_area_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'rechazada'
                ? 'Rechazada' . ($requisicion->motivo_rechazo ? ': ' . $requisicion->motivo_rechazo : '')
                : ($requisicion->estatus === 'pendiente_jefe' ? 'En revisión' : 'Pendiente')),
        'estado' => $requisicion->aprobacion_jefe_area ? 'ok'
            : ($requisicion->estatus === 'rechazada'  ? 'err'
            : ($requisicion->estatus === 'pendiente_jefe' ? 'wait' : 'no')),
        'icon'   => 'fa-user-tie',
    ],
    [
        'label'  => 'Recursos Materiales',
        'meta'   => $requisicion->aprobacion_administracion
            ? 'Aprobado el ' . ($requisicion->administracion_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'pendiente_administracion' ? 'En revisión' : 'Pendiente'),
        'estado' => $requisicion->aprobacion_administracion ? 'ok'
            : ($requisicion->estatus === 'pendiente_administracion' ? 'wait' : 'no'),
        'icon'   => 'fa-boxes',
    ],
    [
        'label'  => 'Administración',
        'meta'   => $requisicion->aprobacion_jefa_adm
            ? 'Aprobado el ' . ($requisicion->jefa_adm_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'pendiente_jefa_adm' ? 'En revisión' : 'Pendiente'),
        'estado' => $requisicion->aprobacion_jefa_adm ? 'ok'
            : ($requisicion->estatus === 'pendiente_jefa_adm' ? 'wait' : 'no'),
        'icon'   => 'fa-clipboard-check',
    ],
    [
        'label'  => 'Dirección',
        'meta'   => $requisicion->aprobacion_direccion
            ? 'Aprobado el ' . ($requisicion->direccion_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'pendiente_direccion' ? 'En revisión' : 'Pendiente'),
        'estado' => $requisicion->aprobacion_direccion ? 'ok'
            : ($requisicion->estatus === 'pendiente_direccion' ? 'wait' : 'no'),
        'icon'   => 'fa-building',
    ],
];
@endphp

<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('Requisiciones.index') }}">Requisiciones</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $requisicion->folio_requisicion }}</li>
                </ol>
            </nav>
            <h1 class="mb-0">{{ $requisicion->folio_requisicion }}</h1>
            <div style="font-size:12px;color:var(--mk-text-secondary);margin-top:4px;">
                Área: <strong>{{ $areaReq['nombre'] }}</strong>
            </div>
    </div>
</div>

<div class="row g-4">

    <div class="col-lg-8">

        <div class="content-card animate-in mb-4">
            <div class="card-body p-4">
                <div style="display:flex;flex-wrap:wrap;gap:16px;font-size:13px;color:var(--mk-text-secondary);">
                    <span>
                        <i class="fas fa-calendar me-1"></i>
                        Solicitud: {{ Carbon::parse($requisicion->fecha_solicitud)->isoFormat('D [de] MMMM [de] YYYY') }}
                    </span>
                    @if($fnec)
                    <span @if($fnecVencida) style="color:#DC2626;" @endif>
                        <i class="fas fa-calendar-alt me-1"></i>
                        Necesaria: {{ $fnec->isoFormat('D [de] MMMM [de] YYYY') }}
                        @if($fnecVencida)
                            <span style="font-size:11px;background:rgba(239,68,68,.12);color:#DC2626;border-radius:4px;padding:1px 6px;font-weight:600;margin-left:4px;">Vencida</span>
                        @endif
                    </span>
                    @endif
                    <span>
                        <i class="fas fa-user me-1"></i>
                        {{ $requisicion->creadoPor?->name ?: 'Sin nombre' }}
                    </span>
                </div>

                @if($requisicion->justificacion)
                <div style="border-top:1px solid #F0F0F0;margin-top:16px;padding-top:16px;">
                    <div style="font-size:11px;font-weight:600;color:var(--mk-text-secondary);letter-spacing:0.2px;margin-bottom:8px;">Justificación</div>
                    <p style="font-size:13px;line-height:1.7;color:var(--mk-text);margin:0;">{{ $requisicion->justificacion }}</p>
                </div>
                @endif

                @if($requisicion->motivo_rechazo)
                <div style="background:rgba(220,38,38,.04);border:1px solid rgba(220,38,38,.2);border-radius:8px;padding:14px;margin-top:16px;">
                    <div style="font-size:11px;font-weight:600;color:#B91C1C;letter-spacing:0.2px;margin-bottom:6px;">
                        <i class="fas fa-times-circle me-1"></i>Motivo de rechazo
                    </div>
                    <p style="font-size:13px;line-height:1.7;color:var(--mk-text);margin:0;">{{ $requisicion->motivo_rechazo }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="content-card animate-in animate-delay-1">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
                    Artículos solicitados
                </h5>
                @if($requisicion->total_estimado !== null)
                <span style="font-size:13px;font-weight:700;font-variant-numeric:tabular-nums;color:var(--mk-primary);">
                    ${{ number_format((float) $requisicion->total_estimado, 2) }}
                </span>
                @endif
            </div>
            <div class="card-body p-0">
                @if($requisicion->articulos->isEmpty())
                <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
                    <i class="fas fa-box-open d-block mb-2" style="font-size:28px;opacity:.4;"></i>
                    Sin artículos registrados.
                </div>
                @else
                @php $panelActivo = $puedeAprobar || ($puedeAprobarAdmin ?? false) || ($puedeAprobarJefaAdm ?? false) || ($puedeAprobarDireccion ?? false); @endphp
                <div class="table-responsive">
                    <table class="table mk-table mb-0">
                        <thead>
                            <tr>
                                @if($panelActivo)
                                <th scope="col" style="width:36px;text-align:center;">
                                    <span title="Rechazar renglón" style="cursor:help;font-size:11px;color:var(--mk-text-secondary);">✕</span>
                                </th>
                                @endif
                                <th scope="col" style="width:36px;">#</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Unidad</th>
                                <th scope="col" class="text-end">Cant. solicitada</th>
                                @if($panelActivo)
                                <th scope="col" class="text-end">Cant. a aprobar</th>
                                @elseif(in_array($requisicion->estatus, ['pendiente_administracion','pendiente_jefa_adm','pendiente_direccion','aprobada']))
                                <th scope="col" class="text-end">Cant. aprobada</th>
                                @endif
                                <th scope="col" class="text-end">Precio unit.</th>
                                <th scope="col" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requisicion->articulos as $i => $art)
                            @php $isRejected = $art->estatus_articulo === 'rechazado'; @endphp
                            <tr id="art-row-{{ $art->id }}" 
                                @if($isRejected) class="row-rejected" @endif
                                data-price="{{ $art->precio_unitario ?? '' }}">
                                @if($panelActivo)
                                <td style="text-align:center;vertical-align:middle;">
                                    @if(!$isRejected)
                                    <input type="checkbox" class="chk-reject" form="approveForm"
                                           name="rechazar_articulos[]" value="{{ $art->id }}"
                                           onchange="toggleRowRejection(this)" title="Rechazar este renglón">
                                    @else
                                    <i class="fas fa-ban" style="color:#DC2626;font-size:12px;" title="Rechazado"></i>
                                    @endif
                                </td>
                                @endif
                                <td style="color:var(--mk-text-secondary);font-size:12px;font-weight:600;">{{ $i + 1 }}</td>
                                <td>
                                    <div style="font-weight:600;font-size:13px;word-break:break-word;">
                                        {{ $art->nombre_producto ?: $art->descripcion }}
                                    </div>
                                    @if($art->descripcion && $art->nombre_producto)
                                    <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $art->descripcion }}</div>
                                    @endif
                                    @if($art->suministro)
                                    <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
                                        <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}
                                    </div>
                                    @endif
                                    @if($isRejected)
                                    <div style="font-size:11px;color:#DC2626;margin-top:2px;">
                                        <i class="fas fa-times-circle me-1"></i>Rechazado
                                        @if($art->rechazado_en_nivel) en {{ ucfirst(str_replace('_', ' ', $art->rechazado_en_nivel)) }} @endif
                                    </div>
                                    @endif
                                </td>
                                <td style="font-size:13px;">{{ $art->unidad }}</td>
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:700;">
                                    {{ $art->cantidad_solicitada }}
                                </td>
                                @if($panelActivo)
                                <td class="text-end" style="vertical-align:middle;">
                                    @if(!$isRejected)
                                    @php
                                        $nivelAprobacion = 'jefe';
                                        if (isset($puedeAprobarAdmin) && $puedeAprobarAdmin) $nivelAprobacion = 'recursos_materiales';
                                        elseif (isset($puedeAprobarJefaAdm) && $puedeAprobarJefaAdm) $nivelAprobacion = 'administracion';
                                        elseif (isset($puedeAprobarDireccion) && $puedeAprobarDireccion) $nivelAprobacion = 'direccion';

                                        $maxQty = $art->cantidadEfectiva($nivelAprobacion) ?? $art->cantidad_solicitada;
                                    @endphp
                                    <input type="number" class="qty-adjust" form="approveForm"
                                           name="cantidades[{{ $art->id }}]" value="{{ $maxQty }}"
                                           min="0" max="{{ $maxQty }}" data-max="{{ $maxQty }}"
                                           onchange="validateQty(this)">
                                    @else
                                    <span style="color:#DC2626;font-size:12px;">—</span>
                                    @endif
                                </td>
                                @elseif(in_array($requisicion->estatus, ['pendiente_administracion','pendiente_jefa_adm','pendiente_direccion','aprobada']))
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:700;color:#16A34A;">
                                    {{ $art->cantidad_aprobada ?? 'Por definir' }}
                                </td>
                                @endif
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-size:13px;">
                                    @if($art->precio_unitario !== null)
                                        ${{ number_format((float) $art->precio_unitario, 2) }}
                                    @else
                                        <span style="color:var(--mk-text-secondary);">—</span>
                                    @endif
                                </td>
                                <td class="text-end art-subtotal" style="font-variant-numeric:tabular-nums;font-size:13px;font-weight:600;">
                                    @if($art->subtotal !== null)
                                        ${{ number_format((float) $art->subtotal, 2) }}
                                    @else
                                        <span style="color:var(--mk-text-secondary);">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @if($requisicion->total_estimado !== null)
                        <tfoot>
                            <tr style="background:#F8FAFC;border-top:2px solid #E2E8F0;">
                                @php
                                    $colSpan = 5;
                                    if ($panelActivo) $colSpan = 7;
                                    elseif (in_array($requisicion->estatus, ['pendiente_administracion','pendiente_jefa_adm','pendiente_direccion','aprobada'])) $colSpan = 6;
                                @endphp
                                <td colspan="{{ $colSpan }}"
                                    style="padding:10px 12px;font-size:12px;color:var(--mk-text-secondary);font-weight:600;text-align:right;">
                                    Total estimado
                                </td>
                                <td id="totalEstimado" style="padding:10px 12px;text-align:right;font-weight:800;font-size:16px;font-variant-numeric:tabular-nums;color:var(--mk-primary);" data-original="{{ $requisicion->total_estimado }}">
                                    ${{ number_format((float) $requisicion->total_estimado, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                @endif
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        @php
        $panel = null;
        if ($puedeAprobar) {
            $panel = [
                'titulo'       => 'Revisión del ' . $areaReq['jefe_label'],
                'descripcion'  => 'Al aprobarla pasará a Recursos Materiales para cotización.',
                'btnAprobar'   => 'Aprobar y enviar a Recursos Materiales',
                'urlAprobar'   => route('Requisiciones.approve', $requisicion),
            ];
        } elseif ($puedeAprobarAdmin ?? false) {
            $panel = [
                'titulo'       => 'Revisión de Recursos Materiales',
                'descripcion'  => 'Al aprobarla pasará a Administración para revisión gerencial.',
                'btnAprobar'   => 'Aprobar y enviar a Administración',
                'urlAprobar'   => route('Requisiciones.approveAdmin', $requisicion),
            ];
        } elseif ($puedeAprobarJefaAdm ?? false) {
            $panel = [
                'titulo'       => 'Revisión de Administración',
                'descripcion'  => 'Al aprobarla pasará a Dirección para autorización final.',
                'btnAprobar'   => 'Aprobar y enviar a Dirección',
                'urlAprobar'   => route('Requisiciones.approveJefaAdm', $requisicion),
            ];
        } elseif ($puedeAprobarDireccion ?? false) {
            $panel = [
                'titulo'       => 'Autorización de Dirección',
                'descripcion'  => 'Al aprobar, la requisición quedará en estado APROBADA y podrá generarse la orden de compra.',
                'btnAprobar'   => 'Autorizar requisición',
                'urlAprobar'   => route('Requisiciones.approveDireccion', $requisicion),
            ];
        }
        @endphp

        @if($panel)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #D97706;background:rgba(245,158,11,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#D97706;margin-bottom:10px;">
                    <i class="fas fa-user-tie me-2"></i>{{ $panel['titulo'] }}
                </div>
                <p style="font-size:13px;color:var(--mk-text-secondary);line-height:1.6;margin-bottom:16px;">
                    <strong>{{ $requisicion->creadoPor?->name }}</strong> creó la solicitud {{ $requisicion->folio_requisicion }}.
                    {{ $panel['descripcion'] }}
                </p>

                {{-- Indicador de modificaciones --}}
                <div id="modSummary" style="display:none;background:rgba(var(--mk-primary-rgb),.05);border:1px solid rgba(var(--mk-primary-rgb),.15);border-radius:8px;padding:10px 12px;margin-bottom:12px;font-size:12px;color:var(--mk-text);">
                    <i class="fas fa-info-circle me-1" style="color:var(--mk-primary);"></i>
                    <span id="modText"></span>
                </div>

                <form method="POST" id="approveForm"
                      action="{{ $panel['urlAprobar'] }}"
                      class="mb-3"
                      onsubmit="this.querySelector('[type=submit]').disabled=true;">
                    @csrf
                    <button type="submit" class="btn btn-primary-mk w-100" id="btnAprobar">
                        <i class="fas fa-check me-2"></i>{{ $panel['btnAprobar'] }}
                    </button>
                </form>

                <button type="button" id="btnRechazar"
                        class="btn w-100"
                        style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:var(--mk-radius);font-size:13px;font-weight:600;padding:9px;"
                        onclick="document.querySelector('.reject-form').classList.toggle('open');this.style.display='none';">
                    <i class="fas fa-times me-2"></i>Rechazar solicitud
                </button>

                <div class="reject-form mt-3">
                    <form method="POST"
                          action="{{ route('Requisiciones.reject', $requisicion) }}"
                          onsubmit="document.getElementById('btnConfirmarRechazo').disabled=true;">
                        @csrf
                        <label for="motivo_rechazo" style="font-size:12px;font-weight:600;color:var(--mk-text-secondary);margin-bottom:6px;display:block;">
                            Motivo de rechazo (obligatorio)
                        </label>
                        <textarea id="motivo_rechazo" name="motivo_rechazo" rows="3"
                                  class="form-control mb-2 @error('motivo_rechazo') is-invalid @enderror"
                                  placeholder="Describe por qué se rechaza esta solicitud."
                                  minlength="15" maxlength="500"
                                  oninput="document.getElementById('btnConfirmarRechazo').disabled = this.value.trim().length < 15">{{ old('motivo_rechazo') }}</textarea>
                        @error('motivo_rechazo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <button type="submit" id="btnConfirmarRechazo"
                                    class="btn btn-sm"
                                    style="background:#DC2626;color:#fff;border:none;border-radius:var(--mk-radius);font-size:12px;font-weight:600;padding:7px 14px;"
                                    disabled>
                                Confirmar rechazo
                            </button>
                            <button type="button"
                                    onclick="document.querySelector('.reject-form').classList.remove('open');document.getElementById('btnRechazar').style.display='';"
                                    class="btn btn-sm btn-outline-mk">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <div class="content-card animate-in animate-delay-1 mb-3">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-route me-2" style="color:var(--mk-primary);"></i>
                    Estado de aprobación
                </h5>
            </div>
            <div class="card-body">
                <div class="workflow-stepper">
                    @foreach($pasos as $paso)
                    @php
                        $cls = match($paso['estado']) {
                            'ok'   => 'step-completed',
                            'wait' => 'step-active',
                            default => 'step-pending',
                        };
                        $ico = match($paso['estado']) {
                            'ok'   => 'fa-check',
                            'wait' => 'fa-hourglass-half',
                            'err'  => 'fa-times',
                            default => $paso['icon'],
                        };
                        $isErr = $paso['estado'] === 'err';
                    @endphp
                    <div class="step {{ $cls }}">
                        <div class="step-icon"
                             @if($isErr) style="background:#DC2626;border-color:#DC2626;color:white;" @endif>
                            <i class="fas {{ $ico }}"></i>
                        </div>
                        <div class="step-label"
                             @if($isErr) style="color:#DC2626;" @endif>
                            {{ $paso['label'] }}
                        </div>
                        @if(!empty($paso['meta']))
                        <div class="step-meta">{{ $paso['meta'] }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="d-flex flex-column gap-2">
            @if($requisicion->estatus === 'borrador' && $esCreador)
            <form method="POST"
                  action="{{ route('Requisiciones.destroy', $requisicion) }}"
                  onsubmit="if(!confirm('¿Eliminar este borrador? Esta acción no se puede deshacer.')){return false;}this.querySelector('[type=submit]').disabled=true;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm w-100"
                        style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:var(--mk-radius);font-size:12px;font-weight:600;padding:7px;">
                    <i class="fas fa-trash me-1"></i>Eliminar borrador
                </button>
            </form>
            @endif

            @if($requisicion->estatus === 'aprobada')
            <a href="{{ route('Requisiciones.print', $requisicion) }}" target="_blank" class="btn btn-outline-mk btn-sm">
                <i class="fas fa-print me-2"></i>Imprimir
            </a>
            @endif
            <a href="{{ route('Requisiciones.index') }}" class="btn btn-outline-mk btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Volver a Requisiciones
            </a>
        </div>

    </div>
</div>

@if($errors->has('motivo_rechazo'))
<script>
document.querySelector('.reject-form').classList.add('open');
document.getElementById('btnRechazar').style.display = 'none';
</script>
@endif

@if($puedeAprobar || ($puedeAprobarAdmin ?? false) || ($puedeAprobarJefaAdm ?? false) || ($puedeAprobarDireccion ?? false))
<script>
function toggleRowRejection(chk) {
    const row = document.getElementById('art-row-' + chk.value);
    const qtyInput = row?.querySelector('.qty-adjust');
    if (chk.checked) {
        row?.classList.add('row-rejected');
        if (qtyInput) { qtyInput.disabled = true; qtyInput.value = 0; }
    } else {
        row?.classList.remove('row-rejected');
        if (qtyInput) { qtyInput.disabled = false; qtyInput.value = qtyInput.dataset.max; }
    }
    updateModSummary();
}

function validateQty(input) {
    const max = parseInt(input.dataset.max) || 0;
    let val = parseInt(input.value) || 0;
    if (val < 0) val = 0;
    if (val > max) val = max;
    input.value = val;
    updateModSummary();
}

function updateModSummary() {
    const rejected = document.querySelectorAll('.chk-reject:checked').length;
    let adjusted = 0;
    
    let currentTotal = 0;
    let hasPrices = false;
    
    document.querySelectorAll('tr[id^="art-row-"]').forEach(row => {
        const qtyInput = row.querySelector('.qty-adjust');
        let qty = 0;
        
        if (qtyInput) {
            qty = parseInt(qtyInput.value) || 0;
            if (!qtyInput.disabled && qty < parseInt(qtyInput.dataset.max)) adjusted++;
        } else {
            // Si la fila no tiene input (ej: ya estaba rechazada o no hay panel activo)
            // Extraemos la cantidad de otra forma si es necesario, pero si no hay qtyInput
            // significa que la fila está rechazada.
            qty = row.classList.contains('row-rejected') ? 0 : 1; 
        }

        const priceStr = row.dataset.price;
        if (priceStr !== '') {
            hasPrices = true;
            const price = parseFloat(priceStr) || 0;
            const subtotal = price * qty;
            currentTotal += subtotal;
            
            const subCell = row.querySelector('.art-subtotal');
            if (subCell) {
                if (qty === 0) {
                    subCell.innerHTML = '<span style="color:var(--mk-text-secondary);">$0.00</span>';
                } else {
                    subCell.textContent = '$' + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
            }
        }
    });
    
    if (hasPrices) {
        const totalCell = document.getElementById('totalEstimado');
        if (totalCell) {
            totalCell.textContent = '$' + currentTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    }

    const el = document.getElementById('modSummary');
    const txt = document.getElementById('modText');
    const btn = document.getElementById('btnAprobar');
    if (rejected === 0 && adjusted === 0) {
        if (el) el.style.display = 'none';
    } else {
        const parts = [];
        if (rejected > 0) parts.push(rejected + ' renglón(es) rechazado(s)');
        if (adjusted > 0) parts.push(adjusted + ' cantidad(es) ajustada(s)');
        if (txt) txt.textContent = parts.join(', ');
        if (el) el.style.display = '';
    }
}
</script>
@endif

@endsection
