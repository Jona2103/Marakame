@extends('layouts.clinical')

@section('page-title', 'Registro de Depósito Bancario')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1 class="page-title">Registro de Depósito Bancario</h1>
        <p class="text-muted mb-0">Vincule recibos de caja con depósitos bancarios para conciliación de flujos.</p>
    </div>
    <a href="{{ route('ADM.CuadreIngresos.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Cuadre de Ingresos
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('ADM.CuadreIngresos.storeIngreso') }}"
      x-data="ingresoPropio()" x-init="init()">
    @csrf
    <div class="row g-4">
        {{-- Panel izquierdo: formulario --}}
        <div class="col-lg-8">
            <div class="content-card">
                <div class="card-header-mk">
                    <i class="fas fa-university me-2"></i>Detalles del Depósito
                </div>
                <div class="card-body p-4">

                    {{-- Selección de recibo --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="recibo_id">Recibo a vincular</label>
                        <select id="recibo_id" name="recibo_id" class="form-select @error('recibo_id') is-invalid @enderror"
                                x-model="reciboId" @change="selectRecibo()">
                            <option value="">Seleccione un recibo...</option>
                            @foreach($recibos as $r)
                                <option value="{{ $r->recibo_id }}"
                                        data-monto="{{ $r->monto }}"
                                        data-concepto="{{ $r->concepto }}"
                                        data-folio="{{ $r->folio }}"
                                        data-fecha="{{ $r->fecha_pago }}"
                                        data-forma="{{ $r->forma_pago }}"
                                        data-tiene-previo="{{ $r->tiene_ingreso_previo ? '1' : '0' }}"
                                        data-total-depositado="{{ $r->total_depositado ?? 0 }}"
                                        data-diferencia="{{ $r->diferencia_pendiente ?? $r->monto }}"
                                        data-comprobante="{{ $r->comprobante_url ?? '' }}"
                                        data-paciente="{{ $r->paciente_nombre ?? '—' }}">
                                    {{ $r->folio }} — {{ $r->concepto }} — ${{ number_format($r->monto, 2) }}
                                    @if($r->tiene_ingreso_previo)
                                        (Depositado: ${{ number_format($r->total_depositado, 2) }}, Pendiente: ${{ number_format($r->diferencia_pendiente, 2) }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('recibo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Fecha de depósito --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="fecha_deposito">Fecha de depósito</label>
                        <input type="date" id="fecha_deposito" name="fecha_deposito"
                               class="form-control @error('fecha_deposito') is-invalid @enderror"
                               :max="fechaHoy"
                               value="{{ old('fecha_deposito') }}">
                        @error('fecha_deposito')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Referencia bancaria (solo si no es efectivo) --}}
                    <div class="mb-4" x-show="reciboData && reciboData.forma !== 'EFECTIVO'" x-cloak>
                        <label class="form-label fw-semibold" for="referencia_deposito">Número de referencia bancaria</label>
                        <input type="text" id="referencia_deposito" name="referencia_deposito"
                               class="form-control @error('referencia_deposito') is-invalid @enderror"
                               placeholder="Número de referencia o comprobante"
                               value="{{ old('referencia_deposito') }}">
                        @error('referencia_deposito')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Monto depositado --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="monto_depositado">Monto depositado</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" id="monto_depositado" name="monto_depositado"
                                   class="form-control @error('monto_depositado') is-invalid @enderror"
                                   step="0.01" min="0.01" placeholder="0.00"
                                   x-model="montoDeposito"
                                   value="{{ old('monto_depositado') }}">
                            @error('monto_depositado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Responsable --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Responsable del registro</label>
                        <div class="d-flex align-items-center gap-2 p-3 rounded bg-light border">
                            <i class="fas fa-shield-halved text-primary"></i>
                            <span class="fw-semibold">{{ auth()->user()->name }}</span>
                        </div>
                    </div>

                    {{-- Comparativa de montos --}}
                    <template x-if="reciboData && montoDeposito">
                        <div :class="{
                            'border-danger bg-danger-subtle': diferencia !== 0,
                            'border-success bg-success-subtle': diferencia === 0,
                            'border': true
                        }" class="rounded p-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="fw-bold text-uppercase text-muted">Comparativa de montos</small>
                                <span x-show="diferencia !== 0" class="badge bg-danger">
                                    <i class="fas fa-triangle-exclamation me-1"></i>Discrepancia
                                </span>
                                <span x-show="diferencia === 0" class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Montos coinciden
                                </span>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="bg-white border rounded p-3 text-center">
                                        <small class="text-muted d-block mb-1">Monto del recibo</small>
                                        <span class="fw-bold fs-5" x-text="fmtMXN(reciboData.monto)"></span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div :class="diferencia !== 0 ? 'border-danger' : 'border'"
                                         class="bg-white border rounded p-3 text-center">
                                        <small class="text-muted d-block mb-1"
                                               x-text="reciboData.tienePrevio ? 'Total acumulado' : 'Monto depositado'"></small>
                                        <span :class="diferencia !== 0 ? 'text-danger' : ''"
                                              class="fw-bold fs-5" x-text="fmtMXN(totalAcumulado)"></span>
                                    </div>
                                </div>
                            </div>
                            <template x-if="reciboData.tienePrevio && reciboData.totalDepositado > 0">
                                <div class="d-flex justify-content-between mt-2 text-muted small">
                                    <span>Depositado anteriormente:</span>
                                    <strong x-text="fmtMXN(reciboData.totalDepositado)"></strong>
                                </div>
                            </template>
                            <template x-if="diferencia !== 0">
                                <p class="text-danger small mt-2 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Diferencia de <strong x-text="fmtMXN(Math.abs(diferencia))"></strong>
                                    <span x-text="diferencia < 0 ? ' pendiente por depositar.' : ' en exceso sobre el monto del recibo.'"></span>
                                </p>
                            </template>
                        </div>
                    </template>

                    {{-- Acciones --}}
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary flex-grow-1"
                                :disabled="!reciboId">
                            <i class="fas fa-link me-1"></i> Confirmar y Vincular
                        </button>
                        <a href="{{ route('ADM.CuadreIngresos.index') }}" class="btn btn-outline-secondary px-4">
                            Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel derecho: resumen del recibo --}}
        <div class="col-lg-4">
            <div class="content-card h-100">
                <div class="card-header-mk">
                    <i class="fas fa-receipt me-2"></i>Resumen del Recibo
                </div>
                <template x-if="!reciboData">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Selecciona un recibo para ver su resumen aquí.</p>
                    </div>
                </template>
                <template x-if="reciboData">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Paciente</small>
                                <strong x-text="reciboData.paciente"></strong>
                            </div>
                        </div>
                        <hr>
                        <dl class="row g-2 small">
                            <dt class="col-5 text-muted">Folio</dt>
                            <dd class="col-7 fw-bold text-primary" x-text="reciboData.folio"></dd>
                            <dt class="col-5 text-muted">Concepto</dt>
                            <dd class="col-7" x-text="reciboData.concepto"></dd>
                            <dt class="col-5 text-muted">Emitido</dt>
                            <dd class="col-7" x-text="reciboData.fecha"></dd>
                            <dt class="col-5 text-muted">Forma de pago</dt>
                            <dd class="col-7" x-text="reciboData.forma"></dd>
                            <dt class="col-5 text-muted">Monto</dt>
                            <dd class="col-7 fw-bold" x-text="fmtMXN(reciboData.monto)"></dd>
                        </dl>
                        <div class="mt-3 p-3 rounded bg-success-subtle border border-success border-opacity-25">
                            <div class="d-flex gap-2">
                                <i class="fas fa-circle-check text-success mt-1 flex-shrink-0"></i>
                                <div>
                                    <p class="text-success fw-bold small mb-1">Proceso de verificación</p>
                                    <p class="text-success small mb-0" style="opacity:.8">
                                        Si los montos coinciden, el sistema marcará el registro como
                                        <strong>Validado Automáticamente</strong>.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</form>

<script>
function ingresoPropio() {
    return {
        reciboId:    '',
        reciboData:  null,
        montoDeposito: '',
        fechaHoy: new Date().toISOString().split('T')[0],

        get totalAcumulado() {
            if (!this.reciboData) return 0;
            return (parseFloat(this.reciboData.totalDepositado) || 0) + (parseFloat(this.montoDeposito) || 0);
        },
        get diferencia() {
            if (!this.reciboData || !this.montoDeposito) return null;
            return this.totalAcumulado - parseFloat(this.reciboData.monto);
        },

        init() {},

        selectRecibo() {
            if (!this.reciboId) { this.reciboData = null; return; }
            const opt = document.querySelector(`#recibo_id option[value="${this.reciboId}"]`);
            if (!opt) return;
            this.reciboData = {
                monto:           parseFloat(opt.dataset.monto),
                concepto:        opt.dataset.concepto,
                folio:           opt.dataset.folio,
                fecha:           opt.dataset.fecha,
                forma:           opt.dataset.forma,
                tienePrevio:     opt.dataset.tienePrevio === '1',
                totalDepositado: parseFloat(opt.dataset.totalDepositado),
                diferencia:      parseFloat(opt.dataset.diferencia),
                comprobante:     opt.dataset.comprobante,
                paciente:        opt.dataset.paciente,
            };
            if (this.reciboData.tienePrevio) {
                this.montoDeposito = String(this.reciboData.diferencia > 0 ? this.reciboData.diferencia : '');
            }
        },

        fmtMXN(n) {
            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(n ?? 0);
        },
    };
}
</script>
@endsection
