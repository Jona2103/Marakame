<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;

class AvancePoaController extends Controller
{
    public function index(Request $request)
    {
        $year  = (int) $request->input('year',  date('Y'));
        $month = (int) $request->input('month', date('n'));

        $meses = ['1'=>'Enero','2'=>'Febrero','3'=>'Marzo','4'=>'Abril','5'=>'Mayo','6'=>'Junio',
                  '7'=>'Julio','8'=>'Agosto','9'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'];
        $periodoLabel = ($meses[$month] ?? '') . ' ' . $year;

        // Placeholder — implementar con modelo PoaPartida cuando exista
        $poaResumen = [
            'presupuesto_total_poa' => 0,
            'total_ejecutado'       => 0,
            'remanente_disponible'  => 0,
            'porcentaje_ejecutado'  => 0,
        ];
        $partidas        = [];
        $partidasConAlerta = 0;
        $aniosDisponibles = range(date('Y') - 2, date('Y') + 1);

        return view('modulos.adm.avance_poa.index', compact(
            'poaResumen', 'partidas', 'partidasConAlerta',
            'periodoLabel', 'aniosDisponibles'
        ));
    }

    public function actualizarPresupuesto(Request $request)
    {
        $request->validate(['presupuesto' => 'required|numeric|min:0']);
        // TODO: guardar en modelo PoaPresupuesto
        return back()->with('success', 'Presupuesto actualizado correctamente.');
    }

    public function pdf(Request $request)
    {
        // TODO: generar PDF con barryvdh/laravel-dompdf
        return back()->with('info', 'Generación de PDF pendiente de implementación.');
    }
}
