<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use App\Models\Personal;
use Illuminate\Http\Request;

class PermisoDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Permiso::with('personal');
        if ($personal_id = $request->input('personal_id')) {
            $query->where('personal_id', $personal_id);
        }
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }
        $permisos   = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $empleados  = Personal::orderBy('apellido')->get();
        $total      = Permiso::count();
        $pendientes = Permiso::where('estatus', 'pendiente')->count();
        $aprobados  = Permiso::where('estatus', 'aprobado')->count();
        $rechazados = Permiso::where('estatus', 'rechazado')->count();
        return view('modulos.dir.adm.permisos.index', compact(
            'permisos', 'empleados', 'total', 'pendientes', 'aprobados', 'rechazados'
        ));
    }

    public function show(Permiso $permiso)
    {
        $permiso->load(['personal', 'solicitadoPor', 'aprobadoPor']);
        return view('modulos.dir.adm.permisos.show', compact('permiso'));
    }
}
