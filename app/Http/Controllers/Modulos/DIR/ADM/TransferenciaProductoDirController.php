<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\TransferenciaProducto;
use Illuminate\Http\Request;

class TransferenciaProductoDirController extends Controller
{
    public function index(Request $request)
    {
        $query = TransferenciaProducto::with('inventario', 'solicitadoPor');
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        $transferencias = $query->orderByDesc('created_at')->paginate(20);
        return view('modulos.dir.adm.transferencias-producto.index', compact('transferencias'));
    }

    public function show(TransferenciaProducto $transferenciaProducto)
    {
        $transferenciaProducto->load('inventario', 'solicitadoPor', 'atendidoPor');
        return view('modulos.dir.adm.transferencias-producto.show', compact('transferenciaProducto'));
    }
}
