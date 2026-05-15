<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Nomina;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\Request;

class NominaController extends Controller
{
    public function index(Request $request)
    {
        $query = Nomina::with('empleado');

        if ($anio = $request->input('anio')) {
            $query->where('anio', $anio);
        }
        if ($mes = $request->input('mes')) {
            $query->where('mes', $mes);
        }
        if ($periodo = $request->input('tipo_periodo')) {
            $query->where('tipo_periodo', $periodo);
        }

        $registros = $query->orderByDesc('periodo_inicio')->paginate(20);

        return view('modulos.adm.nomina.index', compact('registros'));
    }

    public function create()
    {
        return view('modulos.adm.nomina.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_periodo'   => 'required|in:primera_quincena,segunda_quincena',
            'periodo_inicio' => 'required|date',
            'periodo_fin'    => 'required|date|after_or_equal:periodo_inicio',
            'archivo_nomina' => 'required|file|mimes:pdf,xlsx,xls,csv|max:20480',
            'notas'          => 'nullable|string|max:500',
        ]);

        $inicio = \Carbon\Carbon::parse($validated['periodo_inicio']);
        $anio   = $inicio->year;
        $mes    = $inicio->month;
        $tipo   = $validated['tipo_periodo'];

        $last  = Nomina::where('folio_nomina', 'like', "NOM-{$anio}-{$mes}-%")
            ->orderByDesc('folio_nomina')->value('folio_nomina');
        $num   = $last ? ((int) substr($last, -3) + 1) : 1;
        $folio = sprintf('NOM-%d-%02d-%s-%03d', $anio, $mes, $tipo === 'primera_quincena' ? '1Q' : '2Q', $num);

        $archivo  = $request->file('archivo_nomina');
        $ext      = $archivo->getClientOriginalExtension();
        $nombre   = $archivo->getClientOriginalName();
        $ruta     = $archivo->storeAs("nominas/{$anio}", "{$folio}.{$ext}", 'local');

        Nomina::create([
            'folio_nomina'   => $folio,
            'archivo_nomina' => $ruta,
            'nombre_archivo' => $nombre,
            'tipo_periodo'   => $tipo,
            'periodo_inicio' => $validated['periodo_inicio'],
            'periodo_fin'    => $validated['periodo_fin'],
            'anio'           => $anio,
            'mes'            => $mes,
            'estatus'        => 'borrador',
            'creado_por'     => $request->user()->id_usuario,
        ]);

        return redirect()->route('ADM.Nomina.index')
            ->with('success', "Nómina {$folio} registrada correctamente.");
    }

    public function show(Nomina $nomina)
    {
        $nomina->load('empleado', 'autorizadoPor', 'creadoPor');

        return view('modulos.adm.nomina.show', compact('nomina'));
    }

    public function validateHours(Request $request, Nomina $nomina)
    {
        if ($nomina->estatus !== 'borrador') {
            return back()->with('error', 'Las horas solo se pueden validar en estado borrador.');
        }

        $nomina->update([
            'horas_validadas' => true,
            'estatus'         => 'horas_validadas',
        ]);

        return back()->with('success', 'Horas validadas. Puede solicitar el subsidio estatal.');
    }

    public function requestSubsidy(Request $request, Nomina $nomina)
    {
        if (!$nomina->canRequestSubsidy()) {
            return back()->with('error', 'Valide las horas antes de solicitar el subsidio.');
        }

        $request->validate(['folio_solicitud_subsidio' => 'required|string|max:50']);

        $nomina->update([
            'folio_solicitud_subsidio' => $request->folio_solicitud_subsidio,
            'solicitado_en'            => now(),
            'estatus'                  => 'subsidio_solicitado',
        ]);

        return back()->with('success', 'Solicitud de subsidio registrada. Esperando respuesta de Tesorería estatal.');
    }

    public function confirmSubsidy(Request $request, Nomina $nomina)
    {
        $request->validate(['monto_subsidio' => 'required|numeric|min:0']);

        if ($nomina->estatus !== 'subsidio_solicitado') {
            return back()->with('error', 'El subsidio no ha sido solicitado.');
        }

        $nomina->update([
            'subsidio_recibido'    => true,
            'subsidio_recibido_en' => now(),
            'monto_subsidio'       => $request->monto_subsidio,
            'estatus'              => 'subsidio_recibido',
        ]);

        return back()->with('success', 'Subsidio confirmado. Puede autorizar el pago.');
    }

    public function authorizePayment(Request $request, Nomina $nomina)
    {
        $rol = $request->user()?->personal?->rol_clave;
        abort_if(!in_array($rol, ['director', 'director_admin', 'admin'], true), 403, 'Solo Dirección puede autorizar el pago de nómina.');

        if (!$nomina->canAuthorizePayment()) {
            return back()->with('error', 'El subsidio debe estar recibido antes de autorizar el pago.');
        }

        $nomina->update([
            'pago_autorizado' => true,
            'autorizado_por'  => $request->user()->id_usuario,
            'estatus'         => 'autorizado',
        ]);

        return back()->with('success', 'Pago autorizado por Dirección.');
    }

    public function sign(Request $request, Nomina $nomina)
    {
        if ($nomina->estatus !== 'pagado' && $nomina->estatus !== 'autorizado') {
            return back()->with('error', 'El pago debe estar autorizado antes de firmar.');
        }

        $nomina->update([
            'empleado_firmo' => true,
            'firmado_en'     => now(),
            'estatus'        => 'firmado',
        ]);

        return back()->with('success', 'Nómina firmada por el empleado.');
    }

    public function destroy(Nomina $nomina)
    {
        if ($nomina->estatus !== 'borrador') {
            return back()->with('error', 'Solo se pueden eliminar nóminas en estado borrador.');
        }

        $nomina->delete();

        return redirect()->route('ADM.Nomina.index')
            ->with('success', 'Registro de nómina eliminado.');
    }
}
