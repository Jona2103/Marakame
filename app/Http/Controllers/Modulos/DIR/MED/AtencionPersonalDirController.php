<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\AtencionPersonal;
use Illuminate\Http\Request;

class AtencionPersonalDirController extends Controller
{
    public function index(Request $request)
    {
        $query = AtencionPersonal::with('personal', 'medico');
        if ($personalId = $request->input('personal_id')) {
            $query->where('personal_id', $personalId);
        }
        $atenciones = $query->orderByDesc('fecha')->paginate(25);
        return view('modulos.dir.med.atencion-personal.index', compact('atenciones'));
    }

    public function show(AtencionPersonal $atencionPersonal)
    {
        $atencionPersonal->load('personal', 'medico');
        return view('modulos.dir.med.atencion-personal.show', compact('atencionPersonal'));
    }
}
