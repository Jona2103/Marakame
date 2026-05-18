<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Personal::with(['usuario', 'areaRelation']);
        if ($search = $request->input('search')) {
            $rolesCoincidentes = [];
            foreach (config('roles.labels', []) as $key => $label) {
                if (stripos($label, $search) !== false) {
                    $rolesCoincidentes[] = $key;
                }
            }
            $query->where(function ($q) use ($search, $rolesCoincidentes) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%");
                if (!empty($rolesCoincidentes)) {
                    $q->orWhereIn('puesto', $rolesCoincidentes)
                      ->orWhereIn('rol_clave', $rolesCoincidentes);
                }
            });
        }
        if ($id_area = $request->input('id_area')) {
            $query->where('id_area', $id_area);
        }
        $registros = $query->orderBy('apellido')->paginate(20)->withQueryString();
        $areas     = Area::orderBy('nombre')->get();
        return view('modulos.dir.adm.personal.index', compact('registros', 'areas'));
    }

    public function show(Personal $personal)
    {
        $personal->load(['usuario', 'areaRelation']);
        return view('modulos.dir.adm.personal.show', compact('personal'));
    }
}
