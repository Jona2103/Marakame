@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
.reject-form { display:none; }
.reject-form.open { display:block; }
.qty-input {
  width:72px; text-align:center;
  border:1px solid #E5E5E5; border-radius:6px;
  padding:4px 8px; font-size:12px; font-weight:600;
}
.qty-input:focus { outline:none; border-color:var(--mk-primary); }
.qty-input.is-invalid { border-color:#DC2626; }
</style>
@endpush

@section('content')

@php
use Carbon\Carbon;
$hoy = Carbon::now()->startOfDay();
$fnec = $requisicion->fecha_necesaria;
$fnecVencida = $fnec && $fnec->lt($hoy) && ! in_array($requisicion->estatus, ['aprobada','rechazada']);

$esRechazada = $requisicion->estatus === 'rechazada';
$esAprobada  = $requisicion->estatus === 'aprobada';
$esBorrador  = $requisicion->estatus === 'borrador';
$esCreador   = $requisicion->creado_por === auth()->user()->id_usuario;

$rolClave = auth()->user()->personal?->rol_clave ?? '';
$puedeAprobarJefe       = in_array($rolClave, ['jefe_clinico','jefe_medico','jefa_admisiones','jefa_administracion','director','director_admin','admin'], true);
$puedeAprobarMateriales = in_array($rolClave, ['encargada_materiales','asistente_contable','finance','director','director_admin','admin'], true);
$puedeAprobarJefaAdm    = in_array($rolClave, ['jefa_administracion','director','director_admin','admin'], true);
$puedeAprobarDir        = in_array($rolClave, ['director','director_admin','admin'], true);

$pasos = [
    [
        'label'  => 'Solicitud creada',
        'meta'   => ($requisicion->area_solicitante ?? 'Administración') . ' · ' . Carbon::parse($requisicion->fecha_solicitud)->isoFormat('D MMM YYYY')
                  . ' · ' . ($requisicion->creadoPor?->name ?: 'Sin nombre'),
        'estado' => 'ok',
        'icon'   => 'fa-paper-plane',
    ],
    [
        'label'  => 'Jefe de Área',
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
        'label'  => 'Rec. Materiales',
        'meta'   => $requisicion->aprobacion_administracion
            ? 'Aprobado el ' . ($requisicion->administracion_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'pendiente_administracion' ? 'En revisión' : 'Pendiente'),
        'estado' => $requisicion->aprobacion_administracion ? 'ok'
            : ($requisicion->estatus === 'pendiente_administracion' ? 'wait' : 'no'),
        'icon'   => 'fa-boxes',
    ],
    [
        'label'  => 'Jefa de Adm.',
        'meta'   => $requisicion->aprobacion_jefa_adm
            ? 'Aprobado el ' . ($requisicion->jefa_adm_aprobado_en?->isoFormat('D MMM YYYY') ?? 'fecha desconocida')
            : ($requisicion->estatus === 'pendiente_jefa_adm' ? 'En revisión' : 'Pendiente'),
        'estado' => $requisicion->aprobacion_jefa_adm ? 'ok'
            : ($requisicion->estatus === 'pendiente_jefa_adm' ? 'wait' : 'no'),
        'icon'   => 'fa-user-shield',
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
                        <a href="{{ route('ADM.Requisiciones.index') }}">Requisiciones</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $requisicion->folio_requisicion }}</li>
                </ol>
            </nav>
            <h1 class="mb-0">{{ $requisicion->folio_requisicion }}</h1>
        </div>
        <x-mk-status-pill :status="$requisicion->estatus" />
    </div>
</div>

<div class="row g-4">

    {{-- ── Columna principal ── --}}
    <div class="col-lg-8">

        {{-- Encabezado --}}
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
                    @if($requisicion->area_solicitante)
                    <span>
                        <i class="fas fa-building me-1"></i>
                        {{ $requisicion->area_solicitante }}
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

        {{-- Artículos --}}
        @if($requisicion->canBeApproved('administracion') && $puedeAprobarMateriales)
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'administracion']) }}" id="approveForm">
            @csrf
        @endif

        <div class="content-card animate-in animate-delay-1">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
                    Artículos solicitados
                    @if($requisicion->canBeApproved('administracion') && $puedeAprobarMateriales)
                        <span style="font-size:11px;font-weight:400;color:var(--mk-text-secondary);" class="ms-2">— ajusta cantidades aprobadas</span>
                    @endif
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
                <div class="table-responsive">
                    <table class="table mk-table mb-0">
                        <caption class="sr-only">Artículos de la requisición</caption>
                        <thead>
                            <tr>
                                <th scope="col" style="width:36px;">#</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Unidad</th>
                                <th scope="col" class="text-end">Cant. solicitada</th>
                                <th scope="col" class="text-end">Cant. aprobada</th>
                                <th scope="col" class="text-end">Precio unit.</th>
                                <th scope="col" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requisicion->articulos as $i => $art)
                            <tr>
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
                                </td>
                                <td style="font-size:13px;">{{ $art->unidad }}</td>
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:700;">
                                    {{ $art->cantidad_solicitada }}
                                </td>
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:700;color:#16A34A;">
                                    @if($requisicion->canBeApproved('administracion') && $puedeAprobarMateriales)
                                        <input type="number" name="cantidades[{{ $art->id }}]"
                                               class="qty-input"
                                               value="{{ $art->cantidad_aprobada ?? $art->cantidad_solicitada }}"
                                               min="0" max="{{ $art->cantidad_solicitada }}"
                                               data-max="{{ $art->cantidad_solicitada }}">
                                    @else
                                        {{ $art->cantidad_aprobada ?? 'Por definir' }}
                                    @endif
                                </td>
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-size:13px;">
                                    @if($art->precio_unitario !== null)
                                        ${{ number_format((float) $art->precio_unitario, 2) }}
                                    @else
                                        <span style="color:var(--mk-text-secondary);">—</span>
                                    @endif
                                </td>
                                <td class="text-end" style="font-variant-numeric:tabular-nums;font-size:13px;font-weight:600;">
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
                                <td colspan="6"
                                    style="padding:10px 12px;font-size:12px;color:var(--mk-text-secondary);font-weight:600;text-align:right;">
                                    Total estimado
                                </td>
                                <td style="padding:10px 12px;text-align:right;font-weight:800;font-size:16px;font-variant-numeric:tabular-nums;color:var(--mk-primary);">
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

        @if($requisicion->canBeApproved('administracion') && $puedeAprobarMateriales)
        </form>
        @endif

    </div>

    {{-- ── Sidebar derecho ── --}}
    <div class="col-lg-4">

        {{-- Panel de acción: Borrador --}}
        @if($esBorrador && $esCreador)
        <div class="d-flex flex-column gap-2 mb-4">
            <form method="POST"
                  action="{{ route('ADM.Requisiciones.destroy', $requisicion) }}"
                  onsubmit="if(!confirm('¿Eliminar este borrador? Esta acción no se puede deshacer.')){return false;}this.querySelector('[type=submit]').disabled=true;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm w-100"
                        style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:var(--mk-radius);font-size:12px;font-weight:600;padding:7px;">
                    <i class="fas fa-trash me-1"></i>Eliminar borrador
                </button>
            </form>
        </div>

        {{-- Panel de acción: Jefe de Área --}}
        @elseif($requisicion->canBeApproved('jefe_area') && $puedeAprobarJefe)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #D97706;background:rgba(245,158,11,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#D97706;margin-bottom:10px;">
                    <i class="fas fa-user-tie me-2"></i>Aprobación Jefe de Área
                </div>
                <p style="font-size:13px;color:var(--mk-text-secondary);line-height:1.6;margin-bottom:16px;">
                    Revisa la solicitud y apruébala para que pase a Recursos Materiales.
                </p>

                <form method="POST"
                      action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefe_area']) }}"
                      class="mb-3"
                      onsubmit="this.querySelector('[type=submit]').disabled=true;">
                    @csrf
                    <button type="submit" class="btn btn-primary-mk w-100">
                        <i class="fas fa-check me-2"></i>Aprobar y enviar a Rec. Materiales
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
                          action="{{ route('ADM.Requisiciones.reject', $requisicion) }}"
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
                        @error('motivo_rechazo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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

        {{-- Panel de acción: Recursos Materiales --}}
        @elseif($requisicion->canBeApproved('administracion') && $puedeAprobarMateriales)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #EA580C;background:rgba(234,88,12,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#EA580C;margin-bottom:10px;">
                    <i class="fas fa-boxes me-2"></i>Revisión de Recursos Materiales
                </div>
                <p style="font-size:13px;color:var(--mk-text-secondary);line-height:1.6;margin-bottom:16px;">
                    Ajusta las cantidades aprobadas en la tabla y confirma para pasar a la Jefa de Administración.
                </p>

                <button type="submit" form="approveForm"
                        class="btn btn-primary-mk w-100 mb-3"
                        onsubmit="this.disabled=true;">
                    <i class="fas fa-check me-2"></i>Confirmar y pasar a Jefa de Adm.
                </button>

                <button type="button" id="btnRechazar"
                        class="btn w-100"
                        style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:var(--mk-radius);font-size:13px;font-weight:600;padding:9px;"
                        onclick="document.querySelector('.reject-form').classList.toggle('open');this.style.display='none';">
                    <i class="fas fa-times me-2"></i>Rechazar solicitud
                </button>

                <div class="reject-form mt-3">
                    <form method="POST"
                          action="{{ route('ADM.Requisiciones.reject', $requisicion) }}"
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
                        @error('motivo_rechazo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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

        {{-- Panel de acción: Jefa de Administración --}}
        @elseif($requisicion->canBeApproved('jefa_adm') && $puedeAprobarJefaAdm)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #2563EB;background:rgba(37,99,235,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#2563EB;margin-bottom:10px;">
                    <i class="fas fa-user-shield me-2"></i>Revisión Jefa de Administración
                </div>
                <p style="font-size:13px;color:var(--mk-text-secondary);line-height:1.6;margin-bottom:16px;">
                    Revisa las cantidades ajustadas por Recursos Materiales antes de enviar a Dirección.
                </p>

                <form method="POST"
                      action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefa_adm']) }}"
                      class="mb-3"
                      onsubmit="this.querySelector('[type=submit]').disabled=true;">
                    @csrf
                    <button type="submit" class="btn btn-primary-mk w-100">
                        <i class="fas fa-check me-2"></i>Aprobar y enviar a Dirección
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
                          action="{{ route('ADM.Requisiciones.reject', $requisicion) }}"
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
                        @error('motivo_rechazo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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

        {{-- Panel de acción: Dirección --}}
        @elseif($requisicion->canBeApproved('direccion') && $puedeAprobarDir)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #7C3AED;background:rgba(124,58,237,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#7C3AED;margin-bottom:10px;">
                    <i class="fas fa-building me-2"></i>Autorización Dirección General
                </div>
                <p style="font-size:13px;color:var(--mk-text-secondary);line-height:1.6;margin-bottom:16px;">
                    Aprobación final. Tras autorizar se podrá generar la Orden de Compra.
                </p>

                <form method="POST"
                      action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'direccion']) }}"
                      class="mb-3"
                      onsubmit="this.querySelector('[type=submit]').disabled=true;">
                    @csrf
                    <button type="submit" class="btn btn-primary-mk w-100">
                        <i class="fas fa-check-double me-2"></i>Autorizar Requisición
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
                          action="{{ route('ADM.Requisiciones.reject', $requisicion) }}"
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
                        @error('motivo_rechazo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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

        {{-- Estado: Aprobada --}}
        @elseif($esAprobada)
        <div class="content-card animate-in mb-4"
             style="border:1.5px solid #16A34A;background:rgba(22,163,74,.03);">
            <div class="card-body p-4">
                <div style="font-size:12px;font-weight:700;color:#16A34A;margin-bottom:10px;">
                    <i class="fas fa-check-circle me-2"></i>Aprobada — lista para Orden de Compra
                </div>
                <a href="{{ route('ADM.OrdenesCompra.create', ['requisicion_id' => $requisicion->id]) }}"
                   class="btn btn-primary-mk w-100">
                    <i class="fas fa-shopping-cart me-2"></i>Generar Orden de Compra
                </a>
            </div>
        </div>
        @endif

        {{-- Workflow stepper --}}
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

        {{-- Acciones secundarias --}}
        <div class="d-flex flex-column gap-2">
            <a href="{{ route('ADM.Requisiciones.print', $requisicion) }}" target="_blank"
               class="btn btn-outline-mk btn-sm">
                <i class="fas fa-print me-2"></i>Imprimir
            </a>
            <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-outline-mk btn-sm">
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

@push('scripts')
<script>
document.querySelectorAll('.qty-input').forEach(function(inp) {
    inp.addEventListener('input', function() {
        var max = parseInt(this.dataset.max) || 0;
        var val = parseInt(this.value) || 0;
        this.classList.toggle('is-invalid', val > max);
    });
});
</script>
@endpush

@endsection
