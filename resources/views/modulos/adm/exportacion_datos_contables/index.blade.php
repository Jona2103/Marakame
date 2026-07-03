@extends('layouts.clinical')

@section('page-title', 'Transferencias Bancarias')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1 class="page-title">Procedimiento 3: Transferencias Bancarias</h1>
        <p class="text-muted mb-0">
            Seguimiento del flujo documental de pago a proveedores — desde la recepción
            de la factura hasta la transferencia y distribución contable en SAACG.net.
        </p>
    </div>
</div>

<div class="content-card">
    <div class="card-body p-0">
        {{-- Cabecera de tabla --}}
        <div class="table-responsive">
            <table class="mk-table">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Proveedor</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paquetes as $p)
                        @php
                            $estadoMap = [
                                'RECIBIDO'                => ['label' => 'Recibido',                'class' => 'bg-secondary text-white'],
                                'OFICIO_SELLADO'          => ['label' => 'Oficio Sellado',          'class' => 'bg-info text-white'],
                                'EN_REVISION_FISCAL'      => ['label' => 'En Revisión Fiscal',      'class' => 'bg-warning text-dark'],
                                'RECHAZADO'               => ['label' => 'Rechazado',               'class' => 'bg-danger text-white'],
                                'VALIDADO_FISCAL'         => ['label' => 'Validado Fiscal',         'class' => 'bg-success text-white'],
                                'REGISTRADO_SAACG'        => ['label' => 'Registrado SAACG',        'class' => 'bg-primary text-white'],
                                'ARCHIVADO_PENDIENTE'     => ['label' => 'Archivado Pendiente',     'class' => 'bg-secondary text-white'],
                                'PROGRAMADO_PAGO'         => ['label' => 'Programado Pago',         'class' => 'bg-warning text-dark'],
                                'TRANSFERENCIA_REALIZADA' => ['label' => 'Transferencia Realizada', 'class' => 'bg-success text-white'],
                                'PAGADO_DISTRIBUIDO'      => ['label' => 'Pagado y Distribuido',   'class' => 'bg-success text-white'],
                            ];
                            $cfg = $estadoMap[$p->estado] ?? ['label' => $p->estado, 'class' => 'bg-secondary text-white'];
                        @endphp
                        <tr>
                            <td class="fw-bold text-primary">{{ $p->folio }}</td>
                            <td>
                                <div class="fw-semibold">{{ $p->proveedor }}</div>
                                <small class="text-muted"><i class="fas fa-calendar me-1"></i>{{ $p->fecha }}</small>
                            </td>
                            <td class="text-muted" style="max-width:250px">
                                {{ $p->descripcion ?? '—' }}
                            </td>
                            <td>
                                <span class="badge {{ $cfg['class'] }}">{{ $cfg['label'] }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('ADM.ExportacionDatosContables.show', $p->paquete_id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-file-invoice fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">No hay paquetes documentales registrados.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($paquetes instanceof \Illuminate\Pagination\LengthAwarePaginator && $paquetes->hasPages())
            <div class="p-3">{{ $paquetes->links() }}</div>
        @endif
    </div>
</div>
@endsection
