<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ExpedienteController extends Controller
{
    private function joinChain()
    {
        return DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona');
    }

    public function index()
    {
        $expedientes = $this->joinChain()
            ->select(
                'EXPEDIENTE.UUID',
                'EXPEDIENTE.STATUS_ATENCION',
                'EXPEDIENTE.ORIGEN',
                'EXPEDIENTE.FECHA_APERTURA',
                'pacientes.id_paciente',
                'persona.nombre',
                'persona.edad',
                'persona.sexo'
            )
            ->orderByDesc('EXPEDIENTE.FECHA_APERTURA')
            ->paginate(15);

        return view('modulos.cli.expediente.index', compact('expedientes'));
    }

    public function show(string $uuid)
    {
        $expediente = $this->joinChain()
            ->where('EXPEDIENTE.UUID', $uuid)
            ->select(
                'EXPEDIENTE.UUID',
                'EXPEDIENTE.STATUS',
                'EXPEDIENTE.STATUS_ATENCION',
                'EXPEDIENTE.ORIGEN',
                'EXPEDIENTE.TIEMPO_ESPERA_MIN',
                'EXPEDIENTE.FECHA_APERTURA',
                'pacientes.id_paciente',
                'pacientes.fecha_de_ingreso',
                'pacientes.tipo_de_ingreso',
                'pacientes.status as estado_paciente',
                'persona.nombre',
                'persona.edad',
                'persona.sexo',
                'persona.fecha_nac',
                'persona.lugar'
            )
            ->first();

        abort_if(!$expediente, 404);

        $sesiones = DB::table('SESION')
            ->leftJoin('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
            ->where('SESION.ID_EXPEDIENTE', $uuid)
            ->select(
                'SESION.UUID as sesion_uuid',
                'SESION.FECHA',
                'SESION.TIPO_SESION',
                'SESION.DESCRIPCION',
                'SESION.OBSERVACIONES',
                'SESION.DURACION_MINUTOS',
                'personal.nombre as terapeuta_nombre',
                'personal.apellido as terapeuta_apellido'
            )
            ->orderByDesc('SESION.FECHA')
            ->limit(5)
            ->get();

        $totalSesiones = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->count();

        $tiposSesion = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->select('TIPO_SESION', DB::raw('COUNT(*) as total'))
            ->groupBy('TIPO_SESION')
            ->orderByDesc('total')
            ->limit(2)
            ->get();

        $RECETAS = DB::table('RECETAS')
            ->join('RECETA_DETALLE', 'RECETAS.ID_Receta', '=', 'RECETA_DETALLE.ID_Receta')
            ->leftJoin('personal', 'RECETAS.ID_Personal', '=', 'personal.id')
            ->where('RECETAS.ID_Expediente', $uuid)
            ->select(
                'RECETA_DETALLE.Id_detalle as detalle_id',
                'RECETA_DETALLE.medicamento',
                'RECETA_DETALLE.presentacion',
                'RECETA_DETALLE.dosis',
                'RECETA_DETALLE.frecuencia',
                'RECETA_DETALLE.via_admin',
                'RECETA_DETALLE.duracion',
                'RECETA_DETALLE.estado as detalle_estado',
                'RECETAS.fecha as fecha_prescripcion',
                'personal.nombre as prescriptor_nombre',
                'personal.apellido as prescriptor_apellido'
            )
            ->orderByRaw("FIELD(RECETA_DETALLE.estado, 'activo', 'suspendido')")
            ->orderByDesc('RECETAS.fecha')
            ->get();

        return view('modulos.cli.expediente.show', compact(
            'expediente', 'sesiones', 'totalSesiones', 'tiposSesion', 'RECETAS'
        ));
    }
}