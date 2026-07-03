<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\ProtocoloDesintoxicacion;
use Illuminate\Http\Request;

class DetoxDirController extends Controller
{
    public function index()
    {
        $protocolos = ProtocoloDesintoxicacion::with(['patient', 'admission'])
            ->activos()
            ->orderByDesc('inicio_detox')
            ->get();

        $completados = ProtocoloDesintoxicacion::with(['patient'])
            ->whereIn('estado', ['completado', 'complicado', 'transferido'])
            ->orderByDesc('fin_detox')
            ->limit(20)
            ->get();

        return view('modulos.dir.med.detox.index', compact('protocolos', 'completados'));
    }

    public function show(ProtocoloDesintoxicacion $detox)
    {
        $detox->load('patient', 'admission', 'signosVitales', 'medicamentos.registradoPor');
        return view('modulos.dir.med.detox.show', compact('detox'));
    }
}
