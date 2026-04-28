<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    private function personalActual(): ?object
    {
        $personal = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->select('personal.id', 'personal.nombre', 'personal.apellido')
            ->first();

        return $personal ?? DB::table('personal')->select('id', 'nombre', 'apellido')->first();
    }

    private function expedienteConNombre(string $uuid): ?object
    {
        return DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->where('EXPEDIENTE.UUID', $uuid)
            ->select('EXPEDIENTE.UUID', 'pacientes.id_paciente', 'persona.nombre')
            ->first();
    }

    public function create(Request $request)
    {
        $expedienteId = $request->input('expediente_id');
        abort_if(!$expedienteId, 400);

        $expediente = $this->expedienteConNombre($expedienteId);
        abort_if(!$expediente, 404);

        return view('modulos.cli.receta.create', compact('expediente'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expediente_id'      => 'required|string|size:36',
            'medicamento'        => 'required|string|max:200',
            'presentacion'       => 'nullable|string|max:100',
            'dosis'              => 'required|string|max:100',
            'frecuencia'         => 'required|string|max:150',
            'via_admin'          => 'nullable|string|max:100',
            'duracion'           => 'nullable|string|max:100',
            'indicaciones'       => 'nullable|string',
            'fecha_prescripcion' => 'required|date',
        ]);

        $personal = $this->personalActual();

        if (!$personal) {
            return back()->withInput()
                ->withErrors(['general' => 'No se encontró su perfil de personal.']);
        }

        // 1. Header de la receta
        $recetaId = DB::table('RECETAS')->insertGetId([
            'ID_Expediente' => $validated['expediente_id'],
            'ID_Personal'   => $personal->id,
            'fecha'         => $validated['fecha_prescripcion'],
            'status'        => 'activo',
        ]);

        // 2. Línea de medicamento
        DB::table('RECETA_DETALLE')->insert([
            'ID_Receta'    => $recetaId,
            'ID_Medicacion'=> null,
            'medicamento'  => $validated['medicamento'],
            'presentacion' => $validated['presentacion'] ?? null,
            'dosis'        => $validated['dosis'],
            'frecuencia'   => $validated['frecuencia'],
            'via_admin'    => $validated['via_admin'] ?? 'Oral',
            'duracion'     => $validated['duracion'] ?? null,
            'indicaciones' => $validated['indicaciones'] ?? null,
            'estado'       => 'activo',
        ]);

        return redirect()
            ->route('CLI.Expedientes.show', $validated['expediente_id'])
            ->with('success', 'Medicamento prescrito exitosamente.');
    }

    public function destroy(string $id)
    {
        $detalle = DB::table('RECETA_DETALLE')->where('Id_detalle', $id)->first();
        abort_if(!$detalle, 404);

        $receta = DB::table('RECETAS')->where('ID_Receta', $detalle->ID_Receta)->first();

        DB::table('RECETA_DETALLE')
            ->where('Id_detalle', $id)
            ->update(['estado' => 'suspendido']);

        return redirect()
            ->route('CLI.Expedientes.show', $receta->ID_Expediente)
            ->with('success', 'Medicamento suspendido.');
    }
}
