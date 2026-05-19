<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagareController extends Controller
{
    public function index()
    {
        // TODO: crear modelo Pagare
        $pagares        = collect();
        $garantiasActivas = 0;
        $montoGlobal    = 0;
        $vencidos       = 0;
        $porVencer      = 0;

        return view('modulos.adm.pagares.index', compact(
            'pagares', 'garantiasActivas', 'montoGlobal', 'vencidos', 'porVencer'
        ));
    }

    public function create()
    {
        $folioPreview     = 'PAG-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT) . '-' . date('Y');
        $garantiasActivas = 0;
        $montoGlobal      = 0;

        return view('modulos.adm.pagares.create', compact('folioPreview', 'garantiasActivas', 'montoGlobal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paciente_id'       => 'required|integer',
            'monto'             => 'required|numeric|min:0.01',
            'fecha_firma'       => 'required|date',
            'fecha_vencimiento' => 'nullable|date|after:fecha_firma',
        ]);

        // TODO: guardar en tabla pagares
        return redirect()->route('ADM.Pagares.index')
            ->with('success', 'Pagaré generado correctamente.');
    }

    public function buscarPaciente(Request $request)
    {
        $q = $request->input('q');
        // TODO: buscar en pacientes/admisiones
        return response()->json([]);
    }

    public function vistaPrevia(Request $request)
    {
        return view('modulos.adm.pagares.vista_previa', ['datos' => $request->all()]);
    }

    public function pdf(int $id)
    {
        return back()->with('info', 'Generación de PDF pendiente de implementación.');
    }
}
