@extends('layouts.clinical')

@section('page-title', 'Registro de Convenio de Costos')

@section('content')
<div x-data="convenioCostos()" x-init="init()">

<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1 class="page-title">Registro de Convenio de Costos</h1>
        <p class="text-muted mb-0">Registre el acuerdo de pago y genere los pagarés correspondientes.</p>
    </div>
    @canWrite
    <button type="button" class="btn btn-primary"
            :disabled="tieneConvenio || guardando || !pacienteId"
            @click="confirmar()">
        <i class="fas fa-check me-1"></i>
        <span x-text="guardando ? 'Guardando...' : 'Confirmar e Imprimir'"></span>
    </button>
    @endCanWrite
</div>

{{-- Alerta convenio activo --}}
<div x-show="tieneConvenio" x-cloak class="alert alert-warning d-flex align-items-start gap-3">
    <i class="fas fa-triangle-exclamation mt-1 flex-shrink-0"></i>
    <div>
        <strong>Convenio vigente encontrado.</strong>
        Este paciente ya tiene un convenio activo hasta el
        <strong x-text="convenioActivo ? fmtFecha(convenioActivo.fecha_fin) : '—'"></strong>.
        No es posible registrar uno nuevo mientras esté vigente.
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- Búsqueda de paciente --}}
    <div class="col-12">
        <div class="content-card">
            <div class="card-header-mk"><i class="fas fa-user me-2"></i>Búsqueda de Paciente</div>
            <div class="card-body p-4">
                <div class="position-relative mb-4" x-ref="busquedaWrap">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="ID o Nombre del paciente..."
                               x-model="busqueda" @input.debounce.300ms="buscar()" @focus="mostrarDrop = resultados.length > 0">
                        <span class="input-group-text" x-show="buscando">
                            <span class="spinner-border spinner-border-sm text-muted"></span>
                        </span>
                    </div>

                    <div x-show="mostrarDrop" x-cloak
                         class="position-absolute top-100 start-0 end-0 border rounded-3 bg-white shadow-sm z-3 overflow-hidden">
                        <template x-for="p in resultados" :key="p.paciente_id">
                            <button type="button" class="w-100 text-start border-0 border-bottom px-4 py-2 bg-white"
                                    @click="seleccionar(p)">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                         style="width:28px;height:28px">
                                        <i class="fas fa-user text-primary small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small" x-text="p.paciente_nombre"></div>
                                        <small class="text-muted" x-text="p.clave + ' · ' + p.estado"></small>
                                    </div>
                                </div>
                            </button>
                        </template>
                        <div x-show="!buscando && resultados.length === 0" class="px-4 py-3 text-muted small">Sin resultados</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-uppercase text-muted">Datos del Paciente</label>
                        <div class="d-flex align-items-center gap-3 p-3 rounded bg-light border" style="min-height:72px">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:40px;height:40px">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <template x-if="paciente">
                                <div>
                                    <div class="fw-semibold" x-text="paciente.nombre"></div>
                                    <small class="text-primary"><i class="fas fa-id-badge me-1"></i>ID: <span x-text="paciente.clave"></span></small>
                                    <span class="badge bg-success-subtle text-success ms-1" x-text="paciente.estado"></span>
                                </div>
                            </template>
                            <template x-if="!paciente">
                                <span class="text-muted small">Sin paciente seleccionado</span>
                            </template>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-uppercase text-muted">Responsable Jurídico / Financiero</label>
                        <div class="d-flex align-items-center gap-3 p-3 rounded bg-light border" style="min-height:72px">
                            <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:40px;height:40px">
                                <i class="fas fa-user-tie text-secondary"></i>
                            </div>
                            <template x-if="responsable">
                                <div>
                                    <div class="fw-semibold" x-text="responsable.nombre"></div>
                                    <small class="text-muted" x-text="'Parentesco: ' + responsable.parentesco"></small><br>
                                    <small class="text-muted"><i class="fas fa-phone me-1"></i><span x-text="responsable.telefono"></span></small>
                                </div>
                            </template>
                            <template x-if="!responsable">
                                <span class="text-muted small">Sin responsable asignado</span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Configuración de convenio --}}
    <div class="col-12">
        <div class="content-card" :class="tieneConvenio ? 'opacity-50 pe-none' : ''">
            <div class="card-header-mk d-flex align-items-center justify-content-between">
                <span><i class="fas fa-file-contract me-2"></i>Configuración de Convenio</span>
                <span x-show="tieneConvenio" class="badge bg-warning-subtle text-warning border border-warning border-opacity-25">
                    <i class="fas fa-lock me-1"></i>Solo lectura
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold">Tipo de Tratamiento</label>
                        <input type="text" class="form-control" placeholder="Ej. Internamiento Intensivo"
                               x-model="tipoTratamiento" :disabled="tieneConvenio">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold">Monto Total del Convenio</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" placeholder="6550.00"
                                   x-model="montoTotal" :disabled="tieneConvenio" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold">Cantidad de Pagarés</label>
                        <input type="number" class="form-control" placeholder="1" min="1"
                               x-model="cantidadPagos" :disabled="tieneConvenio">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold">Frecuencia de Pagarés</label>
                        <select class="form-select" x-model="frecuencia" :disabled="tieneConvenio">
                            <option value="SEMANAL">Semanal</option>
                            <option value="QUINCENAL">Quincenal</option>
                            <option value="MENSUAL">Mensual</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Pago Inicial / Anticipo</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" placeholder="3500.00"
                                   x-model="pagoInicial" :disabled="tieneConvenio" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Concepto del Anticipo</label>
                        <input type="text" class="form-control" placeholder="Anticipo"
                               x-model="pagoInicialConcepto" :disabled="tieneConvenio">
                    </div>
                </div>

                {{-- Resumen calculado --}}
                <template x-if="montoPorPago">
                    <div class="alert alert-primary py-2 d-flex align-items-center gap-2 mb-3">
                        <i class="fas fa-circle-check flex-shrink-0"></i>
                        <span x-text="resumenTexto"></span>
                    </div>
                </template>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Fecha de Inicio</label>
                        <input type="date" class="form-control" x-model="fechaInicio" :disabled="tieneConvenio">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Fecha Fin (calculada)</label>
                        <div class="d-flex align-items-center p-2 rounded bg-primary-subtle border border-primary border-opacity-10">
                            <i class="fas fa-lock text-primary me-2"></i>
                            <span class="fw-semibold" x-text="fechaFinDisplay"></span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Observaciones Generales</label>
                    <textarea class="form-control" rows="3"
                              placeholder="Notas sobre condiciones especiales, descuentos aplicados o acuerdos específicos..."
                              x-model="observaciones" :disabled="tieneConvenio"></textarea>
                </div>

                <div>
                    <label class="form-label small fw-semibold">Método de Pago</label>
                    <div class="d-flex gap-4">
                        @foreach(['Efectivo','Transferencia','Depósito'] as $fp)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodoPago"
                                   value="{{ $fp }}" x-model="metodoPago" :disabled="tieneConvenio">
                            <label class="form-check-label">{{ $fp }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Toast --}}
