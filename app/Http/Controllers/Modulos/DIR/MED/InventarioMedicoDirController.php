<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\InventarioMedico;
use Illuminate\Http\Request;

class InventarioMedicoDirController extends Controller
{
    public function index()
    {
        $inventario = InventarioMedico::with('inventario')->orderBy('nombre')->get();
        return view('modulos.dir.med.inventario-medico.index', compact('inventario'));
    }

    public function show(InventarioMedico $InventarioMedico)
    {
        $InventarioMedico->load('inventario', 'movimientos.registradoPor');
        return view('modulos.dir.med.inventario-medico.show', compact('InventarioMedico'));
    }
}
