@extends('layouts.clinical')

@section('page-title', 'Control de Pagos y Adeudos')

@section('content')
<div class="page-header">
    <h1 class="page-title">Control de Pagos y Adeudos</h1>
    <p class="text-muted mb-0">Seguimiento de recibos pendientes y pagarés con saldo por cobrar.</p>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="card-body p-4">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Recibos Pendientes</p>
                <p class="fs-1 fw-bold mb-0">{{ $recibos->count() }}</p>
                <p class="text-warning small fw-medium mt-2">
                    ${{ number_format($recibos->sum('monto'), 2) }} por cobrar
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="card-body p-4">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Pagarés Activos</p>
                <p class="fs-1 fw-bold mb-0">{{ $pagares->count() }}</p>
                <p class="text-danger small fw-medium mt-2">
                    ${{ number_format($pagares->sum('saldo_pendiente'), 2) }} saldo pendiente
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="card-body p-4">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Pagarés Vencidos</p>
                <p class="fs-1 fw-bold text-danger mb-0">
                    {{ $pagares->filter(fn($p) => $p->fecha_vencimiento && \Carbon\Carbon::parse($p->fecha_vencimiento)->isPast())->count() }}
                </p>
                <p class="text-muted small fw-medium mt-2">Requieren atención jurídica</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card" x-data="{ tab: 'recibos', busqueda: '' }">

    {{-- Tabs + buscador --}}
    <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between border-bottom px-4 pt-3">
        <ul class="nav nav-tabs border-0">
            <li class="nav-item">
                <button class="nav-link" :class="tab === 'recibos' ? 'active' : ''" @click="tab = 'recibos'">
                    <i class="fas fa-receipt me-1"></i>
                    Recibos Pendientes
                    <span class="badge bg-secondary ms-1">{{ $recibos->count() }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" :class="tab === 'pagares' ? 'active' : ''" @click="tab = 'pagares'">
                    <i class="fas fa-file-contract me-1"></i>
                    Pagarés
                    <span class="badge bg-secondary ms-1">{{ $pagares->count() }}</span>
                </button>
            </li>
        </ul>
        <div class="pb-2 pt-2 pt-sm-0">
            <div class="input-group input-group-sm" style="width:220px">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Buscar paciente o folio..."
                       x-model="busqueda">
            </div>
        </div>
    </div>

    {{-- Tab: Recibos --}}
    <div x-show="tab === 'recibos'" x-cloak>
        <div class="table-responsive">
            <table class="mk-table">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Folio</th>
                        <th>Concepto</th>
                        <th>Forma de Pago</th>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Depositado</th>
                        <th>Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recibos as $r)
                        <tr x-show="
                            busqueda === '' ||
                            '{{ strtolower($r->paciente_nombre ?? '') }}'.includes(busqueda.toLowerCase()) ||
                            '{{ strtolower($r->folio ?? '') }}'.includes(busqueda.toLowerCase())
                        ">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:28px;height:28px">
                                        <i class="fas fa-user text-primary" style="font-size:11px"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ $r->paciente_nombre ?? '—' }}</div>
                                        <small class="text-muted">{{ $r->clave ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold text-primary">{{ $r->folio }}</td>
                            <td class="text-muted small">{{ $r->concepto }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $r->forma_pago }}</span></td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($r->fecha_pago)->format('d M Y') }}</td>
                            <td class="fw-bold">${{ number_format($r->monto, 2) }}</td>
                            <td class="text-success fw-semibold">${{ number_format($r->total_depositado ?? 0, 2) }}</td>
                            <td class="text-danger fw-bold">${{ number_format($r->saldo_pendiente ?? $r->monto, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5 fst-italic">No hay recibos pendientes</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recibos->count() > 0)
            <div class="px-4 py-3 border-top d-flex justify-content-between small">
                <span class="text-muted">{{ $recibos->count() }} recibos pendientes</span>
                <span class="fw-bold text-warning">
                    Total pendiente: ${{ number_format($recibos->sum('saldo_pendiente'), 2) }}
                </span>
            </div>
        @endif
    </div>

    {{-- Tab: Pagarés --}}
    <div x-show="tab === 'pagares'" x-cloak>
        <div class="table-responsive">
            <table class="mk-table">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Responsable</th>
                        <th>Folio</th>
                        <th>Monto original</th>
                        <th>Abonado</th>
                        <th>Saldo</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pagares as $p)
                        @php
                            $vencido = $p->fecha_vencimiento && \Carbon\Carbon::parse($p->fecha_vencimiento)->isPast();
                        @endphp
                        <tr x-show="
                            busqueda === '' ||
                            '{{ strtolower($p->paciente_nombre ?? '') }}'.includes(busqueda.toLowerCase()) ||
                            '{{ strtolower($p->clave ?? '') }}'.includes(busqueda.toLowerCase())
                        ">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:28px;height:28px">
                                        <i class="fas fa-user text-primary" style="font-size:11px"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ $p->paciente_nombre ?? '—' }}</div>
                                        <small class="text-muted">{{ $p->clave ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">{{ $p->responsable_nombre ?? '—' }}</div>
                                @if($p->telefono)
                                    <small class="text-muted"><i class="fas fa-phone me-1"></i>{{ $p->telefono }}</small>
                                @endif
                            </td>
                            <td class="fw-bold text-primary">{{ $p->folio ?? ('PAG-' . date('Y', strtotime($p->fecha_firma)) . '-' . str_pad($p->paciente_id, 4, '0', STR_PAD_LEFT)) }}</td>
                            <td>${{ number_format($p->monto, 2) }}</td>
                            <td class="text-success fw-semibold">${{ number_format($p->total_abonado ?? 0, 2) }}</td>
                            <td class="text-danger fw-bold">${{ number_format($p->saldo_pendiente, 2) }}</td>
                            <td class="text-muted small">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $p->fecha_vencimiento ? \Carbon\Carbon::parse($p->fecha_vencimiento)->format('d M Y') : '—' }}
                            </td>
                            <td>
                                @if($vencido)
                                    <span class="badge-status badge-inactive">Vencido</span>
                                @else
                                    <span class="badge-status badge-pending">Vigente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5 fst-italic">No hay pagarés con saldo pendiente</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pagares->count() > 0)
            <div class="px-4 py-3 border-top d-flex justify-content-between small">
                <span class="text-muted">{{ $pagares->count() }} pagarés con saldo pendiente</span>
                <span class="fw-bold text-danger">
                    Total pendiente: ${{ number_format($pagares->sum('saldo_pendiente'), 2) }}
                </span>
            </div>
        @endif
    </div>
</div>
@endsection
