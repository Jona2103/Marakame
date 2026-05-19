@extends('layouts.clinical')

@section('page-title', 'Registrar Factura de Proveedor')

@section('content')
<div class="page-header">
    <h1 class="page-title">Registrar Factura de Proveedor</h1>
    <p class="text-muted mb-0">Capture los datos de la factura emitida por el proveedor y adjunte el PDF para completar el proceso de pago.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('ADM.FacturaProveedor.store') }}"
      enctype="multipart/form-data"
      x-data="facturaProveedor()" x-init="init()">
    @csrf
    <div class="content-card mb-4">
        <div class="card-header-mk">
            <i class="fas fa-receipt me-2"></i>Detalles de la Factura
        </div>
        <div class="card-body p-4">

            {{-- Alertas de servidor --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Alerta: diferencia de monto --}}
            <div x-show="alertaDiferencia" x-cloak class="alert alert-warning d-flex align-items-start gap-2">
                <i class="fas fa-triangle-exclamation mt-1 flex-shrink-0"></i>
                <p class="mb-0 small" x-text="alertaDiferencia"></p>
            </div>

            {{-- OC lookup --}}
            <div class="mb-4">
                <label class="form-label fw-semibold" for="folio_oc">Número de Orden de Compra</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="folio_oc" class="form-control @error('orden_id') is-invalid @enderror"
                           placeholder="OC-2026-XXX"
                           x-model="folioInput"
                           @blur="buscarOrden()"
                           @keydown.enter.prevent="buscarOrden()"
                           {{ $orden ? 'readonly' : '' }}>
                    <span class="input-group-text" x-show="buscando">
                        <span class="spinner-border spinner-border-sm"></span>
                    </span>
                </div>
                <p x-show="errorBusqueda" x-cloak class="text-danger small mt-1" x-text="errorBusqueda"></p>
                @error('orden_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <input type="hidden" name="orden_id" :value="ordenId">
            </div>

            <div class="row g-3 mb-4">
                {{-- Proveedor --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Proveedor</label>
                    <template x-if="proveedores.length > 1">
                        <select name="proveedor_id" class="form-select" x-model="proveedorId" required>
                            <option value="">Seleccione un proveedor...</option>
                            <template x-for="p in proveedores" :key="p.proveedor_id">
                                <option :value="p.proveedor_id" x-text="p.nombre"></option>
                            </template>
                        </select>
                    </template>
                    <template x-if="proveedores.length <= 1">
                        <div class="d-flex align-items-center gap-2 p-3 rounded bg-success-subtle border border-success border-opacity-25">
                            <i class="fas fa-building text-success"></i>
                            <span class="fw-semibold" x-text="ordenCargada?.proveedor_nombre ?? '—'"></span>
                        </div>
                    </template>
                    <input type="hidden" name="proveedor_id" :value="proveedorId">
                </div>

                {{-- Número de factura --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="numero_factura">Número de Factura del Proveedor</label>
                    <input type="text" id="numero_factura" name="numero_factura"
                           class="form-control @error('numero_factura') is-invalid @enderror"
                           placeholder="F-99283" value="{{ old('numero_factura') }}" required>
                    @error('numero_factura')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Fecha de factura --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="fecha_factura">Fecha de la Factura</label>
                    <input type="date" id="fecha_factura" name="fecha_factura"
                           class="form-control @error('fecha_factura') is-invalid @enderror"
                           value="{{ old('fecha_factura') }}" required>
                    @error('fecha_factura')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Monto facturado --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="monto_facturado">Monto Total Facturado</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" id="monto_facturado" name="monto_facturado"
                               class="form-control fw-bold @error('monto_facturado') is-invalid @enderror"
                               step="0.01" min="0.01" placeholder="0.00"
                               x-model="montoFacturado"
                               value="{{ old('monto_facturado') }}" required>
                        @error('monto_facturado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Validación de monto --}}
            <template x-if="ordenCargada && montoFacturado">
                <div :class="montoCoincide ? 'alert-success border-success' : 'alert-warning border-warning'"
                     class="alert d-flex align-items-start gap-3 mb-4">
                    <i :class="montoCoincide ? 'fas fa-check-circle text-success' : 'fas fa-triangle-exclamation text-warning'"
                       class="mt-1 flex-shrink-0"></i>
                    <div>
                        <p class="fw-bold mb-1" x-text="montoCoincide ? 'Validación de Monto' : 'Diferencia detectada'"></p>
                        <p class="small mb-0"
                           x-text="montoCoincide
                               ? 'Monto Orden de Compra: ' + fmtMXN(ordenCargada.monto_total)
                               : 'Factura: ' + fmtMXN(montoFacturado) + ' · Orden de Compra: ' + fmtMXN(ordenCargada.monto_total) + ' · Diferencia: ' + fmtMXN(Math.abs(parseFloat(montoFacturado) - ordenCargada.monto_total))">
                        </p>
                    </div>
                    <span :class="montoCoincide ? 'badge bg-success' : 'badge bg-warning text-dark'"
                          x-text="montoCoincide ? 'MONTO COINCIDE' : 'REVISAR MONTO'"></span>
                </div>
            </template>

            {{-- Archivo PDF --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Documentación Soporte (PDF)</label>
                <div x-show="!archivoBrief" x-cloak>
                    <label class="d-flex flex-column align-items-center gap-2 border-2 border-dashed rounded p-4 text-center cursor-pointer"
                           style="border-color:#ccc; cursor:pointer"
                           @dragover.prevent @drop.prevent="handleDrop($event)">
                        <div class="rounded p-2 bg-danger-subtle border border-danger border-opacity-25"
                             style="width:40px;height:40px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-file-pdf text-danger"></i>
                        </div>
                        <div>
                            <p class="fw-semibold mb-0">Adjuntar Archivo (PDF)</p>
                            <p class="text-muted small mb-0">Solo .pdf · Máx. 10 MB</p>
                        </div>
                        <input type="file" name="archivo_pdf" accept=".pdf" class="d-none"
                               x-ref="fileInput" @change="handleFile($event)" required>
                    </label>
                </div>
                <div x-show="archivoBrief" x-cloak
                     class="d-flex align-items-center gap-3 p-3 rounded bg-success-subtle border border-success border-opacity-25">
                    <div class="rounded p-2 bg-danger-subtle border border-danger border-opacity-25"
                         style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-file-pdf text-danger"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="fw-semibold mb-0 small" x-text="archivoBrief?.nombre"></p>
                        <p class="text-success small mb-0" x-text="archivoBrief?.size + ' · Cargado correctamente'"></p>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-circle" @click="quitarArchivo()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @error('archivo_pdf')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

        </div>

        {{-- Footer --}}
        <div class="card-footer d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-4">
            <div>
                <p class="small text-muted text-uppercase fw-semibold mb-0">Responsable del Registro</p>
                <p class="fw-bold mb-0">{{ auth()->user()->name }}</p>
                <small class="text-muted">{{ now()->format('d M Y') }}</small>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('ADM.OrdenesCompra.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                <button type="submit" class="btn btn-primary px-5"
                        :disabled="!puedeEnviar">
                    <i class="fas fa-save me-1"></i> Confirmar y Registrar Factura
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function facturaProveedor() {
    return {
        folioInput:     '{{ $orden?->folio ?? '' }}',
        ordenId:        '{{ $orden?->orden_id ?? '' }}',
        ordenCargada:   @json($orden),
        proveedores:    @json($proveedores ?? []),
        proveedorId:    '{{ $orden?->proveedor_id ?? '' }}',
        montoFacturado: '',
        buscando:       false,
        errorBusqueda:  null,
        alertaDiferencia: null,
        archivoBrief:   null,
        hasFile:        false,

        get montoCoincide() {
            if (!this.ordenCargada || !this.montoFacturado) return false;
            return Math.abs(parseFloat(this.montoFacturado) - this.ordenCargada.monto_total) < 0.01;
        },
        get puedeEnviar() {
            return this.ordenId && this.montoFacturado && this.hasFile;
        },

        init() {},

        async buscarOrden() {
            const f = this.folioInput.trim();
            if (!f || this.ordenCargada) return;
            this.buscando = true;
            this.errorBusqueda = null;
            try {
                const res  = await fetch(`{{ route('ADM.FacturaProveedor.buscarOrden') }}?folio=${encodeURIComponent(f)}`);
                const data = await res.json();
                if (!res.ok) {
                    this.ordenCargada = null;
                    this.ordenId = '';
                    this.errorBusqueda = data.error ?? 'Orden no encontrada.';
                    return;
                }
                this.ordenCargada   = data;
                this.ordenId        = data.orden_id;
                this.proveedorId    = data.proveedor_id ?? '';
                this.proveedores    = data.proveedores ?? [];
                this.alertaDiferencia = data.alerta_diferencia ? data.mensaje_diferencia : null;
            } catch {
                this.errorBusqueda = 'Error de conexión.';
            } finally {
                this.buscando = false;
            }
        },

        handleFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.archivoBrief = {
                nombre: file.name,
                size: file.size < 1048576
                    ? `${(file.size / 1024).toFixed(0)} KB`
                    : `${(file.size / 1048576).toFixed(2)} MB`,
            };
            this.hasFile = true;
        },

        handleDrop(e) {
            const file = e.dataTransfer.files[0];
            if (!file || file.type !== 'application/pdf') return;
            const dt = new DataTransfer();
            dt.items.add(file);
            this.$refs.fileInput.files = dt.files;
            this.handleFile({ target: this.$refs.fileInput });
        },

        quitarArchivo() {
            this.archivoBrief = null;
            this.hasFile = false;
            this.$refs.fileInput.value = '';
        },

        fmtMXN(n) {
            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(n ?? 0);
        },
    };
}
</script>
@endsection
