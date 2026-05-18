<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Proveedor::query();
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%")
                  ->orWhere('nombre_comercial', 'like', "%{$search}%");
            });
        }
        if ($request->input('solo_activos')) {
            $query->where('activo', true);
        }
        $proveedores = $query->orderBy('nombre')->paginate(20);
        return view('modulos.dir.adm.proveedores.index', compact('proveedores'));
    }

    public function show(Proveedor $proveedor)
    {
        $proveedor->load(['creadoPor', 'suministros']);
        return view('modulos.dir.adm.proveedores.show', compact('proveedor'));
    }
}
