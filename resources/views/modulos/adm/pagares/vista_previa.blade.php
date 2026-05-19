@extends('layouts.clinical')

@section('page-title', 'Vista Previa — Pagaré')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1 class="page-title">Vista Previa del Pagaré</h1>
        <p class="text-muted mb-0">Revise el documento antes de imprimir y guardar.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ADM.Pagares.create') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print me-1"></i> Imprimir
        </button>
    </div>
</div>

<div class="content-card">
    <div class="card-body p-4">
        {{-- Datos del documento --}}
        @php
            $folio    = request('folio', 'PAG-001-' . date('Y'));
            $monto    = request('monto', 0);
            $firma    = request('fecha_firma', date('Y-m-d'));
            $venc     = request('fecha_vencimiento');
            $obs      = request('observaciones', '');

            $meses = ['enero','febrero','marzo','abril','mayo','junio',
                      'julio','agosto','septiembre','octubre','noviembre','diciembre'];
            $dtFirma = \Carbon\Carbon::parse($firma);
            $dtVenc  = $venc ? \Carbon\Carbon::parse($venc) : null;
        @endphp

        <div id="pagare-preview" class="mx-auto" style="max-width:720px; font-family: Arial, sans-serif; font-size:12px;">
            {{-- Encabezado --}}
            <div class="d-flex align-items-center gap-4 border-bottom pb-3 mb-4">
                <img src="{{ asset('images/logo-nayarit.png') }}" alt="Nayarit" height="60"
                     onerror="this.style.display='none'">
                <img src="{{ asset('images/logo-marakame.png') }}" alt="Marakame" height="50"
                     onerror="this.style.display='none'">
            </div>

            <div class="fw-bold mb-3" style="font-size:13px">
                PAGARÉ: &nbsp;&nbsp; NÚM.: &nbsp;&nbsp; {{ $folio }}
            </div>

            <div class="text-end fw-bold mb-2" style="font-size:13px">
                BUENO POR: &nbsp;&nbsp;&nbsp; ${{ number_format($monto, 2) }}
            </div>

            <div class="text-end fw-bold mb-4" style="font-size:12px">
                TEPIC, NAYARIT {{ $dtFirma->day }} DE {{ strtoupper($meses[$dtFirma->month - 1]) }} DE {{ $dtFirma->year }}
            </div>

            <div style="text-align:justify; line-height:1.7; text-transform:uppercase; margin-bottom:14px">
                <p>
                    POR ESTE <strong>PAGARÉ</strong> RECONOZCO DEBER Y ME OBLIGO A PAGAR INCONDICIONALMENTE EN ESTA
                    CIUDAD DE TEPIC, NAYARIT A LA ORDEN DE <strong>INSTITUTO MARAKAME</strong> POR LA CANTIDAD DE:
                    <strong>${{ number_format($monto, 2) }}</strong>
                    POR ADEUDO A TRATAMIENTO RESIDENCIAL.
                </p>
                @if($dtVenc)
                <p>
                    LA SUMA PRINCIPAL DE ESTE PAGARÉ, SERA CUBIERTA EN LA SIGUIENTE FECHA
                    <strong>EL DIA {{ $dtVenc->day }} DE {{ strtoupper($meses[$dtVenc->month - 1]) }} DEL {{ $dtVenc->year }}</strong>.
                    EN CASO DE QUE NO PAGASE EN SU TOTALIDAD ESTE <strong>PAGARÉ</strong> A SU VENCIMIENTO, SE
                    COBRARÁN INTERESES MORATORIOS SOBRE EL MONTO PRINCIPAL INSOLUTO, DESDE EL DÍA
                    SIGUIENTE A LA FECHA DE VENCIMIENTO DE DICHO ABONO HASTA EL DÍA DE PAGO DE ESTE EN SU
                    TOTALIDAD A UNA TASA DE INTERÉS MENSUAL, EN TODO EL TIEMPO DURANTE CADA DÍA
                    SUBSECUENTE, IGUAL AL RESULTADO DE APLICAR EL <strong>6%</strong> SOBRE EL SALDO INSOLUTO DE ESTE
                    PAGARÉ MÁS GASTOS QUE POR ELLO SE ORIGINEN.
                    <strong>ESTE PAGARÉ ES DE NATURALEZA MERCANTIL ESTÁ REGIDO POR LA LEY DE TÍTULOS Y
                    OPERACIONES DE CRÉDITO EN SU ARTÍCULO 173 PARTE FINAL Y ARTÍCULOS CORRELATIVOS.</strong>
                </p>
                @endif
            </div>

            @if($obs)
            <div class="mb-4 text-uppercase" style="font-size:11px">
                <strong>Observaciones:</strong> {{ $obs }}
            </div>
            @endif

            <div class="mt-4" style="font-size:11px">
                <p><strong>Nombre:</strong> &nbsp; ___________________________</p>
                <p><strong>Domicilio:</strong> &nbsp; ___________________________</p>
                <p><strong>Ciudad:</strong> &nbsp; ___________________________
                   &nbsp;&nbsp;&nbsp;
                   <strong>Estado:</strong> &nbsp; ___________________________</p>
            </div>

            <div class="mt-5">
                <div style="border-bottom:1px solid #000; width:280px; margin-bottom:6px"></div>
                <p style="font-size:10px">Acepto pagar a su vencimiento</p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .page-header, .navbar, .sidebar, .btn, .breadcrumb { display: none !important; }
    body { padding: 16px 24px; }
    .content-card { border: none; box-shadow: none; }
    @page { margin: 12mm; size: A4 portrait; }
}
</style>
@endsection
