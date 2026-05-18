<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Suministro;
use Illuminate\Http\Request;

class SuministroDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Suministro::query();
        if ($categoria = $request->input('categoria')) {
            $query->categoria($categoria);
        }
        if ($buscar = $request->input('buscar')) {
            $query->where(fn($q) => $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('clave', 'like', "%{$buscar}%"));
        }
        if ($request->has('inactivos')) {
            $query->where('activo', false);
        } else {
            $query->activos();
        }
        $suministros = $query->orderBy('categoria')->orderBy('nombre')->paginate(30)->withQueryString();
        $categorias  = Suministro::distinct()->orderBy('categoria')->pluck('categoria');
        return view('modulos.dir.adm.suministros.index', compact('suministros', 'categorias'));
    }
}
