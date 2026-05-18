<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\TransferenciaBancaria;
use Illuminate\Http\Request;

class TransferenciaBancariaDirController extends Controller
{
    public function index(Request $request)
    {
        $query = TransferenciaBancaria::with('recepcionAlmacen', 'creadoPor');
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        $transferencias = $query->orderByDesc('created_at')->paginate(15);
        return view('modulos.dir.adm.transferencias-bancarias.index', compact('transferencias'));
    }

    public function show(TransferenciaBancaria $transferenciaBancaria)
    {
        $transferenciaBancaria->load('recepcionAlmacen', 'creadoPor', 'autorizadoPor');
        return view('modulos.dir.adm.transferencias-bancarias.show', compact('transferenciaBancaria'));
    }
}
