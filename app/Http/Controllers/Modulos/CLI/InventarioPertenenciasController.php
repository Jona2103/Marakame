<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\InventarioPertenencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioPertenenciasController extends Controller
{
    public static array $ropaItems = [
        'pantalones'          => 'Pantalones / Shorts / Pants',
        'ropa_interior'       => 'Ropa interior (bóxer, trusa, pantaletas)',
        'calcetines'          => 'Calcetines / Calcetas',
        'toallas'             => 'Toallas',
        'camisas'             => 'Camisas / Playeras',
        'camisetas_interiores'=> 'Camisetas interiores',
        'brassier'            => 'Brassier',
        'sueter_chamarra'     => 'Suéter / Chamarra (según temporada)',
        'traje_bano'          => 'Traje de baño completo',
        'pijama'              => 'Pijama',
    ];

    public static array $calzadoItems = [
        'zapatos'   => 'Zapatos',
        'tenis'     => 'Tenis',
        'sandalias' => 'Sandalias',
        'pantuflas' => 'Pantuflas',
    ];

    public static array $higieneItems = [
        'desodorante'         => 'Desodorante (SIN ALCOHOL ⚠️)',
        'enjuague_bucal'      => 'Enjuague bucal (SIN ALCOHOL ⚠️)',
        'cepillo_dental'      => 'Cepillo dental',
        'pasta_dental'        => 'Pasta dental',
        'jabon_bano'          => 'Jabón de baño',
        'shampoo'             => 'Shampoo',
        'gel_cabello'         => 'Gel para cabello',
        'crema'               => 'Crema',
        'rastrillos'          => 'Rastrillos',
        'cinto'               => 'Cinto',
        'gorro_cachucha'      => 'Gorro / Cachucha',
        'lentes'              => 'Lentes',
        'reloj_pulso'         => 'Reloj de pulso (sin ostentación)',
        'cortaunias'          => 'Cortaúñas',
        'cotonetes'           => 'Cotonetes',
        'talco'               => 'Talco',
        'estropajo'           => 'Estropajo',
        'toallas_sanitarias'  => 'Toallas sanitarias / Tampones',
        'brillo_labial'       => 'Brillo labial',
        'otros_autorizados'   => 'Otras pertenencias autorizadas por área médica',
    ];

    public function index()
    {
        $personalId = $this->personalId();

        $inventarios = InventarioPertenencia::where('personal_id', $personalId)
            ->orderByDesc('fecha')
            ->paginate(15);

        return view('modulos.cli.inventario_pertenencias.index', compact('inventarios'));
    }

    public function create()
    {
        $pacientes = $this->pacientesAsignados();

        return view('modulos.cli.inventario_pertenencias.create', [
            'pacientes'    => $pacientes,
            'ropaItems'    => self::$ropaItems,
            'calzadoItems' => self::$calzadoItems,
            'higieneItems' => self::$higieneItems,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expediente_id'    => 'required|string|max:36',
            'fecha'            => 'required|date',
            'paciente_nombre'  => 'nullable|string|max:200',
            'terapeuta_nombre' => 'nullable|string|max:200',
            'observaciones'    => 'nullable|string|max:1000',
            'ropa'             => 'nullable|array',
            'calzado'          => 'nullable|array',
            'higiene'          => 'nullable|array',
        ]);

        InventarioPertenencia::create([
            'expediente_id'    => $validated['expediente_id'],
            'personal_id'      => $this->personalId(),
            'fecha'            => $validated['fecha'],
            'ropa'             => $validated['ropa'] ?? [],
            'calzado'          => $validated['calzado'] ?? [],
            'higiene'          => $validated['higiene'] ?? [],
            'paciente_nombre'  => $validated['paciente_nombre'],
            'terapeuta_nombre' => $validated['terapeuta_nombre'],
            'observaciones'    => $validated['observaciones'],
        ]);

        return redirect()->route('CLI.InventarioPertenencias.index')
            ->with('success', 'Inventario de pertenencias registrado correctamente.');
    }

    public function show(InventarioPertenencia $inventarioPertenencia)
    {
        return view('modulos.cli.inventario_pertenencias.show', [
            'inv'          => $inventarioPertenencia,
            'ropaItems'    => self::$ropaItems,
            'calzadoItems' => self::$calzadoItems,
            'higieneItems' => self::$higieneItems,
        ]);
    }

    public function pdf(InventarioPertenencia $inventarioPertenencia)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'modulos.cli.inventario_pertenencias.pdf',
            [
                'inv'          => $inventarioPertenencia,
                'ropaItems'    => self::$ropaItems,
                'calzadoItems' => self::$calzadoItems,
                'higieneItems' => self::$higieneItems,
            ]
        )->setPaper('letter', 'portrait');

        return $pdf->stream('inventario_pertenencias_' . str_pad($inventarioPertenencia->id, 6, '0', STR_PAD_LEFT) . '.pdf');
    }

    private function personalId(): ?string
    {
        return DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->value('personal.id');
    }

    private function pacientesAsignados()
    {
        $pid = $this->personalId();
        if (!$pid) return collect();

        $expIds = DB::table('SESION')
            ->where('ID_PERSONAL', $pid)
            ->pluck('ID_EXPEDIENTE')
            ->unique()->all();

        return DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->whereIn('EXPEDIENTE.UUID', $expIds ?: ['__none__'])
            ->whereIn('EXPEDIENTE.STATUS_ATENCION', ['en_espera', 'en_sesion'])
            ->select('EXPEDIENTE.UUID', 'persona.nombre')
            ->orderBy('persona.nombre')
            ->get();
    }
}
