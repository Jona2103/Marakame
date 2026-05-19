@extends('layouts.clinical')

@section('page-title', 'Consulta de Pagaré')

@section('content')
<div class="page-header">
    <h1 class="page-title">Consulta de Pagaré</h1>
    <p class="text-muted mb-0">Gestión y seguimiento de compromisos financieros de pacientes.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div x-data="consultaPagare()" x-init="init()">

    {{-- Buscador --}}
    <div class="content-card mb-4">
        <div class="card-header-mk">
            <i class="fas fa-magnifying-glass me-2"></i>Búsqueda Global
        </div>
        <div class="card-body p-4">
            <div class="position-relative" x-ref="busquedaWrap">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar paciente por nombre o clave..."
                           x-model="busqueda" @input.debounce.300ms="buscar()" @focus="mostrarDrop = resultados.length > 0">
                    <span class="input-group-text" x-show="buscando">
                        <span class="spinner-border spinner-border-sm text-muted"></span>
                    </span>
                </div>

                {{-- Dropdown --}}
                <div x-show="mostrarDrop" x-cloak
                     class="position-absolute top-100 start-0 end-0 border rounded-3 bg-white shadow-sm z-3 overflow-hidden">
                    <template x-for="p in resultados" :key="p.paciente_id">
                        <button type="button" class="w-100 text-start border-0 border-bottom px-4 py-3 bg-white hover-bg"
                                @click="seleccionar(p)">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:32px;height:32px">
                                    <i class="fas fa-user text-primary small"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold" x-text="p.paciente_nombre"></div>
                                    <small class="text-muted" x-text="p.clave + ' · ' + p.estado"></small>
                                </div>
                            </div>
                        </button>
                    </template>
                    <div x-show="!buscando && resultados.length === 0" class="px-4 py-3 text-muted small">
                        Sin resultados.
                    </div>
                </div>
            </div>

            {{-- Paciente seleccionado --}}
            <div x-show="paciente" x-cloak class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3 p-3 rounded bg-light border">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Paciente</small>
                            <span class="fw-semibold" x-text="paciente?.paciente_nombre"></span>
                            <small class="text-muted d-block" x-text="paciente?.clave + ' · ' + paciente?.estado"></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3 p-3 rounded bg-light border">
                        <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px">
                            <i class="fas fa-user-tie text-secondary"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Responsable</small>
                            <span class="fw-semibold" x-text="paciente?.responsable_nombre ?? '—'"></span>
                            <small class="text-muted d-block" x-show="paciente?.telefono">
                                <i class="fas fa-phone me-1"></i><span x-text="paciente?.telefono"></span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Loading --}}
    <div x-show="cargando" x-cloak class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-muted mt-2">Cargando pagaré...</p>
    </div>

    {{-- Sin pagaré --}}
    <template x-if="!cargando && paciente && !pagareData">
        <div class="content-card">
            <div class="card-body text-center py-5">
                <i class="fas fa-file-invoice fa-3x text-muted mb-3 d-block"></i>
                <p class="fw-semibold mb-1">Sin pagaré registrado</p>
                <p class="text-muted small">Este paciente no tiene un pagaré asociado.</p>
            </div>
        </div>
    </template>

    {{-- Detalle del pagaré --}}
    <template x-if="!cargando && pagareData">
        <div class="row g-4">

            {{-- Panel izquierdo: detalles --}}
            <div class="col-lg-5">
                <div class="content-card mb-4">
                    <div class="card-header-mk d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-file-contract me-2"></i>Detalles del Pagaré</span>
                        <span :class="{
                            'badge-status badge-active':   pagareData.pagare.estado === 'LIQUIDADO',
                            'badge-status badge-inactive': esVencido,
                            'badge-status badge-pending':  !esVencido && pagareData.pagare.estado !== 'LIQUIDADO',
                        }">
                            <span x-text="pagareData.pagare.estado === 'LIQUIDADO' ? 'Liquidado' : (esVencido ? 'Vencido' : 'Vigente')"></span>
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-1">Folio</p>
                        <p class="fs-4 fw-bold text-primary mb-4" x-text="'#' + pagareData.pagare.folio"></p>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 rounded bg-light border">
                                    <small class="text-muted d-block">Emisión</small>
                                    <span class="fw-semibold" x-text="fmtFecha(pagareData.pagare.fecha_firma)"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded bg-light border">
                                    <small class="text-muted d-block">Vencimiento</small>
                                    <span class="fw-semibold" x-text="fmtFecha(pagareData.pagare.fecha_vencimiento)"></span>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted small mb-1">Monto original</p>
                        <p class="fs-3 fw-bold mb-4" x-text="fmtMXN(pagareData.pagare.monto)"></p>

                        <template x-if="pagareData.pagare.estado !== 'LIQUIDADO'">
                            <div :class="esVencido ? 'bg-danger-subtle border-danger' : 'bg-primary-subtle border-primary'"
                                 class="rounded p-3 border d-flex gap-2">
                                <i :class="esVencido ? 'fas fa-triangle-exclamation text-danger' : 'fas fa-circle-info text-primary'"
                                   class="mt-1 flex-shrink-0"></i>
                                <div>
                                    <p :class="esVencido ? 'text-danger' : 'text-primary'" class="fw-bold small mb-1"
                                       x-text="esVencido ? 'Recordatorio de seguimiento' : 'Pagaré vigente'"></p>
                                    <p :class="esVencido ? 'text-danger' : 'text-primary'" class="small mb-0"
                                       x-text="esVencido
                                           ? 'El pagaré se encuentra vencido. Se sugiere contactar al departamento jurídico si el saldo no es cubierto en los próximos 15 días hábiles.'
                                           : 'Vence el ' + fmtFecha(pagareData.pagare.fecha_vencimiento) + '. Saldo pendiente: ' + fmtMXN(pagareData.saldo_pendiente)">
                                    </p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Progreso --}}
                <div class="content-card">
                    <div class="card-header-mk">Progreso del Convenio</div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted fw-semibold text-uppercase">Avance general</small>
                            <small class="fw-bold text-primary" x-text="porcentaje.toFixed(1) + '%'"></small>
                        </div>
                        <div class="progress mb-4" style="height:8px">
                            <div class="progress-bar bg-primary" :style="`width:${porcentaje}%`"></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 rounded bg-success-subtle border border-success border-opacity-25">
                                    <small class="text-success d-block mb-1">Total validado</small>
                                    <span class="fw-bold text-success" x-text="fmtMXN(pagareData.total_abonado)"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded bg-danger-subtle border border-danger border-opacity-25">
                                    <small class="text-danger d-block mb-1">Saldo pendiente</small>
                                    <span class="fw-bold text-danger" x-text="fmtMXN(pagareData.saldo_pendiente)"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel derecho: historial de abonos --}}
            <div class="col-lg-7">
                <div class="content-card">
                    <div class="card-header-mk d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-money-bill-wave me-2"></i>Historial de Pagos</span>
                        @canWrite
                        <button type="button" class="btn btn-sm btn-outline-primary"
                                x-show="pagareData.pagare.estado !== 'LIQUIDADO' && pagareData.saldo_pendiente > 0"
                                @click="modalAbono = true">
                            <i class="fas fa-plus me-1"></i> Registrar Abono
                        </button>
                        @endCanWrite
                    </div>
                    <div class="table-responsive">
                        <table class="mk-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th>Forma</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="pagareData.todos_abonos.length === 0">
                                    <tr><td colspan="5" class="text-center text-muted py-4 fst-italic">Sin abonos registrados</td></tr>
                                </template>
                                <template x-for="ab in pagareData.todos_abonos" :key="ab.abono_id">
                                    <tr>
                                        <td x-text="fmtFecha(ab.fecha_pago)"></td>
                                        <td x-text="ab.concepto"></td>
                                        <td x-text="ab.forma_pago"></td>
                                        <td class="fw-semibold" x-text="fmtMXN(ab.monto)"></td>
                                        <td>
                                            <span :class="ab.estado === 'VALIDADO' ? 'badge-status badge-active' : 'badge-status badge-pending'"
                                                  x-text="ab.estado === 'VALIDADO' ? 'Validado' : 'Pendiente'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-top d-flex justify-content-between small">
                        <span class="text-muted" x-text="pagareData.todos_abonos.length + ' abonos registrados'"></span>
                        <span class="text-muted">
                            Validado: <strong class="text-success" x-text="fmtMXN(pagareData.total_abonado)"></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- Modal: Registrar Abono --}}
    <div class="modal fade" id="modalAbono" tabindex="-1" x-show="modalAbono" x-cloak>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-dollar-sign me-2"></i>Registrar Acuerdo de Pago</h5>
                    <button type="button" class="btn-close" @click="modalAbono = false"></button>
                </div>
                <form :action="`{{ url('ADM/FinancieroJuridico/ConsultaPagareEgreso') }}/${pagareData?.pagare?.pagare_id}/abono`"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-secondary py-2 d-flex justify-content-between">
                            <small>Saldo pendiente</small>
                            <strong class="text-danger" x-text="fmtMXN(pagareData?.saldo_pendiente)"></strong>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Monto del Abono</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="monto" class="form-control" step="0.01" min="0.01"
                                       :max="pagareData?.saldo_pendiente" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Fecha de Pago</label>
                            <input type="date" name="fecha_pago" class="form-control" :max="fechaHoy" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Concepto</label>
                            <input type="text" name="concepto" class="form-control"
                                   placeholder="Ej. Abono Inicial" value="Abono Programado" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Forma de Pago</label>
                            <select name="forma_pago" class="form-select" required>
                                <option>Efectivo</option>
                                <option>Transferencia</option>
                                <option>Depósito</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Comprobante (opcional)</label>
                            <input type="file" name="comprobante" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-check-circle me-1"></i> Confirmar Abono
                        </button>
                        <button type="button" class="btn btn-outline-secondary" @click="modalAbono = false">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function consultaPagare() {
    return {
        busqueda:   '',
        resultados: [],
        mostrarDrop: false,
        buscando:   false,
        paciente:   null,
        pagareData: null,
        cargando:   false,
        modalAbono: false,
        fechaHoy:   new Date().toISOString().split('T')[0],

        get esVencido() {
            if (!this.pagareData?.pagare?.fecha_vencimiento) return false;
            if (this.pagareData.pagare.estado === 'LIQUIDADO') return false;
            return new Date(this.pagareData.pagare.fecha_vencimiento + 'T00:00:00') < new Date();
        },
        get porcentaje() {
            const total = this.pagareData?.todos_pagares?.reduce((s, p) => s + Number(p.monto), 0) || 0;
            if (!total) return 0;
            return Math.min((this.pagareData.total_abonado / total) * 100, 100);
        },

        init() {
            document.addEventListener('click', (e) => {
                if (!this.$refs.busquedaWrap?.contains(e.target)) this.mostrarDrop = false;
            });
        },

        async buscar() {
            if (this.busqueda.length < 2) { this.resultados = []; this.mostrarDrop = false; return; }
            this.buscando = true;
            try {
                const res = await fetch(`{{ route('ADM.FinancieroJuridico.buscarPaciente') }}?q=${encodeURIComponent(this.busqueda)}`);
                this.resultados = await res.json();
                this.mostrarDrop = true;
            } catch (e) { console.error(e); }
            finally { this.buscando = false; }
        },

        async seleccionar(p) {
            this.paciente = p;
            this.busqueda = p.paciente_nombre;
            this.mostrarDrop = false;
            this.pagareData = null;
            this.cargando = true;
            try {
                const res = await fetch(`{{ route('ADM.FinancieroJuridico.buscarPagare') }}?paciente_id=${p.paciente_id}`);
                this.pagareData = await res.json();
            } catch (e) { console.error(e); }
            finally { this.cargando = false; }
        },

        fmtMXN(n) {
            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(n ?? 0);
        },
        fmtFecha(str) {
            if (!str) return '—';
            const d = new Date(str + 'T00:00:00');
            return d.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
        },
    };
}
</script>
@endsection