<template x-if="toast">
    <div :class="toast.tipo === 'success' ? 'bg-success text-white' : 'bg-danger text-white'"
         class="position-fixed bottom-0 end-0 m-4 rounded-3 shadow px-4 py-3 d-flex align-items-center gap-3"
         style="z-index:9999; min-width:260px">
        <i :class="toast.tipo === 'success' ? 'fas fa-check-circle' : 'fas fa-triangle-exclamation'"></i>
        <span x-text="toast.mensaje" class="flex-grow-1"></span>
        <button type="button" class="btn-close btn-close-white" @click="toast = null"></button>
    </div>
</template>

</div>

<script>
function convenioCostos() {
    const hoy = new Date().toISOString().split('T')[0];
    return {
        busqueda:     '',
        resultados:   [],
        mostrarDrop:  false,
        buscando:     false,
        paciente:     null,
        responsable:  null,
        pacienteId:   null,
        responsableId: null,
        convenioActivo: null,
        tipoTratamiento: '',
        montoTotal:    '6550',
        cantidadPagos: '1',
        frecuencia:    'QUINCENAL',
        metodoPago:    'Efectivo',
        fechaInicio:   hoy,
        observaciones: '',
        pagoInicial:   '3500',
        pagoInicialConcepto: 'Anticipo',
        toast:         null,
        guardando:     false,

        get tieneConvenio() { return !!this.convenioActivo; },

        get montoPorPago() {
            const restante = Math.max(0, Number(this.montoTotal || 0) - Number(this.pagoInicial || 0));
            const n = Number(this.cantidadPagos);
            return restante > 0 && n > 0 ? (restante / n).toFixed(2) : null;
        },

        get resumenTexto() {
            let txt = '';
            if (Number(this.pagoInicial) > 0)
                txt += `Anticipo de ${this.fmtMXN(this.pagoInicial)} + `;
            txt += `${this.cantidadPagos} pagaré${Number(this.cantidadPagos) !== 1 ? 's' : ''} de ${this.fmtMXN(this.montoPorPago)} (${this.frecuencia.toLowerCase()}) = Total ${this.fmtMXN(this.montoTotal)}`;
            return txt;
        },

        get fechaFinDisplay() {
            if (!this.fechaInicio || !this.cantidadPagos || !this.frecuencia) return 'Se calcula automáticamente';
            const d = new Date(this.fechaInicio + 'T00:00:00');
            for (let i = 0; i < Number(this.cantidadPagos); i++) {
                if (this.frecuencia === 'SEMANAL')        d.setDate(d.getDate() + 7);
                else if (this.frecuencia === 'QUINCENAL') d.setDate(d.getDate() + 14);
                else                                       d.setMonth(d.getMonth() + 1);
            }
            return d.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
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
            this.paciente     = { nombre: p.paciente_nombre, clave: p.clave, estado: p.estado };
            this.responsable  = { nombre: p.responsable_nombre, parentesco: p.parentesco, telefono: p.telefono };
            this.pacienteId   = p.paciente_id;
            this.responsableId = p.responsable_id ?? null;
            this.busqueda     = p.paciente_nombre;
            this.mostrarDrop  = false;
            this.convenioActivo = null;
            this.tipoTratamiento = '';
            this.montoTotal    = '6550';
            this.cantidadPagos = '1';
            this.frecuencia    = 'QUINCENAL';
            this.metodoPago    = 'Efectivo';
            this.fechaInicio   = new Date().toISOString().split('T')[0];
            this.observaciones = '';
            this.pagoInicial   = '3500';
            this.pagoInicialConcepto = 'Anticipo';

            try {
                const res     = await fetch(`{{ route('ADM.FinancieroJuridico.buscarConvenio') }}?paciente_id=${p.paciente_id}`);
                const conv    = await res.json();
                if (conv?.convenio_id) {
                    this.convenioActivo = conv;
                    this.tipoTratamiento = conv.tipo_cobertura ?? '';
                    this.montoTotal      = String(conv.monto_total ?? '');
                    this.cantidadPagos   = String(conv.cantidad_pagos ?? '');
                    this.frecuencia      = conv.frecuencia ?? 'QUINCENAL';
                    this.metodoPago      = conv.metodo_pago ?? 'Efectivo';
                    this.fechaInicio     = conv.fecha_inicio ?? hoy;
                    this.observaciones   = conv.observaciones ?? '';
                    this.pagoInicial     = String(conv.pago_inicial ?? '0');
                    this.pagoInicialConcepto = conv.pago_inicial_concepto ?? 'Anticipo';
                }
            } catch (e) { console.error(e); }
        },

        async confirmar() {
            if (this.guardando)         return;
            if (!this.pacienteId)       return this.showToast('Selecciona un paciente');
            if (this.tieneConvenio)     return this.showToast('Este paciente ya tiene un convenio vigente');
            if (!this.tipoTratamiento)  return this.showToast('Ingresa el tipo de tratamiento');
            if (!this.montoTotal)       return this.showToast('Ingresa el monto total');
            if (Number(this.pagoInicial || 0) >= Number(this.montoTotal))
                return this.showToast('El pago inicial no puede ser mayor o igual al monto total');
            if (!this.cantidadPagos || Number(this.cantidadPagos) < 1)
                return this.showToast('Ingresa la cantidad de pagarés');
            if (!this.fechaInicio) return this.showToast('Ingresa la fecha de inicio');

            this.guardando = true;
            try {
                const resp = await fetch('{{ route('ADM.FinancieroJuridico.registrarConvenio') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        paciente_id:           this.pacienteId,
                        responsable_id:        this.responsableId,
                        tipo_cobertura:        this.tipoTratamiento,
                        monto_total:           this.montoTotal,
                        pago_inicial:          this.pagoInicial || 0,
                        pago_inicial_concepto: this.pagoInicialConcepto,
                        cantidad_pagos:        this.cantidadPagos,
                        frecuencia:            this.frecuencia,
                        metodo_pago:           this.metodoPago,
                        fecha_inicio:          this.fechaInicio,
                        observaciones:         this.observaciones,
                    }),
                });
                const data = await resp.json();
                if (resp.ok) {
                    this.showToast('Convenio registrado correctamente.', 'success');
                    this.paciente = null;
                    this.responsable = null;
                    this.pacienteId = null;
                    this.convenioActivo = null;
                    this.busqueda = '';
                } else {
                    const first = Object.values(data.errors ?? {})[0];
                    this.showToast(Array.isArray(first) ? first[0] : (first ?? 'Error al registrar'));
                }
            } catch (e) {
                this.showToast('Error de conexión');
            } finally {
                this.guardando = false;
            }
        },

        showToast(mensaje, tipo = 'error') {
            this.toast = { mensaje, tipo };
            setTimeout(() => this.toast = null, 4000);
        },

        fmtMXN(n) {
            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(n ?? 0);
        },
        fmtFecha(str) {
            if (!str) return '—';
            return new Date(str + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
        },
    };
}
</script>
@endsection
