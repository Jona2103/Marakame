<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidacionCfdiController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->input('estado', 'PENDIENTE');

        $query = OrdenCompra::with('cfdis.proveedor')
            ->orderByDesc('fecha_orden');

        if ($estado !== 'TODOS') {
            $query->whereHas('cfdis', fn($q) => $q->where('estado_cfdi', $estado));
        }

        $ordenes         = $query->paginate(10)->withQueryString();
        $totalResultados = $ordenes->total();
        $pendientes      = OrdenCompra::whereHas('cfdis', fn($q) => $q->where('estado_cfdi', 'PENDIENTE'))->count();
        $validadosMes    = 0; // TODO: filtrar por mes actual
        $rechazados      = OrdenCompra::whereHas('cfdis', fn($q) => $q->where('estado_cfdi', 'RECHAZADO'))->count();

        return view('modulos.adm.validacion_cfdi.index', compact(
            'ordenes', 'pendientes', 'validadosMes', 'rechazados', 'totalResultados'
        ));
    }

    public function validar(int $cfdiId)
    {
        // TODO: buscar RegistroCfdi por id y cambiar estado a VALIDADO
        return back()->with('success', 'CFDI validado correctamente.');
    }

    public function rechazar(int $cfdiId)
    {
        // TODO: cambiar estado a RECHAZADO
        return back()->with('success', 'CFDI rechazado.');
    }

    public function archivo(int $cfdiId, string $tipo)
    {
        // TODO: servir XML o PDF desde storage
        abort(404, 'Archivo no disponible.');
    }
}
